<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_depo_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: d_view_route_deatil.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: d_route_master.php");
    exit;
}

$route_name        = trim((string)($_POST["route_name"] ?? ""));
$route_from_place  = trim((string)($_POST["route_from_place"] ?? ""));
$route_to_place    = trim((string)($_POST["route_to_place"] ?? ""));
$route_description = trim((string)($_POST["route_description"] ?? ""));

$old = [
    'route_name'        => $route_name,
    'route_from_place'  => $route_from_place,
    'route_to_place'    => $route_to_place,
    'route_description' => $route_description,
];

$errors = [];
if (mb_strlen($route_name) < 3 || mb_strlen($route_name) > 100) {
    $errors['route_name'] = "Route name must be between 3 and 100 characters.";
}
if (mb_strlen($route_from_place) < 2) {
    $errors['route_from_place'] = "Origin city is required.";
}
if (mb_strlen($route_to_place) < 2) {
    $errors['route_to_place'] = "Destination city is required.";
}
if (mb_strlen($route_description) < 3) {
    $errors['route_description'] = "Please enter route stops or description.";
}

if (!empty($errors)) {
    set_form_flash('d_route_add', $old, $errors, 'Please correct the highlighted fields.');
    add_toast('Please fix the validation errors.', 'warning', 'Validation Error');
    header("Location: d_route_master.php");
    exit;
}

$dup = mysqli_prepare($cn, "SELECT route_id FROM route_master WHERE LOWER(route_name) = LOWER(?) LIMIT 1");
if ($dup) {
    mysqli_stmt_bind_param($dup, "s", $route_name);
    mysqli_stmt_execute($dup);
    $res = mysqli_stmt_get_result($dup);
    if ($res && mysqli_fetch_assoc($res)) {
        mysqli_stmt_close($dup);
        set_form_flash('d_route_add', $old, ['route_name' => 'A route with this name already exists.'], 'Duplicate route name.');
        add_toast('A route with this name already exists.', 'warning', 'Duplicate Record');
        header("Location: d_route_master.php");
        exit;
    }
    mysqli_stmt_close($dup);
}

$stmt = mysqli_prepare(
    $cn,
    "INSERT INTO route_master (route_name, route_from_place, route_to_place, route_description) VALUES (?, ?, ?, ?)"
);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssss", $route_name, $route_from_place, $route_to_place, $route_description);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        add_toast('Route added successfully.', 'success', 'Route Saved');
        header("Location: d_view_route_deatil.php");
        exit;
    }
}

set_form_flash('d_route_add', $old, [], 'Could not save route record.');
add_toast('Could not save route record.', 'error', 'Database Error');
header("Location: d_route_master.php");
exit;

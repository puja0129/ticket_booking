<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_admin_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_bus_type_detail.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: bus_type_master.php");
    exit;
}

$bt_name = trim((string)($_POST["bt_name"] ?? ""));
$bt_description = trim((string)($_POST["bt_description"] ?? ""));
$old = ['bt_name' => $bt_name, 'bt_description' => $bt_description];

$errors = [];
if (mb_strlen($bt_name) < 2 || mb_strlen($bt_name) > 80) {
    $errors['bt_name'] = "Bus type name must be between 2 and 80 characters.";
}
if (mb_strlen($bt_description) < 4 || mb_strlen($bt_description) > 250) {
    $errors['bt_description'] = "Description must be between 4 and 250 characters.";
}

if (!empty($errors)) {
    set_form_flash('bus_type_add', $old, $errors, 'Please correct the highlighted fields.');
    add_toast('Please fix the validation errors.', 'warning', 'Validation Error');
    header("Location: bus_type_master.php");
    exit;
}

$dup = mysqli_prepare($cn, "SELECT bt_id FROM bus_type_master WHERE LOWER(bt_name) = LOWER(?) LIMIT 1");
if ($dup) {
    mysqli_stmt_bind_param($dup, "s", $bt_name);
    mysqli_stmt_execute($dup);
    $res = mysqli_stmt_get_result($dup);
    if ($res && mysqli_fetch_assoc($res)) {
        mysqli_stmt_close($dup);
        set_form_flash('bus_type_add', $old, ['bt_name' => 'A bus type with this name already exists.'], 'Duplicate bus type name.');
        add_toast('This bus type name already exists.', 'warning', 'Duplicate Record');
        header("Location: bus_type_master.php");
        exit;
    }
    mysqli_stmt_close($dup);
}

$stmt = mysqli_prepare($cn, "INSERT INTO bus_type_master (bt_name, bt_description) VALUES (?, ?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $bt_name, $bt_description);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        add_toast('Bus type added successfully.', 'success', 'Bus Type Saved');
        header("Location: view_bus_type_detail.php");
        exit;
    }
}

set_form_flash('bus_type_add', $old, [], 'Could not save bus type record.');
add_toast('Could not save bus type record.', 'error', 'Database Error');
header("Location: bus_type_master.php");
exit;

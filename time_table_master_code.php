<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_admin_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_time_table_detail.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: time_table_master.php");
    exit;
}

$route_id       = (int)($_POST["route_id"] ?? 0);
$bt_id          = (int)($_POST["bt_id"] ?? 0);
$dm_id          = (int)($_POST["dm_id"] ?? 0);
$arrival_time   = trim((string)($_POST["arrival_time"] ?? ""));
$departure_time = trim((string)($_POST["departure_time"] ?? ""));
$total_hours    = trim((string)($_POST["total_hours"] ?? ""));
$fair_raw       = trim((string)($_POST["fair_charge"] ?? ""));

$old = [
    'route_id'       => (string)$route_id,
    'bt_id'          => (string)$bt_id,
    'dm_id'          => (string)$dm_id,
    'arrival_time'   => $arrival_time,
    'departure_time' => $departure_time,
    'total_hours'    => $total_hours,
    'fair_charge'    => $fair_raw,
];

$errors = [];
if ($route_id <= 0) {
    $errors['route_id'] = "Please select a valid route.";
}
if ($bt_id <= 0) {
    $errors['bt_id'] = "Please select a valid bus type.";
}
if ($dm_id <= 0) {
    $errors['dm_id'] = "Please select a valid depo manager.";
}
if ($arrival_time === "") {
    $errors['arrival_time'] = "Arrival time is required.";
}
if ($departure_time === "") {
    $errors['departure_time'] = "Departure time is required.";
}
if ($total_hours === "") {
    $errors['total_hours'] = "Total journey hours are required.";
}
if ($fair_raw === "" || !is_numeric($fair_raw) || (float)$fair_raw <= 0) {
    $errors['fair_charge'] = "Fare charge must be a positive number.";
}

if (!empty($errors)) {
    set_form_flash('tt_add', $old, $errors, 'Please correct the highlighted schedule fields.');
    add_toast('Please fix the validation errors.', 'warning', 'Validation Error');
    header("Location: time_table_master.php");
    exit;
}

$fair_charge = (string)(int)round((float)$fair_raw);

$stmt = mysqli_prepare(
    $cn,
    "INSERT INTO time_table_master (route_id, bt_id, departure_time, arrival_time, total_hours, fair_charge, dm_id)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "iissssi", $route_id, $bt_id, $departure_time, $arrival_time, $total_hours, $fair_charge, $dm_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        add_toast('Time-table schedule saved successfully.', 'success', 'Schedule Created');
        header("Location: view_time_table_detail.php");
        exit;
    }
}

set_form_flash('tt_add', $old, [], 'Could not save time-table schedule.');
add_toast('Could not save time-table schedule.', 'error', 'Database Error');
header("Location: time_table_master.php");
exit;

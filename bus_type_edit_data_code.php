<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_admin_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_bus_type_detail.php");
    exit;
}

$bt_id = (int)($_POST["bt_id"] ?? 0);
if ($bt_id <= 0) {
    add_toast('Invalid bus type ID.', 'error', 'Invalid Request');
    header("Location: view_bus_type_detail.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: bus_type_edit_data.php?bt_id=" . $bt_id);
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
    set_form_flash('bus_type_edit_' . $bt_id, $old, $errors, 'Please correct the highlighted fields.');
    add_toast('Please fix the validation errors.', 'warning', 'Validation Error');
    header("Location: bus_type_edit_data.php?bt_id=" . $bt_id);
    exit;
}

$dup = mysqli_prepare($cn, "SELECT bt_id FROM bus_type_master WHERE LOWER(bt_name) = LOWER(?) AND bt_id <> ? LIMIT 1");
if ($dup) {
    mysqli_stmt_bind_param($dup, "si", $bt_name, $bt_id);
    mysqli_stmt_execute($dup);
    $res = mysqli_stmt_get_result($dup);
    if ($res && mysqli_fetch_assoc($res)) {
        mysqli_stmt_close($dup);
        set_form_flash('bus_type_edit_' . $bt_id, $old, ['bt_name' => 'Another bus type already uses this name.'], 'Duplicate bus type name.');
        add_toast('Another bus type already uses this name.', 'warning', 'Duplicate Record');
        header("Location: bus_type_edit_data.php?bt_id=" . $bt_id);
        exit;
    }
    mysqli_stmt_close($dup);
}

$stmt = mysqli_prepare($cn, "UPDATE bus_type_master SET bt_name = ?, bt_description = ? WHERE bt_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssi", $bt_name, $bt_description, $bt_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        add_toast('Bus type updated successfully.', 'success', 'Updated');
        header("Location: view_bus_type_detail.php");
        exit;
    }
}

set_form_flash('bus_type_edit_' . $bt_id, $old, [], 'Could not update bus type record.');
add_toast('Could not update bus type record.', 'error', 'Update Failed');
header("Location: bus_type_edit_data.php?bt_id=" . $bt_id);
exit;

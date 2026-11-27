<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_admin_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    add_toast('Invalid delete request method.', 'error', 'Method Not Allowed');
    header("Location: view_bus_type_detail.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: view_bus_type_detail.php");
    exit;
}

$bt_id = (int)($_POST['bt_id'] ?? 0);
if ($bt_id <= 0) {
    add_toast('Invalid bus type selected.', 'error', 'Invalid ID');
    header("Location: view_bus_type_detail.php");
    exit;
}

$stmt = mysqli_prepare($cn, "DELETE FROM bus_type_master WHERE bt_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $bt_id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected > 0) {
        add_toast('Bus type deleted successfully.', 'success', 'Deleted');
        header("Location: view_bus_type_detail.php");
        exit;
    }
}

add_toast('Could not delete bus type or record was already removed.', 'warning', 'Delete Notice');
header("Location: view_bus_type_detail.php");
exit;

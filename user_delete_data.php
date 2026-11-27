<?php
require_once("connect.php");
require_once("auth_helpers.php");

$staff = require_staff_auth($cn, true);
$redirectUrl = ($staff['role'] === 'depomanager') ? 'd_view_user_detail.php' : 'view_user_detail.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    add_toast('Invalid delete request method.', 'error', 'Method Not Allowed');
    header("Location: " . $redirectUrl);
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: " . $redirectUrl);
    exit;
}

$user_id = (int)($_POST['user_id'] ?? 0);
if ($user_id <= 0) {
    add_toast('Invalid passenger selected.', 'error', 'Invalid ID');
    header("Location: " . $redirectUrl);
    exit;
}

$stmt = mysqli_prepare($cn, "DELETE FROM user_master WHERE user_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected > 0) {
        add_toast('Passenger account deleted successfully.', 'success', 'Deleted');
        header("Location: " . $redirectUrl);
        exit;
    }
}

add_toast('Could not delete passenger account or record was already removed.', 'warning', 'Delete Notice');
header("Location: " . $redirectUrl);
exit;

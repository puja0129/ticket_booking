<?php
require_once("connect.php");
require_once("auth_helpers.php");

$staff = require_staff_auth($cn, true);
$redirectUrl = ($staff['role'] === 'depomanager') ? 'd_view_feedback_detail.php' : 'view_feedback_detail.php';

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

$feedback_id = (int)($_POST['feedback_id'] ?? 0);
if ($feedback_id <= 0) {
    add_toast('Invalid feedback selected.', 'error', 'Invalid ID');
    header("Location: " . $redirectUrl);
    exit;
}

$stmt = mysqli_prepare($cn, "DELETE FROM feedback_master WHERE feedback_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $feedback_id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected > 0) {
        add_toast('Feedback deleted successfully.', 'success', 'Deleted');
        header("Location: " . $redirectUrl);
        exit;
    }
}

add_toast('Could not delete feedback or record was already removed.', 'warning', 'Delete Notice');
header("Location: " . $redirectUrl);
exit;

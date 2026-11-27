<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_admin_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    add_toast('Invalid delete request method.', 'error', 'Method Not Allowed');
    header("Location: view_dm_detail.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: view_dm_detail.php");
    exit;
}

$dm_id = (int)($_POST['dm_id'] ?? 0);
if ($dm_id <= 0) {
    add_toast('Invalid Depo Manager selected.', 'error', 'Invalid ID');
    header("Location: view_dm_detail.php");
    exit;
}

$stmt = mysqli_prepare($cn, "DELETE FROM depo_manager WHERE dm_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $dm_id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected > 0) {
        add_toast('Depo Manager deleted successfully.', 'success', 'Deleted');
        header("Location: view_dm_detail.php");
        exit;
    }
}

add_toast('Could not delete Depo Manager or record was already removed.', 'warning', 'Delete Notice');
header("Location: view_dm_detail.php");
exit;

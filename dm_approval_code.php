<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_admin_auth($cn, true);
ensure_depo_approval_column($cn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    add_toast('Invalid approval request method.', 'error', 'Method Not Allowed');
    header("Location: view_dm_detail.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: view_dm_detail.php");
    exit;
}

$dm_id  = (int)($_POST['dm_id'] ?? 0);
$action = strtolower(trim((string)($_POST['action'] ?? '')));

if ($dm_id <= 0 || !in_array($action, ['approve', 'reject'], true)) {
    add_toast('Invalid Depo Manager approval action.', 'error', 'Invalid Request');
    header("Location: view_dm_detail.php");
    exit;
}

$newStatus = ($action === 'approve') ? 'APPROVED' : 'REJECTED';

$stmt = mysqli_prepare($cn, "UPDATE depo_manager SET dm_status = ? WHERE dm_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "si", $newStatus, $dm_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        if ($newStatus === 'APPROVED') {
            add_toast('Depo Manager account approved and activated.', 'success', 'Account Approved');
        } else {
            add_toast('Depo Manager registration request declined.', 'warning', 'Request Declined');
        }
        header("Location: view_dm_detail.php");
        exit;
    }
}

add_toast('Could not update Depo Manager approval status.', 'error', 'Database Error');
header("Location: view_dm_detail.php");
exit;

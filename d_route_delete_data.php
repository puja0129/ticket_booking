<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_depo_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    add_toast('Invalid delete request method.', 'error', 'Method Not Allowed');
    header("Location: d_view_route_deatil.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: d_view_route_deatil.php");
    exit;
}

$route_id = (int)($_POST['route_id'] ?? 0);
if ($route_id <= 0) {
    add_toast('Invalid route selected.', 'error', 'Invalid ID');
    header("Location: d_view_route_deatil.php");
    exit;
}

$stmt = mysqli_prepare($cn, "DELETE FROM route_master WHERE route_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $route_id);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected > 0) {
        add_toast('Route deleted successfully.', 'success', 'Deleted');
        header("Location: d_view_route_deatil.php");
        exit;
    }
}

add_toast('Could not delete route or record was already removed.', 'warning', 'Delete Notice');
header("Location: d_view_route_deatil.php");
exit;

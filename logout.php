<?php
require_once("auth_helpers.php");
ensure_session_started();

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
session_destroy();

session_start();
session_regenerate_id(true);
add_toast('You have been signed out safely.', 'info', 'Signed Out');
header("Location: login.php");
exit;

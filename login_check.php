<?php
require_once("connect.php");
require_once("auth_helpers.php");
ensure_session_started();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['csrf_token']) && !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['login_error'] = "Your session expired. Please refresh and try signing in again.";
    add_toast($_SESSION['login_error'], 'error', 'Session Expired');
    header("Location: login.php");
    exit;
}

$email = trim((string)($_POST['email'] ?? $_POST['user_email'] ?? ''));
$password = (string)($_POST['password'] ?? $_POST['user_password'] ?? '');

if ($email === '' || $password === '') {
    set_form_flash('login', ['email' => $email], [], 'Please enter both email address and password.');
    add_toast('Please enter both email address and password.', 'warning', 'Missing Credentials');
    header("Location: login.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_form_flash('login', ['email' => $email], [], 'Please enter a valid email address.');
    add_toast('Please enter a valid email address.', 'warning', 'Invalid Email');
    header("Location: login.php");
    exit;
}

$authResult = authenticate_account_by_credentials($cn, $email, $password);

if ($authResult['status'] === 'ambiguous') {
    set_form_flash(
        'login',
        ['email' => $email],
        [],
        'Multiple role accounts matched these exact credentials. Please contact the administrator to resolve duplicate credentials.'
    );
    add_toast('Ambiguous account credentials detected across roles.', 'error', 'Sign In Blocked');
    header("Location: login.php");
    exit;
}

if ($authResult['status'] === 'pending') {
    set_form_flash(
        'login',
        ['email' => $email],
        [],
        'Your Depo Manager account is currently pending Administrator approval. Please wait until an Admin approves your account.'
    );
    add_toast('Account is awaiting Administrator approval.', 'warning', 'Approval Pending');
    header("Location: login.php");
    exit;
}

if ($authResult['status'] === 'rejected') {
    set_form_flash(
        'login',
        ['email' => $email],
        [],
        'Your Depo Manager registration request was declined by an Administrator.'
    );
    add_toast('Depo Manager registration request was declined.', 'error', 'Access Declined');
    header("Location: login.php");
    exit;
}

if ($authResult['status'] !== 'ok') {
    set_form_flash('login', ['email' => $email], [], 'Invalid email address or password.');
    add_toast('Invalid email address or password.', 'error', 'Authentication Failed');
    header("Location: login.php");
    exit;
}

$account = $authResult['account'];
$intended_tt_id = (int)($_SESSION['intended_tt_id'] ?? 0);

session_regenerate_id(true);
clear_role_session_keys();

$_SESSION['auth_role'] = $account['role'];
$_SESSION['auth_id']   = $account['id'];
$_SESSION['auth_name'] = $account['name'];

if ($account['role'] === 'admin') {
    $_SESSION['username'] = $account['email'];
    unset($_SESSION['intended_tt_id'], $_SESSION['intended_journey_date']);
    add_toast('Welcome back, ' . $account['name'] . '!', 'success', 'Admin Signed In');
    header("Location: admin_page.php");
    exit;
}

if ($account['role'] === 'depomanager') {
    $_SESSION['d_username'] = $account['email'];
    unset($_SESSION['intended_tt_id'], $_SESSION['intended_journey_date']);
    add_toast('Welcome back, ' . $account['name'] . '!', 'success', 'Depo Manager Signed In');
    header("Location: depomanager_page.php");
    exit;
}

// Default: Passenger (user)
$_SESSION['r_username'] = $account['email'];
add_toast('Welcome back, ' . $account['name'] . '!', 'success', 'Signed In');

if ($intended_tt_id > 0) {
    unset($_SESSION['intended_tt_id']);
    header("Location: book_now.php?tt_id=" . $intended_tt_id);
    exit;
}

header("Location: user_home.php");
exit;

<?php
/**
 * Shared authentication, role authorization, CSRF, validation, and toast flash helpers.
 */

if (!function_exists('ensure_session_started')) {
    function ensure_session_started()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('get_or_create_csrf_token')) {
    function get_or_create_csrf_token($session_key = 'csrf_token')
    {
        ensure_session_started();
        if (empty($_SESSION[$session_key])) {
            $_SESSION[$session_key] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$session_key];
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token($token_or_key, $submitted_token = null)
    {
        ensure_session_started();
        if (func_num_args() >= 2) {
            $session_key = (string)$token_or_key;
            $token = (string)$submitted_token;
        } else {
            $session_key = 'csrf_token';
            $token = (string)$token_or_key;
        }
        if (empty($_SESSION[$session_key]) || $token === '') {
            return false;
        }
        return hash_equals($_SESSION[$session_key], $token);
    }
}

function csrf_input_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(get_or_create_csrf_token()) . '">';
}

function add_toast($message, $type = 'info', $title = '')
{
    ensure_session_started();
    if (!isset($_SESSION['gsrtc_toasts']) || !is_array($_SESSION['gsrtc_toasts'])) {
        $_SESSION['gsrtc_toasts'] = [];
    }
    $_SESSION['gsrtc_toasts'][] = [
        'message' => (string)$message,
        'type'    => (string)$type,
        'title'   => (string)$title,
    ];
}

function consume_toasts()
{
    ensure_session_started();
    $toasts = $_SESSION['gsrtc_toasts'] ?? [];
    unset($_SESSION['gsrtc_toasts']);
    return is_array($toasts) ? $toasts : [];
}

function render_toast_payload()
{
    $toasts = consume_toasts();
    $json = json_encode($toasts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    return '<div id="gsrtc-toast-data" data-toasts="' . e($json ?: '[]') . '" style="display:none;"></div>';
}

function set_form_flash($key, array $old = [], array $errors = [], $summary = '')
{
    ensure_session_started();
    $_SESSION['gsrtc_form_flash'][$key] = [
        'old'     => $old,
        'errors'  => $errors,
        'summary' => (string)$summary,
    ];
}

function consume_form_flash($key)
{
    ensure_session_started();
    $flash = $_SESSION['gsrtc_form_flash'][$key] ?? ['old' => [], 'errors' => [], 'summary' => ''];
    unset($_SESSION['gsrtc_form_flash'][$key]);
    return $flash;
}

function old_field(array $flash, $field, $fallback = '')
{
    if (isset($flash['old']) && array_key_exists($field, $flash['old'])) {
        return (string)$flash['old'][$field];
    }
    return (string)$fallback;
}

function field_error(array $flash, $field)
{
    return isset($flash['errors'][$field]) ? (string)$flash['errors'][$field] : '';
}

/**
 * Ensures depo_manager.dm_status exists while keeping all pre-existing accounts APPROVED.
 */
function ensure_depo_approval_column($cn)
{
    static $checked = false;
    if ($checked || !$cn) {
        return;
    }
    $checked = true;
    $res = @mysqli_query($cn, "SHOW COLUMNS FROM depo_manager LIKE 'dm_status'");
    if ($res && mysqli_num_rows($res) === 0) {
        @mysqli_query($cn, "ALTER TABLE depo_manager ADD COLUMN dm_status VARCHAR(20) NOT NULL DEFAULT 'APPROVED'");
    }
}

/**
 * Checks whether an email exists in any role table (admin_master, depo_manager, user_master).
 */
function email_exists_anywhere($cn, $email, $excludeRole = null, $excludeId = 0)
{
    $email = trim((string)$email);
    if ($email === '') {
        return false;
    }

    // Check admin_master
    $s1 = mysqli_prepare($cn, "SELECT admin_id FROM admin_master WHERE LOWER(admin_email) = LOWER(?) LIMIT 1");
    if ($s1) {
        mysqli_stmt_bind_param($s1, "s", $email);
        mysqli_stmt_execute($s1);
        $r1 = mysqli_stmt_get_result($s1);
        $found = ($r1 && mysqli_fetch_assoc($r1));
        mysqli_stmt_close($s1);
        if ($found) {
            return true;
        }
    }

    // Check depo_manager
    if ($excludeRole === 'depomanager' && $excludeId > 0) {
        $s2 = mysqli_prepare($cn, "SELECT dm_id FROM depo_manager WHERE LOWER(dm_email) = LOWER(?) AND dm_id <> ? LIMIT 1");
        if ($s2) {
            mysqli_stmt_bind_param($s2, "si", $email, $excludeId);
            mysqli_stmt_execute($s2);
            $r2 = mysqli_stmt_get_result($s2);
            $found = ($r2 && mysqli_fetch_assoc($r2));
            mysqli_stmt_close($s2);
            if ($found) {
                return true;
            }
        }
    } else {
        $s2 = mysqli_prepare($cn, "SELECT dm_id FROM depo_manager WHERE LOWER(dm_email) = LOWER(?) LIMIT 1");
        if ($s2) {
            mysqli_stmt_bind_param($s2, "s", $email);
            mysqli_stmt_execute($s2);
            $r2 = mysqli_stmt_get_result($s2);
            $found = ($r2 && mysqli_fetch_assoc($r2));
            mysqli_stmt_close($s2);
            if ($found) {
                return true;
            }
        }
    }

    // Check user_master
    if ($excludeRole === 'user' && $excludeId > 0) {
        $s3 = mysqli_prepare($cn, "SELECT user_id FROM user_master WHERE LOWER(user_email) = LOWER(?) AND user_id <> ? LIMIT 1");
        if ($s3) {
            mysqli_stmt_bind_param($s3, "si", $email, $excludeId);
            mysqli_stmt_execute($s3);
            $r3 = mysqli_stmt_get_result($s3);
            $found = ($r3 && mysqli_fetch_assoc($r3));
            mysqli_stmt_close($s3);
            if ($found) {
                return true;
            }
        }
    } else {
        $s3 = mysqli_prepare($cn, "SELECT user_id FROM user_master WHERE LOWER(user_email) = LOWER(?) LIMIT 1");
        if ($s3) {
            mysqli_stmt_bind_param($s3, "s", $email);
            mysqli_stmt_execute($s3);
            $r3 = mysqli_stmt_get_result($s3);
            $found = ($r3 && mysqli_fetch_assoc($r3));
            mysqli_stmt_close($s3);
            if ($found) {
                return true;
            }
        }
    }

    return false;
}

function verify_account_password($inputPassword, $storedPassword)
{
    $input = (string)$inputPassword;
    $stored = (string)$storedPassword;
    if ($stored === '') {
        return false;
    }
    if (preg_match('/^\$(2[ayb]|argon2i|argon2id)\$/', $stored)) {
        return password_verify($input, $stored);
    }
    return hash_equals($stored, $input);
}

function clear_role_session_keys()
{
    unset(
        $_SESSION['username'],
        $_SESSION['password'],
        $_SESSION['r_username'],
        $_SESSION['r_password'],
        $_SESSION['d_username'],
        $_SESSION['d_password'],
        $_SESSION['auth_role'],
        $_SESSION['auth_id'],
        $_SESSION['auth_name']
    );
}

/**
 * Verify email + password across admin_master, depo_manager, and user_master without role selection.
 */
function authenticate_account_by_credentials($cn, $email, $password)
{
    ensure_depo_approval_column($cn);

    $email = trim((string)$email);
    $password = (string)$password;
    $matches = [];
    $blockedDmStatuses = [];

    // 1. Check Admin Master
    $stmtAdmin = mysqli_prepare($cn, "SELECT admin_id, admin_name, admin_email, admin_password FROM admin_master WHERE LOWER(admin_email) = LOWER(?)");
    if ($stmtAdmin) {
        mysqli_stmt_bind_param($stmtAdmin, "s", $email);
        mysqli_stmt_execute($stmtAdmin);
        $res = mysqli_stmt_get_result($stmtAdmin);
        while ($res && ($row = mysqli_fetch_assoc($res))) {
            if (verify_account_password($password, $row['admin_password'])) {
                $matches[] = [
                    'role'  => 'admin',
                    'id'    => (int)$row['admin_id'],
                    'name'  => (string)$row['admin_name'],
                    'email' => (string)$row['admin_email'],
                ];
            }
        }
        mysqli_stmt_close($stmtAdmin);
    }

    // 2. Check Depo Manager (enforce Admin approval status)
    $stmtDm = mysqli_prepare($cn, "SELECT dm_id, dm_name, dm_email, dm_password, dm_status FROM depo_manager WHERE LOWER(dm_email) = LOWER(?)");
    if ($stmtDm) {
        mysqli_stmt_bind_param($stmtDm, "s", $email);
        mysqli_stmt_execute($stmtDm);
        $res = mysqli_stmt_get_result($stmtDm);
        while ($res && ($row = mysqli_fetch_assoc($res))) {
            if (verify_account_password($password, $row['dm_password'])) {
                $dmStatus = strtoupper(trim((string)($row['dm_status'] ?? 'APPROVED')));
                if ($dmStatus === 'APPROVED' || $dmStatus === '') {
                    $matches[] = [
                        'role'  => 'depomanager',
                        'id'    => (int)$row['dm_id'],
                        'name'  => (string)$row['dm_name'],
                        'email' => (string)$row['dm_email'],
                    ];
                } else {
                    $blockedDmStatuses[] = $dmStatus;
                }
            }
        }
        mysqli_stmt_close($stmtDm);
    }

    // 3. Check Passenger User Master
    $stmtUser = mysqli_prepare($cn, "SELECT user_id, user_name, user_email, user_password FROM user_master WHERE LOWER(user_email) = LOWER(?)");
    if ($stmtUser) {
        mysqli_stmt_bind_param($stmtUser, "s", $email);
        mysqli_stmt_execute($stmtUser);
        $res = mysqli_stmt_get_result($stmtUser);
        while ($res && ($row = mysqli_fetch_assoc($res))) {
            if (verify_account_password($password, $row['user_password'])) {
                $matches[] = [
                    'role'  => 'user',
                    'id'    => (int)$row['user_id'],
                    'name'  => (string)$row['user_name'],
                    'email' => (string)$row['user_email'],
                ];
            }
        }
        mysqli_stmt_close($stmtUser);
    }

    if (count($matches) > 1) {
        return ['status' => 'ambiguous', 'count' => count($matches)];
    }
    if (count($matches) === 1) {
        return ['status' => 'ok', 'account' => $matches[0]];
    }
    if (!empty($blockedDmStatuses)) {
        if (in_array('PENDING', $blockedDmStatuses, true)) {
            return ['status' => 'pending'];
        }
        return ['status' => 'rejected'];
    }
    return ['status' => 'invalid'];
}

function current_logged_role()
{
    ensure_session_started();
    if (!empty($_SESSION['username'])) {
        return 'admin';
    }
    if (!empty($_SESSION['d_username'])) {
        return 'depomanager';
    }
    if (!empty($_SESSION['r_username'])) {
        return 'user';
    }
    return null;
}

function dashboard_for_role($role)
{
    if ($role === 'admin') {
        return 'admin_page.php';
    }
    if ($role === 'depomanager') {
        return 'depomanager_page.php';
    }
    if ($role === 'user') {
        return 'user_home.php';
    }
    return 'login.php';
}

function get_authenticated_admin($cn)
{
    ensure_session_started();
    $email = trim((string)($_SESSION['username'] ?? ''));
    if ($email === '') {
        return null;
    }
    $stmt = mysqli_prepare($cn, "SELECT admin_id, admin_name, admin_email FROM admin_master WHERE admin_email = ? LIMIT 1");
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

function get_authenticated_depo_manager($cn)
{
    ensure_session_started();
    ensure_depo_approval_column($cn);
    $email = trim((string)($_SESSION['d_username'] ?? ''));
    if ($email === '') {
        return null;
    }
    $stmt = mysqli_prepare($cn, "SELECT dm_id, dm_name, dm_email, dm_deponame, dm_status FROM depo_manager WHERE dm_email = ? AND dm_status = 'APPROVED' LIMIT 1");
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

function get_authenticated_passenger($cn)
{
    ensure_session_started();
    $email = trim((string)($_SESSION['r_username'] ?? ''));
    if ($email === '') {
        return null;
    }
    $stmt = mysqli_prepare($cn, "SELECT user_id, user_name, user_email, user_mobile FROM user_master WHERE user_email = ? LIMIT 1");
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

function render_forbidden_page($requiredRoleLabel, $currentRole)
{
    http_response_code(403);
    $backUrl = dashboard_for_role($currentRole);
    $backLabel = $currentRole ? 'Return to My Dashboard' : 'Go to Login';
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>403 Access Denied | GSRTC Portal</title>';
    echo '<link rel="icon" type="image/x-icon" href="favicon.ico">';
    echo '<link rel="shortcut icon" type="image/x-icon" href="favicon.ico">';
    echo '<link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">';
    echo '<link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">';
    echo '<link rel="stylesheet" href="css/bootstrap.min.css">';
    echo '<style>body{background:#f1f5f9;font-family:Poppins,Segoe UI,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;}';
    echo '.box{background:#fff;border:1px solid #dce5f1;border-radius:16px;padding:36px;max-width:460px;width:100%;text-align:center;box-shadow:0 16px 38px rgba(0,47,108,.10);}';
    echo '.badge-code{display:inline-block;padding:6px 14px;border-radius:999px;background:rgba(220,38,38,.12);color:#b91c1c;font-weight:700;font-size:.8rem;margin-bottom:14px;}';
    echo 'h2{color:#002f6c;font-weight:700;margin-bottom:10px;font-size:1.45rem;}p{color:#475569;font-size:.94rem;margin-bottom:24px;}';
    echo '.btn-navy{display:inline-block;background:#002f6c;color:#fff;padding:11px 22px;border-radius:10px;font-weight:600;text-decoration:none;}</style></head><body>';
    echo '<div class="box"><span class="badge-code">HTTP 403 &bull; Access Denied</span>';
    echo '<h2>Restricted Area</h2>';
    echo '<p>This page or action requires <strong>' . e($requiredRoleLabel) . '</strong> authorization.</p>';
    echo '<a class="btn-navy" href="' . e($backUrl) . '">' . e($backLabel) . '</a></div></body></html>';
    exit;
}

function require_admin_auth($cn, $isMutator = false)
{
    $admin = get_authenticated_admin($cn);
    if ($admin) {
        return $admin;
    }
    $role = current_logged_role();
    if ($role !== null && $role !== 'admin') {
        render_forbidden_page('Administrator', $role);
    }
    if ($isMutator) {
        render_forbidden_page('Administrator', null);
    }
    add_toast('Please sign in with an Administrator account to access the Admin Panel.', 'warning', 'Sign In Required');
    header('Location: login.php');
    exit;
}

function require_depo_auth($cn, $isMutator = false)
{
    $dm = get_authenticated_depo_manager($cn);
    if ($dm) {
        return $dm;
    }
    $role = current_logged_role();
    if ($role !== null && $role !== 'depomanager') {
        render_forbidden_page('Depo Manager', $role);
    }
    if ($isMutator) {
        render_forbidden_page('Depo Manager', null);
    }
    add_toast('Please sign in with an approved Depo Manager account to continue.', 'warning', 'Sign In Required');
    header('Location: login.php');
    exit;
}

function require_staff_auth($cn, $isMutator = false)
{
    $admin = get_authenticated_admin($cn);
    if ($admin) {
        return ['role' => 'admin', 'account' => $admin];
    }
    $dm = get_authenticated_depo_manager($cn);
    if ($dm) {
        return ['role' => 'depomanager', 'account' => $dm];
    }
    $role = current_logged_role();
    if ($role === 'user' || $isMutator) {
        render_forbidden_page('Administrator or Depo Manager', $role);
    }
    add_toast('Please sign in with staff credentials to continue.', 'warning', 'Sign In Required');
    header('Location: login.php');
    exit;
}

function require_passenger_auth($cn, $isMutator = false)
{
    $user = get_authenticated_passenger($cn);
    if ($user) {
        return $user;
    }
    $role = current_logged_role();
    if ($role !== null && $role !== 'user') {
        render_forbidden_page('Passenger', $role);
    }
    if ($isMutator) {
        render_forbidden_page('Passenger', null);
    }
    add_toast('Please sign in with your passenger account to continue.', 'warning', 'Sign In Required');
    header('Location: login.php');
    exit;
}

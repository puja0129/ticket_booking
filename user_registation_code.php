<?php
require_once("connect.php");
require_once("auth_helpers.php");
ensure_session_started();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: user_registration.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $_SESSION['reg_error'] = "Invalid form security token. Please refresh and try again.";
    add_toast($_SESSION['reg_error'], 'error', 'Security Check');
    header("Location: user_registration.php");
    exit;
}

$account_type  = strtolower(trim((string)($_POST["account_type"] ?? "")));
$user_name     = trim((string)($_POST["user_name"] ?? $_POST["dm_name"] ?? ""));
$user_address  = trim((string)($_POST["user_address"] ?? $_POST["dm_address"] ?? ""));
$user_city     = trim((string)($_POST["user_city"] ?? $_POST["dm_city"] ?? ""));
$user_pincode  = trim((string)($_POST["user_pincode"] ?? $_POST["dm_pincode"] ?? ""));
$user_mobile   = trim((string)($_POST["user_mobile"] ?? $_POST["dm_contactno"] ?? ""));
$user_email    = trim((string)($_POST["user_email"] ?? $_POST["dm_email"] ?? ""));
$user_password = (string)($_POST["user_password"] ?? $_POST["dm_password"] ?? "");
$select_gender = trim((string)($_POST["select_gender"] ?? ""));
$dm_deponame   = trim((string)($_POST["dm_deponame"] ?? ""));

$old = [
    'account_type'  => $account_type,
    'user_name'     => $user_name,
    'user_address'  => $user_address,
    'user_city'     => $user_city,
    'user_pincode'  => $user_pincode,
    'user_mobile'   => $user_mobile,
    'user_email'    => $user_email,
    'select_gender' => $select_gender,
    'dm_deponame'   => $dm_deponame,
];

// Never trust role selection blindly: explicitly forbid public Admin creation & unknown roles
if ($account_type === 'admin') {
    $old['account_type'] = 'passenger';
    $_SESSION['reg_error']  = "Administrator accounts cannot be created through public registration.";
    $_SESSION['reg_old']    = $old;
    $_SESSION['reg_errors'] = ['account_type' => 'Public registration is restricted to Passenger or Depo Manager requests.'];
    add_toast($_SESSION['reg_error'], 'error', 'Unauthorized Role');
    header("Location: user_registration.php");
    exit;
}

if (!in_array($account_type, ['passenger', 'depomanager'], true)) {
    $old['account_type'] = 'passenger';
    $_SESSION['reg_error']  = "Please select a valid account type (Passenger or Depo Manager).";
    $_SESSION['reg_old']    = $old;
    $_SESSION['reg_errors'] = ['account_type' => 'Invalid account type selected.'];
    add_toast($_SESSION['reg_error'], 'warning', 'Invalid Role');
    header("Location: user_registration.php");
    exit;
}

$errors = [];

// Role-specific server validation matching DB column constraints
if ($account_type === 'passenger') {
    if (mb_strlen($user_name) < 2 || mb_strlen($user_name) > 50) {
        $errors['user_name'] = "Full name must be between 2 and 50 characters.";
    }
    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL) || strlen($user_email) > 50) {
        $errors['user_email'] = "Please enter a valid email address (max 50 characters).";
    }
    if (!preg_match('/^[0-9]{10}$/', $user_mobile)) {
        $errors['user_mobile'] = "Mobile number must be exactly 10 digits.";
    }
    if (!in_array($select_gender, ['Men', 'Women'], true)) {
        $errors['select_gender'] = "Please select a valid gender.";
    }
    if (mb_strlen($user_city) < 2 || mb_strlen($user_city) > 50) {
        $errors['user_city'] = "City must be between 2 and 50 characters.";
    }
    if (!preg_match('/^[0-9]{6}$/', $user_pincode)) {
        $errors['user_pincode'] = "Pincode must be exactly 6 digits.";
    }
    if (strlen($user_password) < 4 || strlen($user_password) > 15) {
        $errors['user_password'] = "Password must be between 4 and 15 characters.";
    }
    if (mb_strlen($user_address) < 4 || mb_strlen($user_address) > 150) {
        $errors['user_address'] = "Address must be between 4 and 150 characters.";
    }
} else {
    if (mb_strlen($user_name) < 2 || mb_strlen($user_name) > 25) {
        $errors['user_name'] = "Full name must be between 2 and 25 characters.";
    }
    if (mb_strlen($dm_deponame) < 2 || mb_strlen($dm_deponame) > 25) {
        $errors['dm_deponame'] = "Depot name must be between 2 and 25 characters.";
    }
    if (!filter_var($user_email, FILTER_VALIDATE_EMAIL) || strlen($user_email) > 50) {
        $errors['user_email'] = "Please enter a valid email address (max 50 characters).";
    }
    if (!preg_match('/^[0-9]{10}$/', $user_mobile)) {
        $errors['user_mobile'] = "Contact number must be exactly 10 digits.";
    }
    if (mb_strlen($user_city) < 2 || mb_strlen($user_city) > 25) {
        $errors['user_city'] = "City must be between 2 and 25 characters.";
    }
    if (!preg_match('/^[0-9]{6}$/', $user_pincode)) {
        $errors['user_pincode'] = "Pincode must be exactly 6 digits.";
    }
    if (strlen($user_password) < 4 || strlen($user_password) > 50) {
        $errors['user_password'] = "Password must be between 4 and 50 characters.";
    }
    if (mb_strlen($user_address) < 4 || mb_strlen($user_address) > 150) {
        $errors['user_address'] = "Address must be between 4 and 150 characters.";
    }
}

if (!empty($errors)) {
    $_SESSION['reg_error']  = "Please correct the highlighted fields and try again.";
    $_SESSION['reg_old']    = $old;
    $_SESSION['reg_errors'] = $errors;
    add_toast($_SESSION['reg_error'], 'warning', 'Validation Error');
    header("Location: user_registration.php");
    exit;
}

// Check duplicate email across all role tables to prevent cross-table email ambiguity
if (email_exists_anywhere($cn, $user_email)) {
    $_SESSION['reg_error']  = "An account with this email already exists. Please sign in or use a different email.";
    $_SESSION['reg_old']    = $old;
    $_SESSION['reg_errors'] = ['user_email' => 'This email is already registered.'];
    add_toast($_SESSION['reg_error'], 'warning', 'Duplicate Email');
    header("Location: user_registration.php");
    exit;
}

if ($account_type === 'passenger') {
    $stmt = mysqli_prepare(
        $cn,
        "INSERT INTO user_master (user_name, user_address, user_city, user_pincode, user_mobile, user_email, user_password, select_gender)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssssss", $user_name, $user_address, $user_city, $user_pincode, $user_mobile, $user_email, $user_password, $select_gender);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        if ($ok) {
            $_SESSION['register_success'] = "Passenger registration successful! Please sign in with your new account.";
            add_toast('Passenger registration successful! You can now sign in.', 'success', 'Account Created');
            header("Location: login.php");
            exit;
        }
    }
} else {
    // Public Depo Manager registrations NEVER grant immediate active access:
    // enforce server-controlled PENDING status requiring Admin approval in view_dm_detail.php
    ensure_depo_approval_column($cn);
    $pendingStatus = 'PENDING';
    $stmt = mysqli_prepare(
        $cn,
        "INSERT INTO depo_manager (dm_name, dm_address, dm_city, dm_pincode, dm_deponame, dm_contactno, dm_email, dm_password, dm_status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssssss", $user_name, $user_address, $user_city, $user_pincode, $dm_deponame, $user_mobile, $user_email, $user_password, $pendingStatus);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        if ($ok) {
            $_SESSION['register_pending'] = "Depo Manager request submitted! An Administrator must approve your account before you can sign in.";
            add_toast('Depo Manager request submitted for Admin approval.', 'info', 'Approval Pending');
            header("Location: login.php");
            exit;
        }
    }
}

$_SESSION['reg_error'] = "Could not complete registration. Please try again.";
$_SESSION['reg_old']   = $old;
add_toast($_SESSION['reg_error'], 'error', 'Registration Failed');
header("Location: user_registration.php");
exit;

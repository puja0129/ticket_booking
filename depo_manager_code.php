<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_admin_auth($cn, true);
ensure_depo_approval_column($cn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_dm_detail.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: depo_manager.php");
    exit;
}

$dm_name      = trim((string)($_POST["dm_name"] ?? ""));
$dm_address   = trim((string)($_POST["dm_address"] ?? ""));
$dm_city      = trim((string)($_POST["dm_city"] ?? ""));
$dm_pincode   = trim((string)($_POST["dm_pincode"] ?? ""));
$dm_deponame  = trim((string)($_POST["dm_deponame"] ?? ""));
$dm_contactno = trim((string)($_POST["dm_contactno"] ?? ""));
$dm_email     = trim((string)($_POST["dm_email"] ?? ""));
$dm_password  = (string)($_POST["dm_password"] ?? "");

$old = [
    'dm_name'      => $dm_name,
    'dm_address'   => $dm_address,
    'dm_city'      => $dm_city,
    'dm_pincode'   => $dm_pincode,
    'dm_deponame'  => $dm_deponame,
    'dm_contactno' => $dm_contactno,
    'dm_email'     => $dm_email,
];

$errors = [];
if (mb_strlen($dm_name) < 2 || mb_strlen($dm_name) > 25) {
    $errors['dm_name'] = "Full name must be between 2 and 25 characters.";
}
if (mb_strlen($dm_deponame) < 2 || mb_strlen($dm_deponame) > 25) {
    $errors['dm_deponame'] = "Depot name must be between 2 and 25 characters.";
}
if (!preg_match('/^[0-9]{10}$/', $dm_contactno)) {
    $errors['dm_contactno'] = "Contact number must be exactly 10 digits.";
}
if (!filter_var($dm_email, FILTER_VALIDATE_EMAIL) || strlen($dm_email) > 50) {
    $errors['dm_email'] = "Please enter a valid email address (max 50 characters).";
}
if (mb_strlen($dm_city) < 2 || mb_strlen($dm_city) > 25) {
    $errors['dm_city'] = "City must be between 2 and 25 characters.";
}
if (!preg_match('/^[0-9]{6}$/', $dm_pincode)) {
    $errors['dm_pincode'] = "Pincode must be exactly 6 digits.";
}
if (strlen($dm_password) < 4 || strlen($dm_password) > 50) {
    $errors['dm_password'] = "Password must be between 4 and 50 characters.";
}
if (mb_strlen($dm_address) < 4 || mb_strlen($dm_address) > 150) {
    $errors['dm_address'] = "Address must be between 4 and 150 characters.";
}

if (!empty($errors)) {
    set_form_flash('dm_add', $old, $errors, 'Please correct the highlighted fields.');
    add_toast('Please fix the validation errors.', 'warning', 'Validation Error');
    header("Location: depo_manager.php");
    exit;
}

if (email_exists_anywhere($cn, $dm_email)) {
    set_form_flash('dm_add', $old, ['dm_email' => 'An account with this email already exists.'], 'Duplicate email address.');
    add_toast('An account with this email already exists.', 'warning', 'Duplicate Record');
    header("Location: depo_manager.php");
    exit;
}

$status = 'APPROVED';
$stmt = mysqli_prepare(
    $cn,
    "INSERT INTO depo_manager (dm_name, dm_address, dm_city, dm_pincode, dm_deponame, dm_contactno, dm_email, dm_password, dm_status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssssssss", $dm_name, $dm_address, $dm_city, $dm_pincode, $dm_deponame, $dm_contactno, $dm_email, $dm_password, $status);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        add_toast('Depo Manager account created and activated.', 'success', 'Depo Manager Added');
        header("Location: view_dm_detail.php");
        exit;
    }
}

set_form_flash('dm_add', $old, [], 'Could not create Depo Manager account.');
add_toast('Could not create Depo Manager account.', 'error', 'Database Error');
header("Location: depo_manager.php");
exit;

<?php
require_once("connect.php");
require_once("auth_helpers.php");

require_admin_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_user_detail.php");
    exit;
}

$user_id = (int)($_POST["user_id"] ?? 0);
if ($user_id <= 0) {
    add_toast('Invalid passenger ID.', 'error', 'Invalid Request');
    header("Location: view_user_detail.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    add_toast('Invalid security token. Please refresh and try again.', 'error', 'Security Check');
    header("Location: user_edit_data.php?user_id=" . $user_id);
    exit;
}

$user_name     = trim((string)($_POST["user_name"] ?? ""));
$user_address  = trim((string)($_POST["user_address"] ?? ""));
$user_city     = trim((string)($_POST["user_city"] ?? ""));
$user_pincode  = trim((string)($_POST["user_pincode"] ?? ""));
$user_mobile   = trim((string)($_POST["user_mobile"] ?? ""));
$user_email    = trim((string)($_POST["user_email"] ?? ""));
$user_password = (string)($_POST["user_password"] ?? "");
$select_gender = trim((string)($_POST["select_gender"] ?? ""));

$old = [
    'user_name'     => $user_name,
    'user_address'  => $user_address,
    'user_city'     => $user_city,
    'user_pincode'  => $user_pincode,
    'user_mobile'   => $user_mobile,
    'user_email'    => $user_email,
    'select_gender' => $select_gender,
];

$errors = [];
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

if (!empty($errors)) {
    set_form_flash('user_edit_' . $user_id, $old, $errors, 'Please correct the highlighted fields.');
    add_toast('Please fix the validation errors.', 'warning', 'Validation Error');
    header("Location: user_edit_data.php?user_id=" . $user_id);
    exit;
}

if (email_exists_anywhere($cn, $user_email, 'user', $user_id)) {
    set_form_flash('user_edit_' . $user_id, $old, ['user_email' => 'Another account already uses this email.'], 'Duplicate email address.');
    add_toast('Another account already uses this email.', 'warning', 'Duplicate Record');
    header("Location: user_edit_data.php?user_id=" . $user_id);
    exit;
}

$stmt = mysqli_prepare(
    $cn,
    "UPDATE user_master
     SET user_name = ?, user_address = ?, user_city = ?, user_pincode = ?, user_mobile = ?, user_email = ?, user_password = ?, select_gender = ?
     WHERE user_id = ?"
);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssssssi", $user_name, $user_address, $user_city, $user_pincode, $user_mobile, $user_email, $user_password, $select_gender, $user_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        add_toast('Passenger profile updated successfully.', 'success', 'Updated');
        header("Location: view_user_detail.php");
        exit;
    }
}

set_form_flash('user_edit_' . $user_id, $old, [], 'Could not update passenger profile.');
add_toast('Could not update passenger profile.', 'error', 'Update Failed');
header("Location: user_edit_data.php?user_id=" . $user_id);
exit;

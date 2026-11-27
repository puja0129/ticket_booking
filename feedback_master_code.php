<?php
require_once("connect.php");
require_once("auth_helpers.php");

$user = require_passenger_auth($cn, true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: feedback_master.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $_SESSION['feedback_error'] = "Invalid form security token. Please refresh and try again.";
    add_toast($_SESSION['feedback_error'], 'error', 'Security Check');
    header("Location: feedback_master.php");
    exit;
}

$feedback_message = trim((string)($_POST["feedback_message"] ?? ""));
$user_id = (int)$user['user_id'];
$cdate = date("d/m/Y");

if (mb_strlen($feedback_message) < 5 || mb_strlen($feedback_message) > 150) {
    set_form_flash(
        'feedback',
        ['feedback_message' => $feedback_message],
        ['feedback_message' => 'Feedback message must be between 5 and 150 characters.'],
        'Please enter a clear feedback message (5 to 150 characters).'
    );
    $_SESSION['feedback_error'] = "Feedback message must be between 5 and 150 characters.";
    add_toast($_SESSION['feedback_error'], 'warning', 'Validation Error');
    header("Location: feedback_master.php");
    exit;
}

$stmt = mysqli_prepare($cn, "INSERT INTO feedback_master (feedback_message, user_id, feedback_date) VALUES (?, ?, ?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sis", $feedback_message, $user_id, $cdate);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if ($ok) {
        $_SESSION['feedback_success'] = "Thank you! Your feedback has been submitted successfully.";
        add_toast('Your feedback has been submitted!', 'success', 'Feedback Saved');
        header("Location: feedback_master.php");
        exit;
    }
}

$_SESSION['feedback_error'] = "Could not save your feedback. Please try again.";
set_form_flash('feedback', ['feedback_message' => $feedback_message], [], $_SESSION['feedback_error']);
add_toast($_SESSION['feedback_error'], 'error', 'Save Failed');
header("Location: feedback_master.php");
exit;

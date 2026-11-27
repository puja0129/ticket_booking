<?php
include("connect.php");
include("payment_helpers.php");

$user = require_authenticated_user($cn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: payment.php');
    exit;
}

if (empty($_SESSION['pending_booking']) || (int)($_SESSION['pending_booking']['user_id'] ?? 0) !== (int)$user['user_id']) {
    header('Location: user_home.php');
    exit;
}

$pending = $_SESSION['pending_booking'];

// Prevent duplicate payment submissions once already completed
if (($pending['status'] ?? '') === 'COMPLETED' && !empty($pending['completed_booking_id'])) {
    header('Location: payment_success.php?booking_id=' . (int)$pending['completed_booking_id']);
    exit;
}

$submitted_token = (string)($_POST['checkout_token'] ?? '');
if (empty($pending['checkout_token']) || !hash_equals((string)$pending['checkout_token'], $submitted_token)) {
    $_SESSION['payment_error'] = 'This payment form expired or was already submitted. Please review your summary and submit again.';
    header('Location: payment.php');
    exit;
}

// Re-verify schedule and booking details server-side
$tt_id = (int)$pending['tt_id'];
$adult = (int)$pending['adult'];
$child = (int)$pending['child'];
$single_lady = ($pending['single_lady'] === '1') ? '1' : '0';
$booking_day = (string)$pending['booking_day'];

$schedule = fetch_bus_schedule($cn, $tt_id);
$booking_errors = validate_booking_inputs($adult, $child, $booking_day);
if (!$schedule || !empty($booking_errors)) {
    $_SESSION['booking_error'] = !empty($booking_errors)
        ? implode(' ', $booking_errors)
        : 'Selected bus schedule is no longer available.';
    header('Location: book_now.php?tt_id=' . $tt_id);
    exit;
}

// Server-side authoritative fare recalculation (never trust browser amount)
$fare = calculate_booking_fare((float)$schedule['fair_charge'], $adult, $child);
$amount_numeric = (float)$fare['total_fair'];
$total_fair_str = format_db_fare($amount_numeric);

// Validate and sanitize payment method inputs (never store card number or CVV)
$method = trim((string)($_POST['payment_method'] ?? ''));
$validation = validate_and_sanitize_payment_input($method, $_POST);
if (!empty($validation['errors'])) {
    $_SESSION['payment_error'] = implode(' ', $validation['errors']);
    $_SESSION['payment_old_method'] = $method;
    header('Location: payment.php');
    exit;
}

$sim_outcome = (string)($_POST['sim_outcome'] ?? 'success');
$is_failed = ($sim_outcome === 'fail') || !empty($validation['magic_fail']);

$user_id = (int)$user['user_id'];
$txn_id = generate_transaction_id();
$payment_method = $validation['method'];
$payment_details = $validation['details'];
$booking_date = date('Y-m-d');

mysqli_begin_transaction($cn);

try {
    if ($is_failed) {
        $stmt_fail = mysqli_prepare(
            $cn,
            "INSERT INTO payment_master (booking_id, user_id, transaction_id, payment_method, payment_details, amount, payment_status, payment_date)
             VALUES (NULL, ?, ?, ?, ?, ?, 'FAILED', NOW())"
        );
        if (!$stmt_fail) {
            throw new RuntimeException('Unable to prepare failed payment record.');
        }
        mysqli_stmt_bind_param($stmt_fail, 'isssd', $user_id, $txn_id, $payment_method, $payment_details, $amount_numeric);
        mysqli_stmt_execute($stmt_fail);
        mysqli_stmt_close($stmt_fail);

        mysqli_commit($cn);

        // Rotate token while keeping pending booking intact for retry without duplicate booking
        $_SESSION['pending_booking']['checkout_token'] = bin2hex(random_bytes(16));
        $_SESSION['pending_booking']['status'] = 'PENDING';
        $_SESSION['last_failed_payment'] = [
            'transaction_id' => $txn_id,
            'payment_method' => $payment_method,
            'payment_details' => $payment_details,
            'amount' => $amount_numeric,
            'payment_status' => 'FAILED',
            'payment_date' => date('Y-m-d H:i:s'),
            'route_name' => $schedule['route_from_place'] . ' -> ' . $schedule['route_to_place'],
            'bt_name' => $schedule['bt_name'],
            'booking_day' => $booking_day,
            'failure_reason' => !empty($validation['magic_fail'])
                ? 'Simulated decline triggered by test input (Demo Mode).'
                : 'Simulated bank/UPI transaction failure selected in Demo Mode.',
        ];

        header('Location: payment_failed.php');
        exit;
    }

    // Simulated SUCCESS: atomically create confirmed booking_master and payment_master records
    $tt_id_str = (string)$tt_id;
    $adult_str = (string)$adult;
    $child_str = (string)$child;

    $stmt_book = mysqli_prepare(
        $cn,
        "INSERT INTO booking_master (user_id, tt_id, adult, child, single_lady, booking_day, booking_date, total_fair)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt_book) {
        throw new RuntimeException('Unable to prepare booking insert.');
    }
    mysqli_stmt_bind_param($stmt_book, 'isssssss', $user_id, $tt_id_str, $adult_str, $child_str, $single_lady, $booking_day, $booking_date, $total_fair_str);
    mysqli_stmt_execute($stmt_book);
    $booking_id = (int)mysqli_insert_id($cn);
    mysqli_stmt_close($stmt_book);

    $stmt_pay = mysqli_prepare(
        $cn,
        "INSERT INTO payment_master (booking_id, user_id, transaction_id, payment_method, payment_details, amount, payment_status, payment_date)
         VALUES (?, ?, ?, ?, ?, ?, 'SUCCESS', NOW())"
    );
    if (!$stmt_pay) {
        throw new RuntimeException('Unable to prepare payment insert.');
    }
    mysqli_stmt_bind_param($stmt_pay, 'iisssd', $booking_id, $user_id, $txn_id, $payment_method, $payment_details, $amount_numeric);
    mysqli_stmt_execute($stmt_pay);
    mysqli_stmt_close($stmt_pay);

    mysqli_commit($cn);

    $_SESSION['pending_booking']['status'] = 'COMPLETED';
    $_SESSION['pending_booking']['completed_booking_id'] = $booking_id;
    $_SESSION['pending_booking']['checkout_token'] = bin2hex(random_bytes(16));
    unset($_SESSION['last_failed_payment'], $_SESSION['payment_error'], $_SESSION['payment_old_method']);

    header('Location: payment_success.php?booking_id=' . $booking_id);
    exit;
} catch (Throwable $ex) {
    mysqli_rollback($cn);
    $_SESSION['payment_error'] = 'Could not complete the simulated transaction. Please try again.';
    header('Location: payment.php');
    exit;
}
?>

<?php
include("connect.php");
include("payment_helpers.php");

$user = require_authenticated_user($cn);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: user_home.php');
    exit;
}

$tt_id = (int)($_POST['tt_id'] ?? 0);
$adult = isset($_POST['adult']) ? (int)$_POST['adult'] : 0;
$child = isset($_POST['child']) ? (int)$_POST['child'] : 0;
$single_lady = isset($_POST['single_lady']) ? '1' : '0';
$booking_day = trim((string)($_POST['booking_day'] ?? ''));
$csrf_token = $_POST['csrf_token'] ?? '';

if (!verify_csrf_token('booking_csrf_token', $csrf_token)) {
    $_SESSION['booking_error'] = 'Your session form token expired. Please submit your booking details again.';
    header('Location: book_now.php?tt_id=' . $tt_id);
    exit;
}

$schedule = fetch_bus_schedule($cn, $tt_id);
if (!$schedule) {
    $_SESSION['booking_error'] = 'Selected bus schedule was not found.';
    header('Location: user_home.php');
    exit;
}

$errors = validate_booking_inputs($adult, $child, $booking_day);
if (!empty($errors)) {
    $_SESSION['booking_error'] = implode(' ', $errors);
    $_SESSION['booking_old_input'] = [
        'adult' => $adult,
        'child' => $child,
        'single_lady' => $single_lady === '1',
        'booking_day' => $booking_day,
    ];
    header('Location: book_now.php?tt_id=' . $tt_id);
    exit;
}

// Server-side fare calculation using authoritative timetable fare
$fare = calculate_booking_fare((float)$schedule['fair_charge'], $adult, $child);

$_SESSION['pending_booking'] = [
    'checkout_token' => bin2hex(random_bytes(16)),
    'status' => 'PENDING',
    'completed_booking_id' => null,
    'user_id' => (int)$user['user_id'],
    'tt_id' => (int)$schedule['tt_id'],
    'route_name' => $schedule['route_name'],
    'route_from_place' => $schedule['route_from_place'],
    'route_to_place' => $schedule['route_to_place'],
    'route_description' => $schedule['route_description'],
    'bt_name' => $schedule['bt_name'],
    'arrival_time' => $schedule['arrival_time'],
    'departure_time' => $schedule['departure_time'],
    'total_hours' => $schedule['total_hours'],
    'adult' => $adult,
    'child' => $child,
    'single_lady' => $single_lady,
    'booking_day' => $booking_day,
    'unit_fare' => $fare['unit_fare'],
    'adult_fair' => $fare['adult_fair'],
    'child_fair' => $fare['child_fair'],
    'total_fair' => $fare['total_fair'],
];

unset($_SESSION['booking_error'], $_SESSION['booking_old_input'], $_SESSION['last_failed_payment'], $_SESSION['payment_error']);

header('Location: payment.php');
exit;
?>

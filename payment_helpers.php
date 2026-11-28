<?php
/**
 * Shared helpers for GSRTC Booking & Simulated (Demo) Payment Flow.
 * No real payment processing or storage of sensitive card/CVV credentials.
 */

if (!function_exists('ensure_session_started')) {
    function ensure_session_started(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

function get_authenticated_user(mysqli $cn): ?array
{
    ensure_session_started();
    if (empty($_SESSION['r_username'])) {
        return null;
    }

    $email = (string)$_SESSION['r_username'];
    $stmt = mysqli_prepare(
        $cn,
        'SELECT user_id, user_name, user_email, user_mobile, user_city, user_address FROM user_master WHERE user_email = ? LIMIT 1'
    );
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    return $user ?: null;
}

function require_authenticated_user(mysqli $cn): array
{
    $user = get_authenticated_user($cn);
    if (!$user) {
        require_once __DIR__ . '/auth_helpers.php';
        $role = current_logged_role();
        if ($role !== null && $role !== 'user') {
            render_forbidden_page('Passenger', $role);
        }
        header('Location: login.php');
        exit;
    }
    return $user;
}

if (!function_exists('get_or_create_csrf_token')) {
    function get_or_create_csrf_token(string $key = 'booking_csrf_token'): string
    {
        ensure_session_started();
        if (empty($_SESSION[$key]) || !is_string($_SESSION[$key])) {
            $_SESSION[$key] = bin2hex(random_bytes(16));
        }
        return $_SESSION[$key];
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token($key_or_token, $submitted = null): bool
    {
        ensure_session_started();
        if (func_num_args() >= 2) {
            $key = (string)$key_or_token;
            $token = (string)$submitted;
        } else {
            $key = 'csrf_token';
            $token = (string)$key_or_token;
        }
        if (empty($_SESSION[$key]) || $token === '') {
            return false;
        }
        return hash_equals((string)$_SESSION[$key], $token);
    }
}

function fetch_bus_schedule(mysqli $cn, int $tt_id): ?array
{
    if ($tt_id <= 0) {
        return null;
    }

    $stmt = mysqli_prepare(
        $cn,
        'SELECT
            t.tt_id,
            t.route_id,
            t.bt_id,
            t.dm_id,
            t.arrival_time,
            t.departure_time,
            t.total_hours,
            t.fair_charge,
            r.route_name,
            r.route_from_place,
            r.route_to_place,
            r.route_description,
            b.bt_name,
            b.bt_description,
            d.dm_name,
            d.dm_deponame
        FROM time_table_master t
        INNER JOIN route_master r ON t.route_id = r.route_id
        INNER JOIN bus_type_master b ON t.bt_id = b.bt_id
        LEFT JOIN depo_manager d ON t.dm_id = d.dm_id
        WHERE t.tt_id = ?
        LIMIT 1'
    );
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 'i', $tt_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    return $row ?: null;
}

function calculate_booking_fare(float $unit_fare, int $adult, int $child): array
{
    $unit_fare = max(0.0, round($unit_fare, 2));
    $adult_fair = round($adult * $unit_fare, 2);
    $child_fair = round(($child * $unit_fare) / 2, 2);
    $total_fair = round($adult_fair + $child_fair, 2);

    return [
        'unit_fare' => $unit_fare,
        'adult_fair' => $adult_fair,
        'child_fair' => $child_fair,
        'total_fair' => $total_fair,
    ];
}

function format_db_fare(float $amount): string
{
    $rounded = round($amount, 2);
    if ((float)(int)$rounded === $rounded) {
        return (string)(int)$rounded;
    }
    return number_format($rounded, 2, '.', '');
}

function validate_booking_inputs(int $adult, int $child, string $booking_day): array
{
    $errors = [];

    if ($adult < 0 || $adult > 6) {
        $errors[] = 'Adult passengers must be between 0 and 6.';
    }
    if ($child < 0 || $child > 6) {
        $errors[] = 'Child passengers must be between 0 and 6.';
    }
    if (($adult + $child) < 1) {
        $errors[] = 'Please select at least 1 passenger (Adult or Child).';
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $booking_day)) {
        $errors[] = 'Please choose a valid journey date.';
    } else {
        $dt = DateTimeImmutable::createFromFormat('Y-m-d', $booking_day);
        $today = new DateTimeImmutable('today');
        if (!$dt || $dt->format('Y-m-d') !== $booking_day) {
            $errors[] = 'The selected journey date is invalid.';
        } elseif ($dt < $today) {
            $errors[] = 'Journey date cannot be in the past.';
        }
    }

    return $errors;
}

function get_supported_banks(): array
{
    return [
        'State Bank of India',
        'HDFC Bank',
        'ICICI Bank',
        'Axis Bank',
        'Bank of Baroda',
        'Punjab National Bank',
        'Kotak Mahindra Bank',
    ];
}

function validate_and_sanitize_payment_input(string $method, array $post): array
{
    $errors = [];
    $details = '';
    $magic_fail = false;

    if ($method === 'UPI') {
        $upi_id = trim((string)($post['upi_id'] ?? ''));
        if ($upi_id === '' || !preg_match('/^[a-zA-Z0-9._-]{2,50}@[a-zA-Z]{2,20}$/', $upi_id)) {
            $errors[] = 'Please enter a valid UPI ID (for example: name@okaxis or demo@upi).';
        } else {
            $lower = strtolower($upi_id);
            if (strpos($lower, 'fail@') === 0 || strpos($lower, 'decline@') === 0 || substr($lower, -5) === '@fail') {
                $magic_fail = true;
            }
            $details = 'UPI (' . $upi_id . ')';
        }
    } elseif ($method === 'Card') {
        $card_holder = trim((string)($post['card_holder'] ?? ''));
        $card_digits = preg_replace('/\D+/', '', (string)($post['card_number'] ?? ''));
        $card_expiry = trim((string)($post['card_expiry'] ?? ''));
        $card_cvv = preg_replace('/\D+/', '', (string)($post['card_cvv'] ?? ''));

        if ($card_holder === '' || !preg_match("/^[a-zA-Z .'-]{2,60}$/", $card_holder)) {
            $errors[] = 'Please enter a valid cardholder name.';
        }
        if (strlen($card_digits) !== 16) {
            $errors[] = 'Please enter a valid 16-digit dummy card number.';
        }
        if (!preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $card_expiry, $m)) {
            $errors[] = 'Please enter card expiry in MM/YY format.';
        } else {
            $exp_month = (int)$m[1];
            $exp_year = 2000 + (int)$m[2];
            $cur_year = (int)date('Y');
            $cur_month = (int)date('n');
            if ($exp_year < $cur_year || ($exp_year === $cur_year && $exp_month < $cur_month)) {
                $errors[] = 'Card expiry date cannot be in the past.';
            }
        }
        if (strlen($card_cvv) < 3 || strlen($card_cvv) > 4) {
            $errors[] = 'Please enter a valid 3 or 4 digit dummy CVV.';
        }

        if (empty($errors)) {
            $last4 = substr($card_digits, -4);
            if ($last4 === '0000') {
                $magic_fail = true;
            }
            // Only non-sensitive last 4 digits are kept; full card number & CVV are never stored.
            $details = 'Card (**** ' . $last4 . ')';
        }

        // Explicitly clear sensitive transient inputs.
        $card_digits = '';
        $card_cvv = '';
        $card_expiry = '';
    } elseif ($method === 'Net Banking') {
        $bank_name = trim((string)($post['bank_name'] ?? ''));
        if (!in_array($bank_name, get_supported_banks(), true)) {
            $errors[] = 'Please select a valid bank for Net Banking simulation.';
        } else {
            $details = 'Net Banking (' . $bank_name . ')';
        }
    } else {
        $errors[] = 'Please select a valid payment method (UPI, Debit/Credit Card, or Net Banking).';
    }

    return [
        'errors' => $errors,
        'method' => $method,
        'details' => $details,
        'magic_fail' => $magic_fail,
    ];
}

function generate_transaction_id(): string
{
    return 'GSRTC' . date('YmdHis') . strtoupper(bin2hex(random_bytes(3)));
}

/**
 * Fetch a booking owned by $user_id along with its latest payment record (if any).
 */
function fetch_user_booking_ticket(mysqli $cn, int $booking_id, int $user_id): ?array
{
    if ($booking_id <= 0 || $user_id <= 0) {
        return null;
    }

    $stmt = mysqli_prepare(
        $cn,
        "SELECT
            b.booking_id, b.user_id, b.tt_id, b.adult, b.child, b.single_lady,
            b.booking_day, b.booking_date, b.total_fair,
            p.payment_id, p.transaction_id, p.payment_method, p.payment_details,
            p.amount, p.payment_status, p.payment_date,
            t.arrival_time, t.departure_time, t.total_hours, t.fair_charge,
            r.route_name, r.route_from_place, r.route_to_place, r.route_description,
            bt.bt_name,
            d.dm_deponame,
            u.user_name, u.user_email, u.user_mobile
        FROM booking_master b
        INNER JOIN user_master u ON b.user_id = u.user_id
        LEFT JOIN payment_master p ON p.payment_id = (
            SELECT p2.payment_id
            FROM payment_master p2
            WHERE p2.booking_id = b.booking_id
            ORDER BY (p2.payment_status = 'SUCCESS') DESC, p2.payment_id DESC
            LIMIT 1
        )
        LEFT JOIN time_table_master t ON b.tt_id = t.tt_id
        LEFT JOIN route_master r ON t.route_id = r.route_id
        LEFT JOIN bus_type_master bt ON t.bt_id = bt.bt_id
        LEFT JOIN depo_manager d ON t.dm_id = d.dm_id
        WHERE b.booking_id = ? AND b.user_id = ?
        LIMIT 1"
    );
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 'ii', $booking_id, $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $ticket = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    return $ticket ?: null;
}

/**
 * Strictly fetch a confirmed & successfully paid ticket owned by $user_id for PDF download.
 * Returns null for unpaid bookings, failed payments, or bookings belonging to another user.
 */
function fetch_verified_paid_ticket(mysqli $cn, int $booking_id, int $user_id): ?array
{
    if ($booking_id <= 0 || $user_id <= 0) {
        return null;
    }

    $stmt = mysqli_prepare(
        $cn,
        "SELECT
            b.booking_id, b.user_id, b.tt_id, b.adult, b.child, b.single_lady,
            b.booking_day, b.booking_date, b.total_fair,
            p.payment_id, p.transaction_id, p.payment_method, p.payment_details,
            p.amount, p.payment_status, p.payment_date,
            t.arrival_time, t.departure_time, t.total_hours, t.fair_charge,
            r.route_name, r.route_from_place, r.route_to_place, r.route_description,
            bt.bt_name,
            d.dm_deponame,
            u.user_name, u.user_email, u.user_mobile
        FROM booking_master b
        INNER JOIN user_master u ON b.user_id = u.user_id
        INNER JOIN payment_master p ON p.booking_id = b.booking_id
            AND p.user_id = b.user_id
            AND p.payment_status = 'SUCCESS'
        LEFT JOIN time_table_master t ON b.tt_id = t.tt_id
        LEFT JOIN route_master r ON t.route_id = r.route_id
        LEFT JOIN bus_type_master bt ON t.bt_id = bt.bt_id
        LEFT JOIN depo_manager d ON t.dm_id = d.dm_id
        WHERE b.booking_id = ? AND b.user_id = ?
        ORDER BY p.payment_id DESC
        LIMIT 1"
    );
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 'ii', $booking_id, $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $ticket = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);

    return $ticket ?: null;
}

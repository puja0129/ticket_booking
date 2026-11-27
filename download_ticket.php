<?php
ob_start();

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/payment_helpers.php';

$user = require_authenticated_user($cn);
$user_id = (int)$user['user_id'];
$booking_id = (int)($_GET['booking_id'] ?? 0);

// Strictly verify booking ownership AND confirmed payment_status = 'SUCCESS' in database
$ticket = fetch_verified_paid_ticket($cn, $booking_id, $user_id);

if (!$ticket) {
    if (ob_get_length() > 0) {
        ob_clean();
    }
    http_response_code(403);
    include __DIR__ . '/rheader.php';
    ?>
    <div class="gsrtc-flow">
        <div class="container">
            <div class="gsrtc-card text-center py-5" style="max-width: 680px; margin: 0 auto;">
                <div class="failure-icon-circle"><i class="fa-solid fa-ban"></i></div>
                <h3 class="mb-2">E-Ticket PDF Unavailable</h3>
                <p class="text-muted mb-4">
                    This booking either does not exist under your account or does not have a verified <strong>SUCCESS</strong> payment record.
                    Only confirmed and paid bookings can download an official E-Ticket PDF.
                </p>
                <div class="d-flex justify-content-center flex-wrap" style="gap: 10px;">
                    <a href="my_booking.php" class="gsrtc-btn-primary">Back to My Bookings</a>
                    <a href="user_home.php" class="gsrtc-btn-secondary">Search Buses</a>
                </div>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

$fpdf_path = __DIR__ . '/fpdf/fpdf.php';
if (!is_file($fpdf_path)) {
    if (ob_get_length() > 0) {
        ob_clean();
    }
    http_response_code(500);
    include __DIR__ . '/rheader.php';
    ?>
    <div class="gsrtc-flow">
        <div class="container">
            <div class="gsrtc-card text-center py-5" style="max-width: 680px; margin: 0 auto;">
                <h3 class="mb-2 text-danger">FPDF Library Not Found</h3>
                <p class="text-muted mb-3">
                    FPDF is missing from <code>fpdf/fpdf.php</code>. Please install FPDF and try again.
                </p>
                <a href="payment_success.php?booking_id=<?php echo (int)$ticket['booking_id']; ?>" class="gsrtc-btn-primary">Return to Ticket</a>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

$prev_display_errors = ini_get('display_errors');
ini_set('display_errors', '0');

try {
    require_once __DIR__ . '/ticket_pdf_helper.php';

    $adult_count = (int)$ticket['adult'];
    $child_count = (int)$ticket['child'];
    $unit_fare = (isset($ticket['fair_charge']) && $ticket['fair_charge'] !== '') ? (float)$ticket['fair_charge'] : 0.0;
    $fare_parts = ($unit_fare > 0)
        ? calculate_booking_fare($unit_fare, $adult_count, $child_count)
        : ['unit_fare' => 0.0, 'adult_fair' => (float)$ticket['amount'], 'child_fair' => 0.0, 'total_fair' => (float)$ticket['amount']];

    $pdf_bytes = generate_gsrtc_ticket_pdf_bytes($ticket, $fare_parts);
    if ($pdf_bytes === '' || substr($pdf_bytes, 0, 4) !== '%PDF') {
        throw new RuntimeException('Generated PDF output was invalid.');
    }
} catch (Throwable $ex) {
    ini_set('display_errors', (string)$prev_display_errors);
    if (ob_get_length() > 0) {
        ob_clean();
    }
    http_response_code(500);
    include __DIR__ . '/rheader.php';
    ?>
    <div class="gsrtc-flow">
        <div class="container">
            <div class="gsrtc-card text-center py-5" style="max-width: 680px; margin: 0 auto;">
                <h3 class="mb-2 text-danger">Unable to Generate PDF</h3>
                <p class="text-muted mb-3">An unexpected error occurred while creating your PDF E-Ticket.</p>
                <a href="payment_success.php?booking_id=<?php echo (int)$ticket['booking_id']; ?>" class="gsrtc-btn-primary">Back to Ticket</a>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

ini_set('display_errors', (string)$prev_display_errors);

// Clear any buffered whitespace (e.g. from connect.php) before streaming binary PDF
while (ob_get_level() > 0) {
    ob_end_clean();
}

$filename = 'GSRTC_Ticket_' . (int)$ticket['booking_id'] . '.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($pdf_bytes));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

echo $pdf_bytes;
exit;

<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/payment_helpers.php';
require_once __DIR__ . '/auth_helpers.php';

ensure_session_started();

$booking_id = (int)($_GET['booking_id'] ?? 0);
$txn_id = trim((string)($_GET['txn'] ?? ''));
$checked = ($booking_id > 0 && $txn_id !== '');
$verified_ticket = null;

if ($checked) {
    $stmt = mysqli_prepare(
        $cn,
        "SELECT
            b.booking_id, b.adult, b.child, b.booking_day, b.booking_date,
            p.transaction_id, p.payment_method, p.amount, p.payment_status, p.payment_date,
            t.arrival_time, t.departure_time, t.total_hours,
            r.route_name, r.route_from_place, r.route_to_place,
            bt.bt_name
         FROM booking_master b
         INNER JOIN payment_master p ON p.booking_id = b.booking_id AND p.payment_status = 'SUCCESS'
         LEFT JOIN time_table_master t ON b.tt_id = t.tt_id
         LEFT JOIN route_master r ON t.route_id = r.route_id
         LEFT JOIN bus_type_master bt ON t.bt_id = bt.bt_id
         WHERE b.booking_id = ? AND p.transaction_id = ?
         LIMIT 1"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'is', $booking_id, $txn_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $verified_ticket = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);
    }
}

$loggedRole = current_logged_role();
if ($loggedRole === 'user') {
    include __DIR__ . '/rheader.php';
} elseif ($loggedRole === 'depomanager') {
    include __DIR__ . '/dheader.php';
} else {
    include __DIR__ . '/vheader.php';
}
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-shield-halved mr-2"></i>Verify GSRTC E-Ticket</h1>
        <p>Confirm booking authenticity against live GSRTC booking and confirmed payment records.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card mb-4" style="max-width: 720px; margin: 0 auto;">
            <form action="verify_ticket.php" method="get" class="gsrtc-validate">
                <div class="row">
                    <div class="col-md-5 form-group">
                        <label class="gsrtc-field-label" for="vtBookingId">Booking ID / PNR <span class="text-danger">*</span></label>
                        <input type="number" id="vtBookingId" name="booking_id" min="1" class="gsrtc-control"
                               placeholder="e.g., 15" value="<?php echo $booking_id > 0 ? $booking_id : ''; ?>" required>
                    </div>
                    <div class="col-md-7 form-group">
                        <label class="gsrtc-field-label" for="vtTxnId">Transaction ID <span class="text-danger">*</span></label>
                        <input type="text" id="vtTxnId" name="txn" class="gsrtc-control"
                               placeholder="e.g., GSRTC2026..." value="<?php echo e($txn_id); ?>" required>
                    </div>
                </div>
                <button type="submit" class="gsrtc-btn gsrtc-btn-navy">
                    <i class="fa-solid fa-magnifying-glass"></i> Verify Ticket
                </button>
            </form>
        </div>

        <?php if ($checked): ?>
            <div class="gsrtc-surface-card" style="max-width: 720px; margin: 0 auto;">
                <?php if ($verified_ticket): ?>
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3 pb-3 border-bottom" style="gap: 10px;">
                        <div>
                            <h4 class="mb-1 text-success"><i class="fa-solid fa-circle-check mr-1"></i> Valid Confirmed E-Ticket</h4>
                            <p class="small text-muted mb-0">Matched booking and confirmed payment record in GSRTC database.</p>
                        </div>
                        <span class="status-badge status-success">CONFIRMED</span>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <div class="small text-muted">Booking ID / PNR</div>
                            <strong>#<?php echo (int)$verified_ticket['booking_id']; ?></strong>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="small text-muted">Transaction ID</div>
                            <code><?php echo e($verified_ticket['transaction_id']); ?></code>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="small text-muted">Route</div>
                            <strong><?php echo e(($verified_ticket['route_from_place'] ?? '') . ' -> ' . ($verified_ticket['route_to_place'] ?? '')); ?></strong>
                            <div class="small text-muted"><?php echo e($verified_ticket['bt_name'] ?? 'GSRTC Bus'); ?></div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="small text-muted">Journey Date &amp; Timings</div>
                            <strong><?php echo e($verified_ticket['booking_day']); ?></strong>
                            <div class="small text-muted">
                                <?php echo e(($verified_ticket['arrival_time'] ?? 'N/A') . ' - ' . ($verified_ticket['departure_time'] ?? 'N/A')); ?>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <div class="small text-muted">Passengers</div>
                            <strong><?php echo (int)$verified_ticket['adult']; ?> Adult(s), <?php echo (int)$verified_ticket['child']; ?> Child(ren)</strong>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <div class="small text-muted">Paid Fare &amp; Method</div>
                            <strong>&#8377;<?php echo number_format((float)$verified_ticket['amount'], 2); ?> (<?php echo e($verified_ticket['payment_method']); ?>)</strong>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <div class="failure-icon-circle mb-2"><i class="fa-solid fa-circle-xmark"></i></div>
                        <h4 class="text-danger mb-1">Ticket Could Not Be Verified</h4>
                        <p class="text-muted small mb-0">
                            No confirmed &amp; paid ticket matched Booking ID <strong>#<?php echo $booking_id; ?></strong> and Transaction ID <code><?php echo e($txn_id); ?></code>.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>

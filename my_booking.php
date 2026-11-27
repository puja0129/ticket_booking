<?php
include("rheader.php");
include("payment_helpers.php");

$bookings = [];
$stmt = mysqli_prepare(
    $cn,
    "SELECT
        b.booking_id, b.tt_id, b.adult, b.child, b.single_lady,
        b.booking_day, b.booking_date, b.total_fair,
        p.payment_id, p.transaction_id, p.payment_method, p.payment_details,
        p.amount, p.payment_status, p.payment_date,
        r.route_name, r.route_from_place, r.route_to_place,
        bt.bt_name
     FROM booking_master b
     LEFT JOIN payment_master p ON p.payment_id = (
        SELECT p2.payment_id
        FROM payment_master p2
        WHERE p2.booking_id = b.booking_id AND p2.user_id = b.user_id
        ORDER BY (p2.payment_status = 'SUCCESS') DESC, p2.payment_id DESC
        LIMIT 1
     )
     LEFT JOIN time_table_master t ON b.tt_id = t.tt_id
     LEFT JOIN route_master r ON t.route_id = r.route_id
     LEFT JOIN bus_type_master bt ON t.bt_id = bt.bt_id
     WHERE b.user_id = ?
     ORDER BY b.booking_id DESC"
);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $bookings[] = $row;
    }
    mysqli_stmt_close($stmt);
}

$failed_attempts = [];
$stmt_fail = mysqli_prepare(
    $cn,
    "SELECT payment_id, transaction_id, payment_method, payment_details, amount, payment_status, payment_date
     FROM payment_master
     WHERE user_id = ? AND payment_status = 'FAILED'
     ORDER BY payment_id DESC
     LIMIT 10"
);
if ($stmt_fail) {
    mysqli_stmt_bind_param($stmt_fail, 'i', $user_id);
    mysqli_stmt_execute($stmt_fail);
    $res_fail = mysqli_stmt_get_result($stmt_fail);
    while ($row_fail = mysqli_fetch_assoc($res_fail)) {
        $failed_attempts[] = $row_fail;
    }
    mysqli_stmt_close($stmt_fail);
}
?>

<div class="gsrtc-flow">
    <div class="container">
        <div class="gsrtc-hero-bar d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h2><i class="fa-solid fa-clock-rotate-left mr-2"></i>My Booking History</h2>
                <p>View your GSRTC bus bookings, verify payment statuses, and download official PDF E-Tickets.</p>
            </div>
            <a href="user_home.php" class="gsrtc-btn-secondary mt-2 mt-md-0">
                <i class="fa-solid fa-plus"></i> Book New Ticket
            </a>
        </div>

        <div class="gsrtc-card">
            <div class="gsrtc-card-title">
                <span>Your Bookings</span>
                <span class="small text-muted"><?php echo count($bookings); ?> record(s)</span>
            </div>

            <?php if (empty($bookings)): ?>
                <div class="text-center py-4">
                    <p class="text-muted mb-3">You have not booked any bus tickets yet.</p>
                    <a href="user_home.php" class="gsrtc-btn-primary">Search Buses</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table gsrtc-table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Route &amp; Bus</th>
                                <th>Journey Date</th>
                                <th>Passengers</th>
                                <th>Total Fare</th>
                                <th>Payment Method</th>
                                <th>Transaction ID</th>
                                <th>Payment Status</th>
                                <th>E-Ticket</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $row):
                                $has_payment = !empty($row['payment_id']);
                                $status = $has_payment ? $row['payment_status'] : 'UNPAID';
                                $is_paid_success = ($has_payment && $status === 'SUCCESS');
                                $fare_val = $has_payment ? (float)$row['amount'] : (float)$row['total_fair'];
                            ?>
                                <tr>
                                    <td><strong>#<?php echo (int)$row['booking_id']; ?></strong></td>
                                    <td>
                                        <?php if (!empty($row['route_name'])): ?>
                                            <strong><?php echo e($row['route_name']); ?></strong>
                                            <div class="small text-muted"><?php echo e($row['bt_name']); ?></div>
                                        <?php else: ?>
                                            <span>Schedule #<?php echo e($row['tt_id']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div><?php echo e($row['booking_day']); ?></div>
                                        <small class="text-muted">Booked: <?php echo e($row['booking_date']); ?></small>
                                    </td>
                                    <td>
                                        <?php echo (int)$row['adult']; ?> Adult, <?php echo (int)$row['child']; ?> Child
                                        <?php if ($row['single_lady'] === '1'): ?>
                                            <div class="small text-info font-weight-bold">Single Lady</div>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong>&#8377;<?php echo number_format($fare_val, 2); ?></strong></td>
                                    <td>
                                        <?php if ($has_payment): ?>
                                            <div><?php echo e($row['payment_method']); ?></div>
                                            <?php if (!empty($row['payment_details'])): ?>
                                                <small class="text-muted"><?php echo e($row['payment_details']); ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">No Payment Record</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($has_payment): ?>
                                            <code><?php echo e($row['transaction_id']); ?></code>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($is_paid_success): ?>
                                            <span class="status-badge status-success">SUCCESS</span>
                                        <?php elseif ($status === 'FAILED'): ?>
                                            <span class="status-badge status-failed">FAILED</span>
                                        <?php else: ?>
                                            <span class="status-badge status-legacy">UNPAID</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($is_paid_success): ?>
                                            <div class="d-flex flex-wrap" style="gap: 6px;">
                                                <a href="download_ticket.php?booking_id=<?php echo (int)$row['booking_id']; ?>"
                                                   class="btn btn-sm text-white"
                                                   style="background-color: #002f6c; border-bottom: 2px solid #32caeb; font-weight: 600;">
                                                    <i class="fa-solid fa-file-arrow-down mr-1"></i> Download E-Ticket
                                                </a>
                                                <a href="payment_success.php?booking_id=<?php echo (int)$row['booking_id']; ?>"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fa-solid fa-eye"></i> View
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="small text-muted"><i class="fa-solid fa-lock mr-1"></i>Payment Required</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($failed_attempts)): ?>
            <div class="gsrtc-card">
                <div class="gsrtc-card-title">
                    <span>Recent Simulated Failed Payment Attempts</span>
                    <span class="demo-badge">DEMO LOG</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm gsrtc-table mb-0">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Payment Method</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Attempted Date</th>
                                <th>Ticket</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($failed_attempts as $f): ?>
                                <tr>
                                    <td><code><?php echo e($f['transaction_id']); ?></code></td>
                                    <td>
                                        <?php echo e($f['payment_method']); ?>
                                        <?php if (!empty($f['payment_details'])): ?>
                                            <small class="text-muted">(<?php echo e($f['payment_details']); ?>)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>&#8377;<?php echo number_format((float)$f['amount'], 2); ?></td>
                                    <td><span class="status-badge status-failed"><?php echo e($f['payment_status']); ?></span></td>
                                    <td><?php echo e($f['payment_date']); ?></td>
                                    <td><span class="small text-muted">Not Issued</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include("footer.php");
?>

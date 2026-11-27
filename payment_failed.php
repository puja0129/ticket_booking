<?php
include("connect.php");
include("payment_helpers.php");

$user = require_authenticated_user($cn);
$user_id = (int)$user['user_id'];

$failed = $_SESSION['last_failed_payment'] ?? null;

if (!$failed) {
    $stmt = mysqli_prepare(
        $cn,
        "SELECT transaction_id, payment_method, payment_details, amount, payment_status, payment_date
         FROM payment_master
         WHERE user_id = ? AND payment_status = 'FAILED'
         ORDER BY payment_id DESC
         LIMIT 1"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $user_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            $failed = [
                'transaction_id' => $row['transaction_id'],
                'payment_method' => $row['payment_method'],
                'payment_details' => $row['payment_details'],
                'amount' => (float)$row['amount'],
                'payment_status' => $row['payment_status'],
                'payment_date' => $row['payment_date'],
                'route_name' => 'Selected GSRTC Route',
                'bt_name' => '',
                'booking_day' => '',
                'failure_reason' => 'The simulated payment transaction could not be authorized.',
            ];
        }
        mysqli_stmt_close($stmt);
    }
}

$can_retry = !empty($_SESSION['pending_booking'])
    && (int)($_SESSION['pending_booking']['user_id'] ?? 0) === $user_id
    && (($_SESSION['pending_booking']['status'] ?? '') === 'PENDING');

include("rheader.php");
?>

<div class="gsrtc-flow">
    <div class="container">
        <div class="demo-payment-banner">
            <div>
                <span class="demo-badge mr-2">DEMO PAYMENT SYSTEM</span>
                <span class="demo-note">Simulated failure screen for demonstration. No money was deducted and no booking was confirmed.</span>
            </div>
        </div>

        <div class="gsrtc-card text-center py-4 px-4" style="max-width: 720px; margin: 0 auto;">
            <div class="failure-icon-circle"><i class="fa fa-times"></i></div>
            <div class="mb-2">
                <span class="status-badge status-failed" style="font-size: 13px; padding: 6px 14px;">PAYMENT STATUS: FAILED</span>
            </div>
            <h2 class="mb-2 text-danger">Simulated Payment Failed</h2>
            <p class="text-muted mb-4">
                <?php echo e($failed['failure_reason'] ?? 'Your simulated transaction was declined. You can retry payment or pick another payment method.'); ?>
            </p>

            <?php if ($failed): ?>
                <div class="text-left p-3 rounded mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="summary-row">
                        <span class="text-muted">Reference Transaction ID</span>
                        <strong><?php echo e($failed['transaction_id']); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Payment Method</span>
                        <strong><?php echo e($failed['payment_method']); ?> <?php echo !empty($failed['payment_details']) ? '(' . e($failed['payment_details']) . ')' : ''; ?></strong>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Attempted Amount</span>
                        <strong>&#8377;<?php echo number_format((float)$failed['amount'], 2); ?></strong>
                    </div>
                    <?php if (!empty($failed['route_name'])): ?>
                        <div class="summary-row">
                            <span class="text-muted">Route</span>
                            <strong><?php echo e($failed['route_name']); ?></strong>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($failed['booking_day'])): ?>
                        <div class="summary-row">
                            <span class="text-muted">Journey Date</span>
                            <strong><?php echo e($failed['booking_day']); ?></strong>
                        </div>
                    <?php endif; ?>
                    <div class="summary-row">
                        <span class="text-muted">Attempted At</span>
                        <strong><?php echo e($failed['payment_date']); ?></strong>
                    </div>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-center flex-wrap" style="gap: 12px;">
                <?php if ($can_retry): ?>
                    <a href="payment.php" class="gsrtc-btn-primary">
                        <i class="fa fa-refresh"></i> Retry Payment
                    </a>
                    <a href="book_now.php?tt_id=<?php echo (int)$_SESSION['pending_booking']['tt_id']; ?>" class="gsrtc-btn-secondary">
                        <i class="fa fa-pencil"></i> Edit Booking Details
                    </a>
                <?php endif; ?>
                <a href="user_home.php" class="gsrtc-btn-secondary">
                    <i class="fa fa-home"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</div>

<?php
include("footer.php");
?>

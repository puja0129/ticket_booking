<?php
include("dheader.php");
include("connect.php");

$q = "SELECT b.*, u.user_name, r.route_name, p.transaction_id, p.payment_method, p.payment_status
      FROM booking_master b
      LEFT JOIN user_master u ON b.user_id = u.user_id
      LEFT JOIN time_table_master t ON b.tt_id = t.tt_id
      LEFT JOIN route_master r ON t.route_id = r.route_id
      LEFT JOIN payment_master p ON p.payment_id = (
          SELECT p2.payment_id FROM payment_master p2
          WHERE p2.booking_id = b.booking_id
          ORDER BY (p2.payment_status = 'SUCCESS') DESC, p2.payment_id DESC
          LIMIT 1
      )
      ORDER BY b.booking_id DESC";
$res = mysqli_query($cn, $q);
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-ticket mr-2"></i>Booking Details</h1>
        <p>Review passenger bookings and payment transaction status across schedules.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card">
            <div class="row align-items-center mb-3">
                <div class="col-md-6 mb-2 mb-md-0">
                    <h4 class="mb-0" style="color: var(--gsrtc-navy);">Booking Ledger</h4>
                </div>
                <div class="col-md-6">
                    <div class="gsrtc-input-wrap">
                        <i class="fa-solid fa-magnifying-glass gsrtc-input-icon"></i>
                        <input type="text" id="dBookingFilter" class="gsrtc-control gsrtc-control-icon" placeholder="Filter by booking, passenger, route, or status...">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table gsrtc-table table-hover" id="dBookingTable">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Schedule / Route</th>
                            <th>Passenger</th>
                            <th>Passengers (A / C / SL)</th>
                            <th>Booked / Journey Date</th>
                            <th>Booked On</th>
                            <th>Total Fare</th>
                            <th>Transaction ID</th>
                            <th>Payment Method</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($res && ($row = mysqli_fetch_assoc($res))): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$row['booking_id']; ?></strong></td>
                                <td>
                                    <strong>#<?php echo (int)$row['tt_id']; ?></strong>
                                    <?php if (!empty($row['route_name'])): ?>
                                        <div class="small text-muted"><?php echo htmlspecialchars((string)$row['route_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong>#<?php echo (int)$row['user_id']; ?></strong>
                                    <?php if (!empty($row['user_name'])): ?>
                                        <div class="small text-muted"><?php echo htmlspecialchars((string)$row['user_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo (int)$row['adult']; ?> Adult /
                                    <?php echo (int)$row['child']; ?> Child /
                                    SL: <?php echo $row['single_lady'] === '1' ? 'Yes' : 'No'; ?>
                                </td>
                                <td><?php echo htmlspecialchars((string)$row['booking_day'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$row['booking_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><strong>&#8377;<?php echo htmlspecialchars((string)$row['total_fair'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?php echo !empty($row['transaction_id']) ? '<code>' . htmlspecialchars((string)$row['transaction_id'], ENT_QUOTES, 'UTF-8') . '</code>' : '-'; ?></td>
                                <td><?php echo !empty($row['payment_method']) ? htmlspecialchars((string)$row['payment_method'], ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                                <td>
                                    <?php $st = !empty($row['payment_status']) ? $row['payment_status'] : 'LEGACY'; ?>
                                    <span class="status-badge <?php echo $st === 'SUCCESS' ? 'status-success' : ($st === 'FAILED' ? 'status-failed' : 'status-legacy'); ?>">
                                        <?php echo htmlspecialchars($st, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('dBookingFilter');
    var tbl = document.getElementById('dBookingTable');
    if (inp && tbl) {
        inp.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            tbl.querySelectorAll('tbody tr').forEach(function (tr) {
                tr.style.display = tr.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
            });
        });
    }
});
</script>

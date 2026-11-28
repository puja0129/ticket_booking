<?php
$admin_page_title = "Bookings & Payments";
$admin_active = "bookings";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Bookings & Payments', 'url' => '']
];
include("admin_header.php");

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

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">All Bookings &amp; Payments</h1>
        <p class="admin-page-subtitle">Inspect passenger ticket bookings, fares, and simulated payment transaction statuses.</p>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-ticket mr-2"></i>Booking Ledger</h2>
        <input type="text" id="bookingFilterInput" class="admin-control" style="max-width: 300px; padding: 7px 12px;" placeholder="Filter by booking, passenger, route, or status...">
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table" id="bookingTable">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Schedule / Route</th>
                    <th>Passenger</th>
                    <th>Passengers (A / C / SL)</th>
                    <th>Journey Date / Day</th>
                    <th>Booking Date</th>
                    <th>Total Fare</th>
                    <th>Transaction ID</th>
                    <th>Method</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($res)):
                        $st = !empty($row['payment_status']) ? $row['payment_status'] : 'LEGACY';
                        $pillClass = $st === 'SUCCESS' ? 'adm-pill-green' : ($st === 'FAILED' ? 'adm-pill-red' : 'adm-pill-amber');
                    ?>
                        <tr>
                            <td><strong>#<?php echo (int)$row['booking_id']; ?></strong></td>
                            <td>
                                <strong>#<?php echo (int)$row['tt_id']; ?></strong>
                                <?php if (!empty($row['route_name'])): ?>
                                    <div class="small text-muted"><?php echo e($row['route_name']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong>#<?php echo (int)$row['user_id']; ?></strong>
                                <?php if (!empty($row['user_name'])): ?>
                                    <div class="small text-muted"><?php echo e($row['user_name']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo (int)$row['adult']; ?> Adult /
                                <?php echo (int)$row['child']; ?> Child /
                                SL: <?php echo ($row['single_lady'] === '1') ? 'Yes' : 'No'; ?>
                            </td>
                            <td><?php echo e($row['booking_day']); ?></td>
                            <td><?php echo e($row['booking_date']); ?></td>
                            <td><strong>&#8377;<?php echo e($row['total_fair']); ?></strong></td>
                            <td><?php echo !empty($row['transaction_id']) ? '<code>' . e($row['transaction_id']) . '</code>' : '-'; ?></td>
                            <td><?php echo !empty($row['payment_method']) ? e($row['payment_method']) : '-'; ?></td>
                            <td><span class="adm-pill <?php echo $pillClass; ?>"><?php echo e($st); ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">No bookings found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('bookingFilterInput');
    var tbl = document.getElementById('bookingTable');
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

<?php include("admin_footer.php"); ?>

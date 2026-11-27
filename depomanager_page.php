<?php
include("dheader.php");
include("connect.php");

function dm_count(mysqli $cn, string $table): int
{
    $res = mysqli_query($cn, "SELECT COUNT(*) FROM `$table`");
    if ($res && ($row = mysqli_fetch_row($res))) {
        return (int)$row[0];
    }
    return 0;
}

$stats = [
    ['title' => 'Routes', 'count' => dm_count($cn, 'route_master'), 'link' => 'd_view_route_deatil.php', 'icon' => 'fa-route', 'cta' => 'Manage Routes'],
    ['title' => 'Time-Table', 'count' => dm_count($cn, 'time_table_master'), 'link' => 'd_view_dm_detail.php', 'icon' => 'fa-clock', 'cta' => 'Manage Schedules'],
    ['title' => 'Bookings', 'count' => dm_count($cn, 'booking_master'), 'link' => 'd_view_booking_detail.php', 'icon' => 'fa-ticket', 'cta' => 'View Bookings'],
    ['title' => 'Users', 'count' => dm_count($cn, 'user_master'), 'link' => 'd_view_user_detail.php', 'icon' => 'fa-users', 'cta' => 'View Users'],
    ['title' => 'Feedback', 'count' => dm_count($cn, 'feedback_master'), 'link' => 'd_view_feedback_detail.php', 'icon' => 'fa-comments', 'cta' => 'View Feedback'],
    ['title' => 'Bus Types', 'count' => dm_count($cn, 'bus_type_master'), 'link' => 'd_time_table_master.php', 'icon' => 'fa-bus', 'cta' => 'Assign in Schedule'],
];

$recent_bookings = [];
$q_recent = "SELECT b.booking_id, b.booking_day, b.total_fair, u.user_name, r.route_name, p.payment_method, p.payment_status
             FROM booking_master b
             LEFT JOIN user_master u ON b.user_id = u.user_id
             LEFT JOIN time_table_master t ON b.tt_id = t.tt_id
             LEFT JOIN route_master r ON t.route_id = r.route_id
             LEFT JOIN payment_master p ON p.payment_id = (
                 SELECT p2.payment_id FROM payment_master p2 WHERE p2.booking_id = b.booking_id
                 ORDER BY (p2.payment_status = 'SUCCESS') DESC, p2.payment_id DESC LIMIT 1
             )
             ORDER BY b.booking_id DESC
             LIMIT 5";
$res_recent = mysqli_query($cn, $q_recent);
if ($res_recent) {
    while ($r = mysqli_fetch_assoc($res_recent)) {
        $recent_bookings[] = $r;
    }
}
?>

<section class="gsrtc-page-banner">
    <div class="container d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
        <div>
            <h1><i class="fa-solid fa-user-tie mr-2"></i>Depo Manager Dashboard</h1>
            <p>Welcome, <strong><?php echo htmlspecialchars($logged_dm_name, ENT_QUOTES, 'UTF-8'); ?></strong>. Manage routes, bus schedules, and review passenger bookings.</p>
        </div>
        <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="d_route_master.php" class="gsrtc-btn gsrtc-btn-cyan"><i class="fa-solid fa-plus"></i> Add Route</a>
            <a href="d_time_table_master.php" class="gsrtc-btn gsrtc-btn-light"><i class="fa-solid fa-plus"></i> Add Time-Table</a>
        </div>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="row mb-3">
            <?php foreach ($stats as $item): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="<?php echo htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8'); ?>" class="kpi-card">
                        <div>
                            <div class="kpi-label"><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="kpi-value"><?php echo (int)$item['count']; ?></div>
                            <span class="kpi-link-hint"><?php echo htmlspecialchars($item['cta'], ENT_QUOTES, 'UTF-8'); ?> &rarr;</span>
                        </div>
                        <div class="kpi-icon">
                            <i class="fa-solid <?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="gsrtc-surface-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 10px;">
                <div>
                    <h4 class="mb-0" style="color: var(--gsrtc-navy);">Recent Bookings</h4>
                    <small class="text-muted">Latest 5 bookings across GSRTC routes</small>
                </div>
                <a href="d_view_booking_detail.php" class="gsrtc-btn gsrtc-btn-navy py-2 px-3" style="font-size: 13px;">
                    View All Bookings
                </a>
            </div>

            <div class="table-responsive">
                <table class="table gsrtc-table table-hover">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Passenger</th>
                            <th>Route</th>
                            <th>Journey Date</th>
                            <th>Fare</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_bookings)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">No bookings found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recent_bookings as $b): ?>
                                <tr>
                                    <td><strong>#<?php echo (int)$b['booking_id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars((string)($b['user_name'] ?? 'User'), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars((string)($b['route_name'] ?? 'Scheduled Trip'), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars((string)$b['booking_day'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><strong>&#8377;<?php echo htmlspecialchars((string)$b['total_fair'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                    <td>
                                        <?php if (!empty($b['payment_status'])): ?>
                                            <span class="status-badge <?php echo $b['payment_status'] === 'SUCCESS' ? 'status-success' : 'status-failed'; ?>">
                                                <?php echo htmlspecialchars($b['payment_status'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                            <small class="text-muted ml-1"><?php echo htmlspecialchars((string)$b['payment_method'], ENT_QUOTES, 'UTF-8'); ?></small>
                                        <?php else: ?>
                                            <span class="status-badge status-legacy">LEGACY</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

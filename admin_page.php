<?php
$admin_page_title = "Dashboard";
$admin_active = "dashboard";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php']
];
include("admin_header.php");
ensure_depo_approval_column($cn);

$count_of = function ($table) use ($cn) {
    $res = mysqli_query($cn, "SELECT COUNT(*) AS c FROM " . $table);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    return (int)($row['c'] ?? 0);
};

$cnt_bus      = $count_of('bus_type_master');
$cnt_route    = $count_of('route_master');
$cnt_tt       = $count_of('time_table_master');
$cnt_dm       = $count_of('depo_manager');
$cnt_user     = $count_of('user_master');
$cnt_booking  = $count_of('booking_master');
$cnt_feedback = $count_of('feedback_master');

$pendRes = mysqli_query($cn, "SELECT COUNT(*) AS c FROM depo_manager WHERE dm_status = 'PENDING'");
$pendRow = $pendRes ? mysqli_fetch_assoc($pendRes) : null;
$pending_dm = (int)($pendRow['c'] ?? 0);

// Real confirmed revenue only from successful payment_master transactions
$confirmed_revenue = 0.0;
$confirmed_payments = 0;
$revRes = mysqli_query($cn, "SELECT COUNT(*) AS paid_cnt, COALESCE(SUM(amount), 0) AS total_rev FROM payment_master WHERE payment_status = 'SUCCESS'");
if ($revRes && ($revRow = mysqli_fetch_assoc($revRes))) {
    $confirmed_payments = (int)$revRow['paid_cnt'];
    $confirmed_revenue  = (float)$revRow['total_rev'];
}

$recent_bookings = mysqli_query(
    $cn,
    "SELECT b.booking_id, b.booking_date, b.total_fair, u.user_name, r.route_name,
            p.payment_status, p.payment_method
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
     ORDER BY b.booking_id DESC
     LIMIT 6"
);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Admin Dashboard</h1>
        <p class="admin-page-subtitle">Welcome back, <strong><?php echo e($logged_admin_name); ?></strong>. Overview of GSRTC fleet, routes, bookings, and passenger activity.</p>
    </div>
    <div class="d-flex flex-wrap" style="gap: 8px;">
        <a href="route_master.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-plus"></i> New Route</a>
        <a href="time_table_master.php" class="adm-btn adm-btn-navy"><i class="fa-solid fa-clock"></i> New Time-Table</a>
    </div>
</div>

<?php if ($pending_dm > 0): ?>
    <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap mb-4" style="border-radius: 12px; gap: 10px;" role="alert">
        <div>
            <i class="fa-solid fa-user-clock mr-2"></i>
            <strong><?php echo $pending_dm; ?> Depo Manager registration request(s)</strong> pending Admin approval.
        </div>
        <a href="view_dm_detail.php" class="adm-btn adm-btn-navy" style="padding: 6px 14px; font-size: 0.8rem;">Review Requests</a>
    </div>
<?php endif; ?>

<div class="admin-kpi-grid">
    <a href="view_booking_detail.php" class="admin-kpi-card">
        <div>
            <div class="admin-kpi-label">Total Bookings</div>
            <div class="admin-kpi-val"><?php echo $cnt_booking; ?></div>
            <div class="admin-kpi-meta"><?php echo $confirmed_payments; ?> online paid</div>
        </div>
        <div class="admin-kpi-icon kpi-navy"><i class="fa-solid fa-ticket"></i></div>
    </a>

    <a href="view_booking_detail.php" class="admin-kpi-card">
        <div>
            <div class="admin-kpi-label">Confirmed Revenue</div>
            <div class="admin-kpi-val">&#8377;<?php echo number_format($confirmed_revenue, 2); ?></div>
            <div class="admin-kpi-meta">From successful payments</div>
        </div>
        <div class="admin-kpi-icon kpi-green"><i class="fa-solid fa-indian-rupee-sign"></i></div>
    </a>

    <a href="view_route_detail.php" class="admin-kpi-card">
        <div>
            <div class="admin-kpi-label">Active Routes</div>
            <div class="admin-kpi-val"><?php echo $cnt_route; ?></div>
            <div class="admin-kpi-meta"><?php echo $cnt_tt; ?> scheduled trips</div>
        </div>
        <div class="admin-kpi-icon kpi-cyan"><i class="fa-solid fa-route"></i></div>
    </a>

    <a href="view_bus_type_detail.php" class="admin-kpi-card">
        <div>
            <div class="admin-kpi-label">Bus Categories</div>
            <div class="admin-kpi-val"><?php echo $cnt_bus; ?></div>
            <div class="admin-kpi-meta">Fleet classifications</div>
        </div>
        <div class="admin-kpi-icon kpi-indigo"><i class="fa-solid fa-bus"></i></div>
    </a>

    <a href="view_dm_detail.php" class="admin-kpi-card">
        <div>
            <div class="admin-kpi-label">Depo Managers</div>
            <div class="admin-kpi-val"><?php echo $cnt_dm; ?></div>
            <div class="admin-kpi-meta"><?php echo $pending_dm > 0 ? ($pending_dm . ' pending approval') : 'Depot supervisors'; ?></div>
        </div>
        <div class="admin-kpi-icon kpi-amber"><i class="fa-solid fa-user-tie"></i></div>
    </a>

    <a href="view_user_detail.php" class="admin-kpi-card">
        <div>
            <div class="admin-kpi-label">Passengers</div>
            <div class="admin-kpi-val"><?php echo $cnt_user; ?></div>
            <div class="admin-kpi-meta"><?php echo $cnt_feedback; ?> feedback entries</div>
        </div>
        <div class="admin-kpi-icon kpi-cyan"><i class="fa-solid fa-users"></i></div>
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="admin-card h-100 mb-0">
            <div class="admin-card-header">
                <h2 class="admin-card-title"><i class="fa-solid fa-clock-rotate-left mr-2"></i>Recent Bookings</h2>
                <a href="view_booking_detail.php" class="adm-btn adm-btn-light" style="padding: 6px 12px; font-size: 0.78rem;">View All</a>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Booking</th>
                            <th>Passenger</th>
                            <th>Route</th>
                            <th>Booking Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recent_bookings && mysqli_num_rows($recent_bookings) > 0): ?>
                            <?php while ($rb = mysqli_fetch_assoc($recent_bookings)):
                                $st = !empty($rb['payment_status']) ? $rb['payment_status'] : 'LEGACY';
                                $pillClass = $st === 'SUCCESS' ? 'adm-pill-green' : ($st === 'FAILED' ? 'adm-pill-red' : 'adm-pill-amber');
                            ?>
                                <tr>
                                    <td><strong>#<?php echo (int)$rb['booking_id']; ?></strong></td>
                                    <td><?php echo e($rb['user_name'] ?? 'Guest'); ?></td>
                                    <td><?php echo e($rb['route_name'] ?? '-'); ?></td>
                                    <td><?php echo e($rb['booking_date']); ?></td>
                                    <td><strong>&#8377;<?php echo e($rb['total_fair']); ?></strong></td>
                                    <td><span class="adm-pill <?php echo $pillClass; ?>"><?php echo e($st); ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No booking records found yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="admin-card h-100 mb-0">
            <div class="admin-card-header">
                <h2 class="admin-card-title"><i class="fa-solid fa-bolt mr-2"></i>Quick Actions</h2>
            </div>
            <div class="admin-card-body d-flex flex-column" style="gap: 10px;">
                <a href="bus_type_master.php" class="adm-btn adm-btn-light justify-content-between">
                    <span><i class="fa-solid fa-bus mr-2 text-primary"></i>Add Bus Type</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a href="route_master.php" class="adm-btn adm-btn-light justify-content-between">
                    <span><i class="fa-solid fa-route mr-2 text-primary"></i>Add Route</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a href="time_table_master.php" class="adm-btn adm-btn-light justify-content-between">
                    <span><i class="fa-solid fa-clock mr-2 text-primary"></i>Add Time-Table</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a href="view_dm_detail.php" class="adm-btn adm-btn-light justify-content-between">
                    <span><i class="fa-solid fa-user-tie mr-2 text-primary"></i>Manage Depo Managers<?php echo $pending_dm > 0 ? ' (' . $pending_dm . ' pending)' : ''; ?></span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
                <a href="view_feedback_detail.php" class="adm-btn adm-btn-light justify-content-between">
                    <span><i class="fa-solid fa-comments mr-2 text-info"></i>Review Feedback (<?php echo $cnt_feedback; ?>)</span>
                    <i class="fa-solid fa-chevron-right small text-muted"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include("admin_footer.php"); ?>

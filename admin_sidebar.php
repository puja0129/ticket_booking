<?php
$active = $admin_active ?? '';
?>
<aside class="admin-sidebar" id="adminSidebar" aria-label="Admin Navigation">
    <a href="admin_page.php" class="admin-sidebar-brand">
        <span class="admin-brand-mark">
            <img src="images/logo3.jpg" alt="GSRTC Logo">
        </span>
        <span class="admin-brand-text">
            <span class="admin-brand-title">GSRTC Admin</span>
            <span class="admin-brand-sub">Control Panel</span>
        </span>
    </a>

    <div class="admin-sidebar-scroll">
        <div class="admin-nav-heading">Overview</div>
        <a href="admin_page.php" class="admin-nav-link <?php echo $active === 'dashboard' ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-gauge-high"></i>
            <span class="admin-nav-label">Dashboard</span>
        </a>

        <div class="admin-nav-heading">Fleet &amp; Routes</div>
        <a href="view_bus_type_detail.php" class="admin-nav-link <?php echo ($active === 'bus_types' || $active === 'add_bus_type') ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-bus"></i>
            <span class="admin-nav-label">Bus Types</span>
        </a>
        <a href="bus_type_master.php" class="admin-nav-link <?php echo $active === 'add_bus_type' ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-circle-plus"></i>
            <span class="admin-nav-label">Add Bus Type</span>
        </a>

        <a href="view_route_detail.php" class="admin-nav-link <?php echo ($active === 'routes' || $active === 'add_route') ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-route"></i>
            <span class="admin-nav-label">Routes</span>
        </a>
        <a href="route_master.php" class="admin-nav-link <?php echo $active === 'add_route' ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-map-pin"></i>
            <span class="admin-nav-label">Add Route</span>
        </a>

        <a href="view_time_table_detail.php" class="admin-nav-link <?php echo ($active === 'timetable' || $active === 'add_timetable') ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-clock"></i>
            <span class="admin-nav-label">Time-Table Schedules</span>
        </a>
        <a href="time_table_master.php" class="admin-nav-link <?php echo $active === 'add_timetable' ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-calendar-plus"></i>
            <span class="admin-nav-label">Add Time-Table</span>
        </a>

        <div class="admin-nav-heading">Users &amp; Operations</div>
        <a href="view_dm_detail.php" class="admin-nav-link <?php echo ($active === 'depo_managers' || $active === 'add_depo') ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-user-tie"></i>
            <span class="admin-nav-label">Depo Managers</span>
        </a>
        <a href="depo_manager.php" class="admin-nav-link <?php echo $active === 'add_depo' ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-user-plus"></i>
            <span class="admin-nav-label">Add Depo Manager</span>
        </a>
        <a href="view_user_detail.php" class="admin-nav-link <?php echo $active === 'passengers' ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-users"></i>
            <span class="admin-nav-label">Passengers</span>
        </a>
        <a href="view_booking_detail.php" class="admin-nav-link <?php echo $active === 'bookings' ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-ticket"></i>
            <span class="admin-nav-label">Bookings &amp; Payments</span>
        </a>
        <a href="view_feedback_detail.php" class="admin-nav-link <?php echo $active === 'feedback' ? 'is-active' : ''; ?>">
            <i class="fa-solid fa-comments"></i>
            <span class="admin-nav-label">Passenger Feedback</span>
        </a>
    </div>

    <div class="admin-sidebar-foot">
        <a href="logout.php" class="admin-logout-link">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span class="admin-sidebar-foot-text">Logout</span>
        </a>
    </div>
</aside>

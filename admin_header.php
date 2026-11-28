<?php
require_once(__DIR__ . '/connect.php');
require_once(__DIR__ . '/auth_helpers.php');

$admin_account = require_admin_auth($cn, false);
$admin_id = (int)$admin_account['admin_id'];
$logged_admin_name = (string)$admin_account['admin_name'];
$logged_admin_email = (string)$admin_account['admin_email'];

$pageTitle = $admin_page_title ?? 'Admin Dashboard';
$breadcrumbs = $admin_breadcrumb ?? [
    ['label' => 'Dashboard', 'url' => 'admin_page.php']
];

$initials = 'AD';
$parts = preg_split('/\s+/', trim($logged_admin_name));
if (!empty($parts[0])) {
    $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?> | GSRTC Admin Panel</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/fontawesome-free-6.6.0-web/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css?v=<?php echo (int)@filemtime(__DIR__ . '/css/admin.css'); ?>">
</head>
<body class="admin-body">
<div class="admin-shell" id="adminShell">
    <div class="admin-backdrop" id="adminBackdrop"></div>

    <?php include(__DIR__ . '/admin_sidebar.php'); ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button type="button" class="admin-toggle-btn" id="adminSidebarToggle" aria-label="Toggle navigation menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <nav class="admin-breadcrumbs" aria-label="Breadcrumb">
                    <a href="admin_page.php"><i class="fa-solid fa-shield-halved mr-1"></i>Admin</a>
                    <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                        <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                        <?php if (!empty($crumb['url']) && $idx < count($breadcrumbs) - 1): ?>
                            <a href="<?php echo e($crumb['url']); ?>"><?php echo e($crumb['label']); ?></a>
                        <?php else: ?>
                            <span class="current"><?php echo e($crumb['label']); ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            </div>

            <div class="admin-topbar-right">
                <a href="time_table_master.php" class="adm-btn adm-btn-cyan d-none d-sm-inline-flex" style="padding: 7px 13px; font-size: 0.8rem;">
                    <i class="fa-solid fa-plus"></i> Add Schedule
                </a>

                <div class="dropdown">
                    <button class="admin-user-btn dropdown-toggle" type="button" id="adminAccountDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="admin-avatar"><?php echo e($initials); ?></span>
                        <span class="d-none d-md-inline"><?php echo e($logged_admin_name); ?></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" aria-labelledby="adminAccountDropdown" style="border-radius: 12px; min-width: 220px;">
                        <div class="px-3 py-2 border-bottom">
                            <div class="font-weight-bold text-dark small"><?php echo e($logged_admin_name); ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?php echo e($logged_admin_email); ?></div>
                            <span class="adm-pill adm-pill-navy mt-1">Administrator</span>
                        </div>
                        <a class="dropdown-item py-2 small" href="admin_page.php">
                            <i class="fa-solid fa-gauge-high mr-2 text-primary"></i> Dashboard
                        </a>
                        <a class="dropdown-item py-2 small" href="view_booking_detail.php">
                            <i class="fa-solid fa-ticket mr-2 text-info"></i> Bookings Overview
                        </a>
                        <div class="dropdown-divider my-1"></div>
                        <a class="dropdown-item py-2 small text-danger font-weight-bold" href="logout.php">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main class="admin-content">

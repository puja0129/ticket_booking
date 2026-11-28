<?php
require_once(__DIR__ . '/connect.php');
require_once(__DIR__ . '/auth_helpers.php');

$passenger_account = require_passenger_auth($cn, false);
$user_id = (int)$passenger_account['user_id'];
$logged_user_name = trim((string)$passenger_account['user_name']);
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GSRTC Bus Booking Portal</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/fontawesome-free-6.6.0-web/css/all.min.css">
    <link rel="stylesheet" href="css/modern-gsrtc.css?v=<?php echo (int)@filemtime(__DIR__ . '/css/modern-gsrtc.css'); ?>">
    <link rel="stylesheet" href="css/payment.css?v=<?php echo (int)@filemtime(__DIR__ . '/css/payment.css'); ?>">
</head>
<body class="gsrtc-app">
<header class="site-header" id="gsrtcSiteHeader">
    <div class="site-header-inner">
        <a class="site-brand" href="user_home.php">
            <span class="site-brand-mark"><img src="images/logo3.jpg" alt="GSRTC Logo" width="43" height="28"></span>
            <span class="site-brand-divider" aria-hidden="true"></span>
            <span class="site-brand-copy">
                <span class="site-brand-name">GSRTC</span>
                <span class="site-brand-tag">Passenger Portal</span>
            </span>
        </a>

        <div class="site-nav-panel" id="siteNavPanel">
            <nav class="site-nav site-nav-passenger" aria-label="Passenger navigation">
                <a class="site-nav-link <?php echo in_array($current_page, ['user_home.php', 'book.php', 'book_now.php'], true) ? 'is-active' : ''; ?>" href="user_home.php">Home</a>
                <a class="site-nav-link <?php echo $current_page === 'r_about.php' ? 'is-active' : ''; ?>" href="r_about.php">About</a>
                <a class="site-nav-link <?php echo $current_page === 'r_photogallery.php' ? 'is-active' : ''; ?>" href="r_photogallery.php">Gallery</a>
                <a class="site-nav-link <?php echo $current_page === 'r_time_table.php' ? 'is-active' : ''; ?>" href="r_time_table.php">Time-Table</a>
                <a class="site-nav-link <?php echo in_array($current_page, ['my_booking.php', 'payment.php', 'payment_success.php', 'payment_failed.php', 'verify_ticket.php'], true) ? 'is-active' : ''; ?>" href="my_booking.php">My Bookings</a>
                <a class="site-nav-link <?php echo $current_page === 'feedback_master.php' ? 'is-active' : ''; ?>" href="feedback_master.php">Feedback</a>

                <div class="site-dd">
                    <button type="button" class="site-nav-link site-dd-trigger" id="rBusPassDropdown"
                            aria-haspopup="true" aria-expanded="false" aria-controls="rBusPassMenu">
                        <span>Bus Pass Form</span>
                        <i class="fa-solid fa-chevron-down site-dd-caret" aria-hidden="true"></i>
                    </button>
                    <div class="site-dd-panel" id="rBusPassMenu" role="menu" aria-labelledby="rBusPassDropdown">
                        <div class="site-dd-caption">Official Bus Pass Applications</div>
                        <a class="site-dd-link" role="menuitem" href="Student-Pass-Form.pdf" download>
                            <span class="site-dd-icon"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
                            <span class="site-dd-text">
                                <strong>Student Pass Form</strong>
                                <span>Concessional application (PDF)</span>
                            </span>
                            <i class="fa-solid fa-download site-dd-dl" aria-hidden="true"></i>
                        </a>
                        <a class="site-dd-link" role="menuitem" href="Passenger-Pass-Application-Form.pdf" download>
                            <span class="site-dd-icon"><i class="fa-solid fa-id-card" aria-hidden="true"></i></span>
                            <span class="site-dd-text">
                                <strong>Passenger Pass Form</strong>
                                <span>General pass application (PDF)</span>
                            </span>
                            <i class="fa-solid fa-download site-dd-dl" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <a class="site-nav-link <?php echo $current_page === 'r_contactus.php' ? 'is-active' : ''; ?>" href="r_contactus.php">Contact Us</a>
            </nav>

            <div class="site-auth site-auth-signed">
                <span class="site-user-chip" title="<?php echo e($logged_user_name); ?>">
                    <i class="fa-solid fa-circle-user" aria-hidden="true"></i>
                    <span><?php echo e($logged_user_name); ?></span>
                </span>
                <a class="site-btn site-btn-outline site-btn-logout" href="logout.php">
                    <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>

        <button type="button" class="site-menu-btn" id="siteMenuToggle"
                aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="siteNavPanel">
            <span class="site-menu-bars" aria-hidden="true">
                <span></span><span></span><span></span>
            </span>
        </button>
    </div>
    <div class="site-nav-backdrop" id="siteNavBackdrop" aria-hidden="true"></div>
</header>
<main class="gsrtc-main">

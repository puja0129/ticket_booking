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
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/fontawesome-free-6.6.0-web/css/all.min.css">
    <link rel="stylesheet" href="css/modern-gsrtc.css">
    <link rel="stylesheet" href="css/payment.css">
</head>
<body class="gsrtc-app">
<header class="gsrtc-header gsrtc-portal-header">
    <div class="gsrtc-header-container">
        <nav class="navbar navbar-expand-lg navbar-light gsrtc-navbar" aria-label="Passenger navigation">
            <a class="gsrtc-brand" href="user_home.php">
                <span class="gsrtc-brand-logo"><img src="images/logo3.jpg" alt="GSRTC Logo"></span>
                <span class="gsrtc-brand-text">
                    <span class="gsrtc-brand-title">GSRTC<span class="gsrtc-brand-dot" aria-hidden="true"></span></span>
                    <span class="gsrtc-brand-sub">Passenger Portal</span>
                </span>
            </a>

            <button class="navbar-toggler gsrtc-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="gsrtc-burger" aria-hidden="true">
                    <span></span><span></span><span></span>
                </span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-lg-auto gsrtc-portal-nav">
                    <li class="nav-item <?php echo in_array($current_page, ['user_home.php', 'book.php', 'book_now.php'], true) ? 'active' : ''; ?>">
                        <a class="nav-link" href="user_home.php">Home</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'r_about.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="r_about.php">About</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'r_photogallery.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="r_photogallery.php">Gallery</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'r_time_table.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="r_time_table.php">Time-Table</a>
                    </li>
                    <li class="nav-item <?php echo in_array($current_page, ['my_booking.php', 'payment.php', 'payment_success.php', 'payment_failed.php', 'verify_ticket.php'], true) ? 'active' : ''; ?>">
                        <a class="nav-link" href="my_booking.php">My Bookings</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'feedback_master.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="feedback_master.php">Feedback</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle gsrtc-dd-toggle" href="#" id="rBusPassDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span>Bus Pass</span>
                            <i class="fa-solid fa-chevron-down gsrtc-caret" aria-hidden="true"></i>
                        </a>
                        <div class="dropdown-menu gsrtc-dd-menu" aria-labelledby="rBusPassDropdown">
                            <div class="gsrtc-dd-head">Official Bus Pass Forms</div>
                            <a class="dropdown-item gsrtc-dd-item" href="Student-Pass-Form.pdf" download>
                                <span class="gsrtc-dd-ico gsrtc-dd-ico-blue"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
                                <span class="gsrtc-dd-meta">
                                    <span class="gsrtc-dd-title">Student Pass Form</span>
                                    <span class="gsrtc-dd-sub">Download PDF application</span>
                                </span>
                                <i class="fa-solid fa-download gsrtc-dd-dl" aria-hidden="true"></i>
                            </a>
                            <a class="dropdown-item gsrtc-dd-item" href="Passenger-Pass-Application-Form.pdf" download>
                                <span class="gsrtc-dd-ico gsrtc-dd-ico-cyan"><i class="fa-solid fa-id-card" aria-hidden="true"></i></span>
                                <span class="gsrtc-dd-meta">
                                    <span class="gsrtc-dd-title">Passenger Pass Form</span>
                                    <span class="gsrtc-dd-sub">Download PDF application</span>
                                </span>
                                <i class="fa-solid fa-download gsrtc-dd-dl" aria-hidden="true"></i>
                            </a>
                        </div>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'r_contactus.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="r_contactus.php">Contact Us</a>
                    </li>
                </ul>

                <div class="gsrtc-nav-actions gsrtc-nav-actions-auth">
                    <span class="gsrtc-role-pill" title="<?php echo e($logged_user_name); ?>">
                        <i class="fa-solid fa-circle-user" aria-hidden="true"></i>
                        <span><?php echo e($logged_user_name); ?></span>
                    </span>
                    <a class="gsrtc-nav-btn gsrtc-nav-btn-outline gsrtc-nav-btn-logout" href="logout.php">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>
<main class="gsrtc-main">

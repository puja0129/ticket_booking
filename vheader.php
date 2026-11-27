<?php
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
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/modern-gsrtc.css">
    <link rel="stylesheet" href="css/payment.css">
</head>
<body class="gsrtc-app">
<header class="gsrtc-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light gsrtc-navbar">
            <a class="gsrtc-brand" href="index.php">
                <span class="gsrtc-brand-logo"><img src="images/logo3.jpg" alt="GSRTC Logo"></span>
                <span class="gsrtc-brand-text">
                    <span class="gsrtc-brand-title">GSRTC</span>
                    <span class="gsrtc-brand-sub">Bus Booking Portal</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'v_about.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="v_about.php">About</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'v_photogallery.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="v_photogallery.php">Photo Gallery</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'v_time_table.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="v_time_table.php">Time-Table</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="vBusPassDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Bus Pass Form
                        </a>
                        <div class="dropdown-menu" aria-labelledby="vBusPassDropdown">
                            <a class="dropdown-item" href="Student-Pass-Form.pdf" download><i class="fa-solid fa-graduation-cap text-primary"></i> Student Pass Form</a>
                            <a class="dropdown-item" href="Passenger-Pass-Application-Form.pdf" download><i class="fa-solid fa-id-card text-info"></i> Passenger Pass Form</a>
                        </div>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'v_contactus.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="v_contactus.php">Contact Us</a>
                    </li>
                </ul>

                <div class="gsrtc-nav-actions">
                    <a class="gsrtc-nav-btn gsrtc-nav-btn-outline <?php echo $current_page === 'user_registration.php' ? 'active' : ''; ?>" href="user_registration.php">
                        <i class="fa-solid fa-user-plus"></i> Register
                    </a>
                    <a class="gsrtc-nav-btn gsrtc-nav-btn-solid <?php echo $current_page === 'login.php' ? 'active' : ''; ?>" href="login.php">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>
<main class="gsrtc-main">

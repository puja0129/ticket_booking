<?php
// Initialize session before any output is sent.
// vheader.php is the shared guest-portal header; it must start the session
// here because pages like v_time_table.php, index.php, v_about.php include
// this file without calling ensure_session_started() beforehand, yet
// footer.php → render_toast_payload() → consume_toasts() needs an active session.
if (!function_exists('ensure_session_started')) {
    require_once(__DIR__ . '/auth_helpers.php');
}
ensure_session_started();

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
        <a class="site-brand" href="index.php">
            <span class="site-brand-mark"><img src="images/logo3.jpg" alt="GSRTC Logo" width="43" height="28"></span>
            <span class="site-brand-divider" aria-hidden="true"></span>
            <span class="site-brand-copy">
                <span class="site-brand-name">GSRTC</span>
                <span class="site-brand-tag">Bus Booking Portal</span>
            </span>
        </a>

        <div class="site-nav-panel" id="siteNavPanel">
            <nav class="site-nav" aria-label="Main navigation">
                <a class="site-nav-link <?php echo in_array($current_page, ['index.php', 'book.php'], true) ? 'is-active' : ''; ?>" href="index.php">Home</a>
                <a class="site-nav-link <?php echo $current_page === 'v_about.php' ? 'is-active' : ''; ?>" href="v_about.php">About</a>
                <a class="site-nav-link <?php echo $current_page === 'v_photogallery.php' ? 'is-active' : ''; ?>" href="v_photogallery.php">Photo Gallery</a>
                <a class="site-nav-link <?php echo $current_page === 'v_time_table.php' ? 'is-active' : ''; ?>" href="v_time_table.php">Time-Table</a>

                <div class="site-dd">
                    <button type="button" class="site-nav-link site-dd-trigger" id="vBusPassDropdown"
                            aria-haspopup="true" aria-expanded="false" aria-controls="vBusPassMenu">
                        <span>Bus Pass Form</span>
                        <i class="fa-solid fa-chevron-down site-dd-caret" aria-hidden="true"></i>
                    </button>
                    <div class="site-dd-panel" id="vBusPassMenu" role="menu" aria-labelledby="vBusPassDropdown">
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

                <a class="site-nav-link <?php echo $current_page === 'v_contactus.php' ? 'is-active' : ''; ?>" href="v_contactus.php">Contact Us</a>
            </nav>

            <div class="site-auth">
                <a class="site-btn site-btn-outline <?php echo $current_page === 'user_registration.php' ? 'is-active' : ''; ?>" href="user_registration.php">
                    <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                    <span>Register</span>
                </a>
                <a class="site-btn site-btn-solid <?php echo $current_page === 'login.php' ? 'is-active' : ''; ?>" href="login.php">
                    <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                    <span>Login</span>
                </a>
            </div>
        </div>
    </div>
</header>
<main class="gsrtc-main">
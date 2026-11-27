<?php
include("connect.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION["r_username"])) {
    header("location:login.php");
    exit;
}

$username = $_SESSION['r_username'];
$user_id = 0;
$logged_user_name = 'Passenger';

$stmt_hdr = mysqli_prepare($cn, "SELECT user_id, user_name FROM user_master WHERE user_email = ? LIMIT 1");
if ($stmt_hdr) {
    mysqli_stmt_bind_param($stmt_hdr, "s", $username);
    mysqli_stmt_execute($stmt_hdr);
    $res_hdr = mysqli_stmt_get_result($stmt_hdr);
    if ($row_hdr = mysqli_fetch_assoc($res_hdr)) {
        $user_id = (int)$row_hdr['user_id'];
        $logged_user_name = trim((string)$row_hdr['user_name']);
    }
    mysqli_stmt_close($stmt_hdr);
}
if ($user_id <= 0) {
    header("location:login.php");
    exit;
}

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
            <a class="gsrtc-brand" href="user_home.php">
                <span class="gsrtc-brand-logo"><img src="images/logo3.jpg" alt="GSRTC Logo"></span>
                <span class="gsrtc-brand-text">
                    <span class="gsrtc-brand-title">GSRTC</span>
                    <span class="gsrtc-brand-sub">Passenger Portal</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item <?php echo $current_page === 'user_home.php' ? 'active' : ''; ?>">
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
                    <li class="nav-item <?php echo in_array($current_page, ['my_booking.php', 'payment_success.php'], true) ? 'active' : ''; ?>">
                        <a class="nav-link" href="my_booking.php">My Bookings</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'feedback_master.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="feedback_master.php">Feedback</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="rBusPassDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Bus Pass
                        </a>
                        <div class="dropdown-menu" aria-labelledby="rBusPassDropdown">
                            <a class="dropdown-item" href="Student-Pass-Form.pdf" download><i class="fa-solid fa-graduation-cap text-primary"></i> Student Pass Form</a>
                            <a class="dropdown-item" href="Passenger-Pass-Application-Form.pdf" download><i class="fa-solid fa-id-card text-info"></i> Passenger Pass Form</a>
                        </div>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'r_contactus.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="r_contactus.php">Contact Us</a>
                    </li>
                </ul>

                <div class="gsrtc-nav-actions">
                    <span class="gsrtc-role-pill" title="<?php echo htmlspecialchars($logged_user_name, ENT_QUOTES, 'UTF-8'); ?>">
                        <i class="fa-solid fa-circle-user"></i> <?php echo htmlspecialchars($logged_user_name, ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <a class="gsrtc-nav-btn gsrtc-nav-btn-outline" href="logout.php">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>
<main class="gsrtc-main">

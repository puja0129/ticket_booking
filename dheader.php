<?php
include("connect.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION["d_username"])) {
    header("location:login.php");
    exit;
}

$username = $_SESSION['d_username'];
$dm_id = 0;
$logged_dm_name = 'Depo Manager';

$stmt_dm = mysqli_prepare($cn, "SELECT dm_id, dm_name FROM depo_manager WHERE dm_email = ? LIMIT 1");
if ($stmt_dm) {
    mysqli_stmt_bind_param($stmt_dm, "s", $username);
    mysqli_stmt_execute($stmt_dm);
    $res_dm = mysqli_stmt_get_result($stmt_dm);
    if ($row_dm = mysqli_fetch_assoc($res_dm)) {
        $dm_id = (int)$row_dm['dm_id'];
        $logged_dm_name = trim((string)$row_dm['dm_name']);
    }
    mysqli_stmt_close($stmt_dm);
}
if ($dm_id <= 0) {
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
    <title>Depo Manager Portal - GSRTC Bus Booking</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/fontawesome-free-6.6.0-web/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/modern-gsrtc.css">
    <link rel="stylesheet" href="css/payment.css">
</head>
<body class="gsrtc-app">
<header class="gsrtc-header">
    <div class="container-fluid px-lg-4">
        <nav class="navbar navbar-expand-lg navbar-light gsrtc-navbar">
            <a class="gsrtc-brand" href="depomanager_page.php">
                <span class="gsrtc-brand-logo"><img src="images/logo3.jpg" alt="GSRTC Logo"></span>
                <span class="gsrtc-brand-text">
                    <span class="gsrtc-brand-title">GSRTC</span>
                    <span class="gsrtc-brand-sub">Depo Manager</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item <?php echo $current_page === 'depomanager_page.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="depomanager_page.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
                    </li>
                    <li class="nav-item dropdown <?php echo in_array($current_page, ['d_route_master.php', 'd_view_route_deatil.php', 'd_route_edit_data.php'], true) ? 'active' : ''; ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="dRouteDrop" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Route
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dRouteDrop">
                            <a class="dropdown-item" href="d_route_master.php"><i class="fa-solid fa-plus text-primary"></i> Add Route</a>
                            <a class="dropdown-item" href="d_view_route_deatil.php"><i class="fa-solid fa-route text-info"></i> View Routes</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown <?php echo in_array($current_page, ['d_time_table_master.php', 'd_view_dm_detail.php', 'd_time_table_edit_data.php'], true) ? 'active' : ''; ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="dTimetableDrop" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Time-Table
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dTimetableDrop">
                            <a class="dropdown-item" href="d_time_table_master.php"><i class="fa-solid fa-plus text-primary"></i> Add Time-Table</a>
                            <a class="dropdown-item" href="d_view_dm_detail.php"><i class="fa-solid fa-clock text-info"></i> View Time-Table</a>
                        </div>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'd_view_booking_detail.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="d_view_booking_detail.php">Bookings</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'd_view_user_detail.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="d_view_user_detail.php">Users</a>
                    </li>
                    <li class="nav-item <?php echo $current_page === 'd_view_feedback_detail.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="d_view_feedback_detail.php">Feedback</a>
                    </li>
                </ul>

                <div class="gsrtc-nav-actions">
                    <span class="gsrtc-role-pill"><i class="fa-solid fa-user-tie"></i> <?php echo htmlspecialchars($logged_dm_name, ENT_QUOTES, 'UTF-8'); ?></span>
                    <a class="gsrtc-nav-btn gsrtc-nav-btn-outline" href="logout.php">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>
<main class="gsrtc-main">

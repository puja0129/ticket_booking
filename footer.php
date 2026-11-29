<?php
// Ensure session is active before reading $_SESSION (defensive guard).
// Normally the session is already started by the page's header include,
// but this guard prevents a warning if footer is ever included standalone.
if (!function_exists('ensure_session_started')) {
    require_once(__DIR__ . '/auth_helpers.php');
}
ensure_session_started();

$is_user_logged_in = !empty($_SESSION['r_username']);
$is_admin_logged_in = !empty($_SESSION['username']);
$is_dm_logged_in = !empty($_SESSION['d_username']);
?>
</main>
<footer class="gsrtc-footer no-print">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                <div class="d-flex align-items-center mb-3" style="gap: 10px;">
                    <span class="gsrtc-brand-logo"><img src="images/logo3.jpg" alt="GSRTC Logo" width="43"
                            height="28"></span>
                    <div>
                        <div style="font-size: 18px; font-weight: 800; color: #ffffff; line-height: 1.1;">GSRTC Portal
                        </div>
                        <small style="color: #9be8fa;">Gujarat State Road Transport Corporation</small>
                    </div>
                </div>
                <p style="font-size: 13.5px; color: rgba(255,255,255,0.75); max-width: 400px;">
                    Online bus route search, timetable lookup, bus pass downloads, and simulated e-ticket booking built
                    for Gujarat public transit passengers.
                </p>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4 mb-md-0">
                <h5>Quick Links</h5>
                <ul class="gsrtc-footer-links">
                    <?php if ($is_admin_logged_in): ?>
                        <li><a href="admin_page.php"><i class="fa-solid fa-angle-right"></i> Admin Dashboard</a></li>
                        <li><a href="view_route_detail.php"><i class="fa-solid fa-angle-right"></i> Manage Routes</a></li>
                        <li><a href="view_time_table_detail.php"><i class="fa-solid fa-angle-right"></i> Manage
                                Time-Table</a></li>
                        <li><a href="view_booking_detail.php"><i class="fa-solid fa-angle-right"></i> View Bookings</a></li>
                    <?php elseif ($is_dm_logged_in): ?>
                        <li><a href="depomanager_page.php"><i class="fa-solid fa-angle-right"></i> Depo Dashboard</a></li>
                        <li><a href="d_view_route_deatil.php"><i class="fa-solid fa-angle-right"></i> Manage Routes</a></li>
                        <li><a href="d_view_dm_detail.php"><i class="fa-solid fa-angle-right"></i> Manage Time-Table</a>
                        </li>
                        <li><a href="d_view_booking_detail.php"><i class="fa-solid fa-angle-right"></i> View Bookings</a>
                        </li>
                    <?php elseif ($is_user_logged_in): ?>
                        <li><a href="user_home.php"><i class="fa-solid fa-angle-right"></i> Search Buses</a></li>
                        <li><a href="r_time_table.php"><i class="fa-solid fa-angle-right"></i> Bus Time-Table</a></li>
                        <li><a href="my_booking.php"><i class="fa-solid fa-angle-right"></i> My Bookings</a></li>
                        <li><a href="verify_ticket.php"><i class="fa-solid fa-angle-right"></i> Verify E-Ticket</a></li>
                        <li><a href="r_photogallery.php"><i class="fa-solid fa-angle-right"></i> Photo Gallery</a></li>
                        <li><a href="r_contactus.php"><i class="fa-solid fa-angle-right"></i> Contact Us</a></li>
                    <?php else: ?>
                        <li><a href="index.php"><i class="fa-solid fa-angle-right"></i> Home &amp; Search</a></li>
                        <li><a href="v_time_table.php"><i class="fa-solid fa-angle-right"></i> Bus Time-Table</a></li>
                        <li><a href="verify_ticket.php"><i class="fa-solid fa-angle-right"></i> Verify E-Ticket</a></li>
                        <li><a href="v_photogallery.php"><i class="fa-solid fa-angle-right"></i> Photo Gallery</a></li>
                        <li><a href="v_about.php"><i class="fa-solid fa-angle-right"></i> About GSRTC</a></li>
                        <li><a href="login.php"><i class="fa-solid fa-angle-right"></i> Login / Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12 col-sm-6">
                <h5>Bus Pass &amp; Central Office</h5>
                <ul class="gsrtc-footer-links mb-3">
                    <li><a href="Student-Pass-Form.pdf" download><i class="fa-solid fa-file-pdf"></i> Student Bus Pass
                            Form (PDF)</a></li>
                    <li><a href="Passenger-Pass-Application-Form.pdf" download><i class="fa-solid fa-file-pdf"></i>
                            Passenger Pass Application (PDF)</a></li>
                </ul>
                <div style="font-size: 13px; color: rgba(255,255,255,0.75); line-height: 1.6;">
                    <div><i class="fa-solid fa-location-dot text-info mr-1"></i> Central Office, Near Ranip Bus
                        Terminal, Ranip, Ahmedabad - 382480</div>
                    <div class="mt-1"><i class="fa-solid fa-envelope text-info mr-1"></i> Refund Desk: <a
                            href="mailto:Erefund@gsrtc.in" style="color: #9be8fa !important;">Erefund@gsrtc.in</a></div>
                </div>
            </div>
        </div>
    </div>

    <div class="gsrtc-footer-bottom">
        <div class="container d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
            <div>&copy; <?php echo date('Y'); ?> GSRTC Bus Booking System. All Rights Reserved.</div>
            <div>Developed by: <span class="gsrtc-footer-devs">&bull; PUJA &bull;SHRUTI</span></div>
        </div>
    </div>
</footer>

<?php
if (!function_exists('render_toast_payload')) {
    require_once(__DIR__ . '/auth_helpers.php');
}
echo render_toast_payload();
?>

<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/custom.js?v=<?php echo (int) @filemtime(__DIR__ . '/js/custom.js'); ?>"></script>
<script src="js/gsrtc-ui.js?v=<?php echo (int) @filemtime(__DIR__ . '/js/gsrtc-ui.js'); ?>"></script>
</body>

</html>
<?php
include("connect.php");
include("payment_helpers.php");

$user = require_authenticated_user($cn);

if (!empty($_SESSION['pending_booking']['completed_booking_id'])) {
    header('Location: payment_success.php?booking_id=' . (int)$_SESSION['pending_booking']['completed_booking_id']);
    exit;
}

include("rheader.php");
?>

<div class="gsrtc-flow">
    <div class="container">
        <div class="gsrtc-card text-center py-5">
            <img src="images/thankyou.jpg" alt="Thank you for bus ticket booking" class="img-fluid rounded mb-4" style="max-width: 480px;">
            <h3 class="mb-2">Thank You for Choosing GSRTC</h3>
            <p class="text-muted mb-4">View your confirmed tickets and payment receipts in My Booking History.</p>
            <div class="d-flex justify-content-center flex-wrap" style="gap: 10px;">
                <a href="my_booking.php" class="gsrtc-btn-primary">View My Bookings</a>
                <a href="user_home.php" class="gsrtc-btn-secondary">Book Another Ticket</a>
            </div>
        </div>
    </div>
</div>

<?php
include("footer.php");
?>

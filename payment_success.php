<?php
include("connect.php");
include("payment_helpers.php");

$user = require_authenticated_user($cn);

$booking_id = (int)($_GET['booking_id'] ?? ($_SESSION['pending_booking']['completed_booking_id'] ?? 0));
$user_id = (int)$user['user_id'];

$ticket = fetch_user_booking_ticket($cn, $booking_id, $user_id);
$is_paid_success = ($ticket && !empty($ticket['payment_id']) && ($ticket['payment_status'] ?? '') === 'SUCCESS');

include("rheader.php");
?>

<div class="gsrtc-flow">
    <div class="container">
        <?php if (!$ticket): ?>
            <div class="gsrtc-card text-center py-5">
                <div class="failure-icon-circle"><i class="fa-solid fa-lock"></i></div>
                <h3>Ticket Not Found or Access Denied</h3>
                <p class="text-muted mb-4">We could not locate this booking under your account.</p>
                <div class="d-flex justify-content-center flex-wrap" style="gap: 10px;">
                    <a href="my_booking.php" class="gsrtc-btn-primary">View My Bookings</a>
                    <a href="user_home.php" class="gsrtc-btn-secondary">Back to Home</a>
                </div>
            </div>
        <?php elseif (!$is_paid_success): ?>
            <div class="gsrtc-card text-center py-5" style="max-width: 680px; margin: 0 auto;">
                <div class="failure-icon-circle"><i class="fa-solid fa-circle-exclamation"></i></div>
                <div class="mb-2">
                    <span class="status-badge status-failed" style="font-size: 13px; padding: 6px 14px;">
                        PAYMENT STATUS: <?php echo e(!empty($ticket['payment_status']) ? $ticket['payment_status'] : 'UNPAID'); ?>
                    </span>
                </div>
                <h3 class="mb-2">Confirmed E-Ticket Unavailable</h3>
                <p class="text-muted mb-4">
                    Booking <strong>#<?php echo (int)$ticket['booking_id']; ?></strong> does not have a completed <strong>SUCCESS</strong> payment record.
                    Only paid bookings can view or download an official E-Ticket.
                </p>
                <div class="d-flex justify-content-center flex-wrap" style="gap: 10px;">
                    <a href="my_booking.php" class="gsrtc-btn-primary">View My Bookings</a>
                    <a href="user_home.php" class="gsrtc-btn-secondary">Search Buses</a>
                </div>
            </div>
        <?php else:
            $amount_paid = (float)$ticket['amount'];
            $source_label = !empty($ticket['route_from_place']) ? $ticket['route_from_place'] : 'GSRTC Origin';
            $dest_label = !empty($ticket['route_to_place']) ? $ticket['route_to_place'] : 'GSRTC Destination';
            $bus_type_label = !empty($ticket['bt_name']) ? $ticket['bt_name'] : 'Standard GSRTC Bus';
        ?>
            <div class="booking-stepper no-print">
                <div class="booking-step is-done"><span class="step-num">&#10003;</span> Select Bus</div>
                <div class="booking-step is-done"><span class="step-num">&#10003;</span> Passenger Details</div>
                <div class="booking-step is-done"><span class="step-num">&#10003;</span> Demo Payment</div>
                <div class="booking-step is-active"><span class="step-num">&#10003;</span> E-Ticket Confirmed</div>
            </div>

            <div class="gsrtc-card text-center no-print mb-4">
                <div class="success-icon-circle"><i class="fa-solid fa-check"></i></div>
                <div class="mb-2"><span class="demo-badge">DEMO PAYMENT RECEIPT</span></div>
                <h2 class="mb-1 text-success">Booking Confirmed &amp; Simulated Payment Successful!</h2>
                <p class="text-muted mb-3">
                    Your ticket <strong>#<?php echo (int)$ticket['booking_id']; ?></strong> is ready.
                    Transaction ID: <strong><?php echo e($ticket['transaction_id']); ?></strong>
                </p>
                <div class="d-flex justify-content-center flex-wrap" style="gap: 10px;">
                    <a href="download_ticket.php?booking_id=<?php echo (int)$ticket['booking_id']; ?>"
                       class="gsrtc-btn-primary" style="border-bottom: 3px solid #32caeb;">
                        <i class="fa-solid fa-file-arrow-down"></i> Download E-Ticket (PDF)
                    </a>
                    <button type="button" onclick="window.print()" class="gsrtc-btn-secondary">
                        <i class="fa-solid fa-print"></i> Print Ticket
                    </button>
                </div>
            </div>

            <!-- Printable Ticket Layout -->
            <div class="ticket-card" id="printableTicket">
                <div class="ticket-header">
                    <div>
                        <h3><i class="fa-solid fa-bus mr-2"></i>GSRTC E-TICKET &amp; PAYMENT RECEIPT</h3>
                        <small>Gujarat State Road Transport Corporation &bull; Demo Payment Confirmation</small>
                    </div>
                    <div class="text-md-right">
                        <span class="status-badge status-success" style="font-size: 13px; padding: 6px 14px;">
                            PAYMENT STATUS: <?php echo e($ticket['payment_status']); ?>
                        </span>
                    </div>
                </div>

                <div class="ticket-body">
                    <div class="ticket-route-banner">
                        <div>
                            <div class="ticket-field-label">Source</div>
                            <div style="font-size: 20px; font-weight: 700; color: #002f6c;"><?php echo e($source_label); ?></div>
                        </div>
                        <div class="text-center">
                            <span class="bus-type-pill"><?php echo e($bus_type_label); ?></span>
                            <div class="small text-muted mt-1">
                                <?php echo !empty($ticket['total_hours']) ? e($ticket['total_hours']) . ' hrs' : 'Scheduled Service'; ?>
                            </div>
                        </div>
                        <div class="text-md-right">
                            <div class="ticket-field-label">Destination</div>
                            <div style="font-size: 20px; font-weight: 700; color: #002f6c;"><?php echo e($dest_label); ?></div>
                        </div>
                    </div>

                    <div class="ticket-grid">
                        <div>
                            <div class="ticket-field-label">Booking ID / PNR</div>
                            <div class="ticket-field-value">#<?php echo (int)$ticket['booking_id']; ?></div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Transaction ID</div>
                            <div class="ticket-field-value"><?php echo e($ticket['transaction_id']); ?></div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Payment Method</div>
                            <div class="ticket-field-value">
                                <?php echo e($ticket['payment_method']); ?>
                                <?php if (!empty($ticket['payment_details'])): ?>
                                    <div class="small font-weight-normal text-muted"><?php echo e($ticket['payment_details']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Amount Paid</div>
                            <div class="ticket-field-value text-success">&#8377;<?php echo number_format($amount_paid, 2); ?></div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Journey Date</div>
                            <div class="ticket-field-value"><?php echo e($ticket['booking_day']); ?></div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Bus Timings</div>
                            <div class="ticket-field-value">
                                <?php if (!empty($ticket['arrival_time'])): ?>
                                    Arrival <?php echo e($ticket['arrival_time']); ?> &ndash; Departure <?php echo e($ticket['departure_time']); ?>
                                <?php else: ?>
                                    Schedule #<?php echo e($ticket['tt_id']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Booking Date</div>
                            <div class="ticket-field-value"><?php echo e($ticket['booking_date']); ?></div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Payment Date</div>
                            <div class="ticket-field-value"><?php echo e($ticket['payment_date']); ?></div>
                        </div>
                    </div>

                    <div class="ticket-divider"></div>

                    <h5 class="mb-3" style="color: #002f6c;">Passenger Details</h5>
                    <div class="ticket-grid mb-2">
                        <div>
                            <div class="ticket-field-label">Passenger Name</div>
                            <div class="ticket-field-value"><?php echo e($ticket['user_name']); ?></div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Email Address</div>
                            <div class="ticket-field-value"><?php echo e($ticket['user_email']); ?></div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Mobile Number</div>
                            <div class="ticket-field-value"><?php echo e($ticket['user_mobile']); ?></div>
                        </div>
                        <div>
                            <div class="ticket-field-label">Passengers</div>
                            <div class="ticket-field-value">
                                <?php echo (int)$ticket['adult']; ?> Adult(s), <?php echo (int)$ticket['child']; ?> Child(ren)
                                <?php echo ($ticket['single_lady'] === '1') ? ' &bull; Single Lady' : ''; ?>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($ticket['route_description'])): ?>
                        <div class="small text-muted mt-3">
                            <strong>Route Stops:</strong> <?php echo e($ticket['route_description']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-3 p-2 rounded small" style="background: #fffbeb; border: 1px solid #fde68a; color: #78350f;">
                        <strong>Demo Notice:</strong> Generated by the GSRTC Academic Demo Payment System. No real financial transaction occurred.
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap mt-4 no-print" style="gap: 10px;">
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="my_booking.php" class="gsrtc-btn-secondary">
                        <i class="fa-solid fa-list"></i> My Booking History
                    </a>
                    <a href="user_home.php" class="gsrtc-btn-secondary">
                        <i class="fa-solid fa-magnifying-glass"></i> Book Another Bus
                    </a>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <button type="button" onclick="window.print()" class="gsrtc-btn-secondary">
                        <i class="fa-solid fa-print"></i> Print Ticket
                    </button>
                    <a href="download_ticket.php?booking_id=<?php echo (int)$ticket['booking_id']; ?>"
                       class="gsrtc-btn-primary" style="border-bottom: 3px solid #32caeb;">
                        <i class="fa-solid fa-file-arrow-down"></i> Download E-Ticket
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include("footer.php");
?>

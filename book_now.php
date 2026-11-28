<?php
include("connect.php");
include("payment_helpers.php");

ensure_session_started();

$requested_tt_id = (int)($_POST['tt_id'] ?? $_GET['tt_id'] ?? 0);
$requested_date = trim((string)($_POST['journey_date'] ?? $_GET['journey_date'] ?? ''));
if (empty($_SESSION['r_username'])) {
    require_once __DIR__ . '/auth_helpers.php';
    $loggedRole = current_logged_role();
    if ($loggedRole !== null && $loggedRole !== 'user') {
        render_forbidden_page('Passenger', $loggedRole);
    }
    if ($requested_tt_id > 0) {
        $_SESSION['intended_tt_id'] = $requested_tt_id;
    }
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $requested_date) && $requested_date >= date('Y-m-d')) {
        $_SESSION['intended_journey_date'] = $requested_date;
    }
    header("Location: login.php");
    exit;
}

include("rheader.php");

if ($requested_tt_id <= 0 && !empty($_SESSION['intended_tt_id'])) {
    $requested_tt_id = (int)$_SESSION['intended_tt_id'];
}
if ($requested_date === '' && !empty($_SESSION['intended_journey_date'])) {
    $requested_date = (string)$_SESSION['intended_journey_date'];
}
unset($_SESSION['intended_tt_id'], $_SESSION['intended_journey_date']);

if ($requested_tt_id <= 0 && !empty($_SESSION['pending_booking']['tt_id'])) {
    $requested_tt_id = (int)$_SESSION['pending_booking']['tt_id'];
}

$schedule = fetch_bus_schedule($cn, $requested_tt_id);
$csrf_token = get_or_create_csrf_token('booking_csrf_token');

$booking_error = $_SESSION['booking_error'] ?? null;
$old_input = $_SESSION['booking_old_input'] ?? null;
unset($_SESSION['booking_error'], $_SESSION['booking_old_input']);

$default_adult = 1;
$default_child = 0;
$default_single_lady = false;
$default_day = (preg_match('/^\d{4}-\d{2}-\d{2}$/', $requested_date) && $requested_date >= date('Y-m-d'))
    ? $requested_date
    : date('Y-m-d');

if (is_array($old_input)) {
    $default_adult = (int)($old_input['adult'] ?? 1);
    $default_child = (int)($old_input['child'] ?? 0);
    $default_single_lady = !empty($old_input['single_lady']);
    $default_day = (string)($old_input['booking_day'] ?? date('Y-m-d'));
} elseif (!empty($_SESSION['pending_booking']) && (int)$_SESSION['pending_booking']['tt_id'] === $requested_tt_id) {
    $default_adult = (int)$_SESSION['pending_booking']['adult'];
    $default_child = (int)$_SESSION['pending_booking']['child'];
    $default_single_lady = ($_SESSION['pending_booking']['single_lady'] === '1');
    $default_day = (string)$_SESSION['pending_booking']['booking_day'];
}
?>

<div class="gsrtc-flow">
    <div class="container">
        <div class="gsrtc-hero-bar d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h2><i class="fa fa-ticket mr-2"></i>Passenger &amp; Journey Details</h2>
                <p>Review your selected GSRTC bus and enter passenger details to proceed to payment.</p>
            </div>
            <a href="user_home.php" class="gsrtc-btn-secondary mt-2 mt-md-0">
                <i class="fa fa-arrow-left"></i> Change Bus
            </a>
        </div>

        <div class="booking-stepper">
            <div class="booking-step is-done"><span class="step-num">&#10003;</span> Select Bus</div>
            <div class="booking-step is-active"><span class="step-num">2</span> Passenger Details</div>
            <div class="booking-step"><span class="step-num">3</span> Demo Payment</div>
            <div class="booking-step"><span class="step-num">4</span> E-Ticket</div>
        </div>

        <?php if (!$schedule): ?>
            <div class="gsrtc-card text-center py-4">
                <h4>Selected Bus Schedule Not Found</h4>
                <p class="text-muted mb-3">Please search and select a valid bus schedule before booking.</p>
                <a href="user_home.php" class="gsrtc-btn-primary">Search Buses</a>
            </div>
        <?php else:
            $unit_fare = (float)$schedule['fair_charge'];
            $preview = calculate_booking_fare($unit_fare, $default_adult, $default_child);
        ?>
            <?php if (!empty($booking_error)): ?>
                <div class="alert alert-danger mb-4" role="alert">
                    <strong>Please check your booking details:</strong> <?php echo e($booking_error); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-5 mb-4">
                    <div class="gsrtc-card h-100">
                        <div class="gsrtc-card-title">
                            <span>Selected Bus &amp; Seat Map</span>
                            <span class="bus-type-pill"><?php echo e($schedule['bt_name']); ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="text-muted">Route</span>
                            <strong><?php echo e($schedule['route_from_place']); ?> &rarr; <?php echo e($schedule['route_to_place']); ?></strong>
                        </div>
                        <div class="summary-row">
                            <span class="text-muted">Arrival / Departure</span>
                            <strong><?php echo e($schedule['arrival_time']); ?> &ndash; <?php echo e($schedule['departure_time']); ?></strong>
                        </div>
                        <div class="summary-row">
                            <span class="text-muted">Travel Duration</span>
                            <strong><?php echo e($schedule['total_hours']); ?></strong>
                        </div>
                        <div class="summary-row">
                            <span class="text-muted">Adult Fare (Child 50%)</span>
                            <strong>&#8377;<?php echo number_format($unit_fare, 2); ?> / seat</strong>
                        </div>
                        <div class="summary-row">
                            <span class="text-muted">Via Stops</span>
                            <span class="text-right small"><?php echo e($schedule['route_description']); ?></span>
                        </div>
                        <div class="text-center mt-3">
                            <img src="images/seats.jpg" alt="Bus Seat Layout" class="img-fluid rounded border" style="max-height: 290px;">
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 mb-4">
                    <div class="gsrtc-card">
                        <div class="gsrtc-card-title">
                            <span>Enter Passenger Count &amp; Journey Date</span>
                            <span class="small text-muted">Schedule #<?php echo (int)$schedule['tt_id']; ?></span>
                        </div>

                        <form action="book_code.php" method="post" id="bookingDetailsForm">
                            <input type="hidden" name="tt_id" value="<?php echo (int)$schedule['tt_id']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo e($csrf_token); ?>">

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="adultSelect">Select Adult Passengers</label>
                                    <select name="adult" id="adultSelect" class="form-control gsrtc-select book-native-select">
                                        <?php for ($i = 0; $i <= 6; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo ($default_adult === $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="childSelect">Select Child Passengers (50% Fare)</label>
                                    <select name="child" id="childSelect" class="form-control gsrtc-select book-native-select">
                                        <?php for ($i = 0; $i <= 6; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo ($default_child === $i) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="bookingDay">Journey Date</label>
                                    <input type="date" id="bookingDay" name="booking_day" class="form-control gsrtc-input"
                                           value="<?php echo e($default_day); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>

                                <div class="col-md-6 form-group d-flex align-items-end pb-2">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="single_lady" name="single_lady" value="1"
                                               <?php echo $default_single_lady ? 'checked' : ''; ?>>
                                        <label class="form-check-label ml-1 mb-0" for="single_lady">Single Lady Passenger Priority</label>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 rounded mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="summary-row">
                                    <span>Adult Fare (<span id="prevAdultCount"><?php echo $default_adult; ?></span> &times; &#8377;<?php echo number_format($unit_fare, 2); ?>)</span>
                                    <strong id="prevAdultAmt">&#8377;<?php echo number_format($preview['adult_fair'], 2); ?></strong>
                                </div>
                                <div class="summary-row">
                                    <span>Child Fare (<span id="prevChildCount"><?php echo $default_child; ?></span> &times; &#8377;<?php echo number_format($unit_fare / 2, 2); ?>)</span>
                                    <strong id="prevChildAmt">&#8377;<?php echo number_format($preview['child_fair'], 2); ?></strong>
                                </div>
                                <div class="summary-total">
                                    <span>Estimated Payable Amount</span>
                                    <span id="prevTotalAmt">&#8377;<?php echo number_format($preview['total_fair'], 2); ?></span>
                                </div>
                                <small class="text-muted d-block mt-2">Final fare is verified and calculated securely on the server.</small>
                            </div>

                            <div id="clientBookingError" class="alert alert-warning d-none mb-3"></div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                                <a href="user_home.php" class="gsrtc-btn-secondary">Cancel</a>
                                <button type="submit" name="save" class="gsrtc-btn-primary">
                                    Proceed to Payment <i class="fa fa-lock ml-1"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include("footer.php");
?>
<script>
(function ($) {
    $(function () {
        if ($.fn.niceSelect) {
            $('.book-native-select').niceSelect('destroy');
        }

        var unitFare = <?php echo $schedule ? json_encode((float)$schedule['fair_charge']) : '0'; ?>;
        var adultEl = document.getElementById('adultSelect');
        var childEl = document.getElementById('childSelect');
        var formEl = document.getElementById('bookingDetailsForm');
        var errEl = document.getElementById('clientBookingError');

        function updateFarePreview() {
            if (!adultEl || !childEl) return;
            var a = parseInt(adultEl.value, 10) || 0;
            var c = parseInt(childEl.value, 10) || 0;
            var adultAmt = a * unitFare;
            var childAmt = (c * unitFare) / 2;
            var totalAmt = adultAmt + childAmt;

            document.getElementById('prevAdultCount').textContent = a;
            document.getElementById('prevChildCount').textContent = c;
            document.getElementById('prevAdultAmt').textContent = '\u20B9' + adultAmt.toFixed(2);
            document.getElementById('prevChildAmt').textContent = '\u20B9' + childAmt.toFixed(2);
            document.getElementById('prevTotalAmt').textContent = '\u20B9' + totalAmt.toFixed(2);
        }

        if (adultEl && childEl) {
            adultEl.addEventListener('change', updateFarePreview);
            childEl.addEventListener('change', updateFarePreview);
        }

        if (formEl) {
            formEl.addEventListener('submit', function (ev) {
                var a = parseInt(adultEl.value, 10) || 0;
                var c = parseInt(childEl.value, 10) || 0;
                if (a + c < 1) {
                    ev.preventDefault();
                    errEl.textContent = 'Please select at least 1 passenger (Adult or Child) to continue.';
                    errEl.classList.remove('d-none');
                } else {
                    errEl.classList.add('d-none');
                }
            });
        }
    });
})(jQuery);
</script>

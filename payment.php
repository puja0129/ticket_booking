<?php
include("connect.php");
include("payment_helpers.php");

$user = require_authenticated_user($cn);

if (empty($_SESSION['pending_booking']) || (int)($_SESSION['pending_booking']['user_id'] ?? 0) !== (int)$user['user_id']) {
    include("rheader.php");
    ?>
    <div class="gsrtc-flow">
        <div class="container">
            <div class="gsrtc-card text-center py-5">
                <h4>No Active Booking Session Found</h4>
                <p class="text-muted mb-3">Please select a bus and enter passenger details before proceeding to payment.</p>
                <a href="user_home.php" class="gsrtc-btn-primary">Search Buses</a>
            </div>
        </div>
    </div>
    <?php
    include("footer.php");
    exit;
}

$pending = $_SESSION['pending_booking'];
if (($pending['status'] ?? '') === 'COMPLETED' && !empty($pending['completed_booking_id'])) {
    header('Location: payment_success.php?booking_id=' . (int)$pending['completed_booking_id']);
    exit;
}

// Re-fetch schedule & recalculate authoritative fare server-side
$schedule = fetch_bus_schedule($cn, (int)$pending['tt_id']);
if (!$schedule) {
    unset($_SESSION['pending_booking']);
    include("rheader.php");
    ?>
    <div class="gsrtc-flow">
        <div class="container">
            <div class="gsrtc-card text-center py-5">
                <h4>Selected Bus Schedule Is No Longer Available</h4>
                <p class="text-muted mb-3">Please search again to pick an active bus schedule.</p>
                <a href="user_home.php" class="gsrtc-btn-primary">Search Buses</a>
            </div>
        </div>
    </div>
    <?php
    include("footer.php");
    exit;
}

$adult = (int)$pending['adult'];
$child = (int)$pending['child'];
$fare = calculate_booking_fare((float)$schedule['fair_charge'], $adult, $child);
$_SESSION['pending_booking']['unit_fare'] = $fare['unit_fare'];
$_SESSION['pending_booking']['adult_fair'] = $fare['adult_fair'];
$_SESSION['pending_booking']['child_fair'] = $fare['child_fair'];
$_SESSION['pending_booking']['total_fair'] = $fare['total_fair'];

$payment_error = $_SESSION['payment_error'] ?? null;
$selected_method = $_SESSION['payment_old_method'] ?? 'UPI';
if (!in_array($selected_method, ['UPI', 'Card', 'Net Banking'], true)) {
    $selected_method = 'UPI';
}
unset($_SESSION['payment_error'], $_SESSION['payment_old_method']);

$banks = get_supported_banks();
$checkout_token = (string)$pending['checkout_token'];

include("rheader.php");
?>

<div class="gsrtc-flow">
    <div class="container">
        <div class="gsrtc-hero-bar d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h2><i class="fa fa-credit-card mr-2"></i>Complete Your Bus Ticket Payment</h2>
                <p>Select a simulated payment method below to complete your GSRTC booking.</p>
            </div>
            <span class="demo-badge">DEMO PAYMENT SYSTEM</span>
        </div>

        <div class="demo-payment-banner">
            <div>
                <span class="demo-badge mr-2">Academic Simulation</span>
                <span class="demo-note"><strong>DEMO PAYMENT SYSTEM:</strong> No real money is charged, no external gateway is contacted, and card/CVV numbers are never saved in the database.</span>
            </div>
        </div>

        <div class="booking-stepper">
            <div class="booking-step is-done"><span class="step-num">&#10003;</span> Select Bus</div>
            <div class="booking-step is-done"><span class="step-num">&#10003;</span> Passenger Details</div>
            <div class="booking-step is-active"><span class="step-num">3</span> Demo Payment</div>
            <div class="booking-step"><span class="step-num">4</span> E-Ticket</div>
        </div>

        <?php if (!empty($payment_error)): ?>
            <div class="alert alert-danger mb-4" role="alert">
                <strong>Payment Validation Error:</strong> <?php echo e($payment_error); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Left Column: Payment Methods -->
            <div class="col-lg-7 mb-4">
                <div class="gsrtc-card">
                    <div class="gsrtc-card-title">
                        <span>Choose Simulated Payment Method</span>
                        <span class="small text-muted"><i class="fa fa-shield mr-1"></i>Server-Verified Fare</span>
                    </div>

                    <form action="payment_process.php" method="post" id="demoPaymentForm" novalidate>
                        <input type="hidden" name="checkout_token" value="<?php echo e($checkout_token); ?>">

                        <div class="payment-method-tabs" id="paymentMethodTabs">
                            <label class="pm-tab-label <?php echo $selected_method === 'UPI' ? 'active' : ''; ?>" data-method="UPI">
                                <input type="radio" name="payment_method" value="UPI" <?php echo $selected_method === 'UPI' ? 'checked' : ''; ?>>
                                <span class="pm-icon"><i class="fa fa-mobile"></i></span>
                                <span class="pm-title">UPI Payment</span>
                                <span class="pm-sub">GPay / PhonePe / Paytm (Demo)</span>
                            </label>

                            <label class="pm-tab-label <?php echo $selected_method === 'Card' ? 'active' : ''; ?>" data-method="Card">
                                <input type="radio" name="payment_method" value="Card" <?php echo $selected_method === 'Card' ? 'checked' : ''; ?>>
                                <span class="pm-icon"><i class="fa fa-credit-card"></i></span>
                                <span class="pm-title">Debit / Credit Card</span>
                                <span class="pm-sub">Visa / Mastercard / RuPay (Demo)</span>
                            </label>

                            <label class="pm-tab-label <?php echo $selected_method === 'Net Banking' ? 'active' : ''; ?>" data-method="Net Banking">
                                <input type="radio" name="payment_method" value="Net Banking" <?php echo $selected_method === 'Net Banking' ? 'checked' : ''; ?>>
                                <span class="pm-icon"><i class="fa fa-university"></i></span>
                                <span class="pm-title">Net Banking</span>
                                <span class="pm-sub">Major Indian Banks (Demo)</span>
                            </label>
                        </div>

                        <!-- Panel A: UPI -->
                        <div class="pm-panel <?php echo $selected_method === 'UPI' ? 'active' : ''; ?>" id="panel-UPI">
                            <h5 class="mb-3">Pay via Simulated UPI</h5>
                            <div class="form-group mb-2">
                                <label for="upiIdInput">UPI ID</label>
                                <input type="text" id="upiIdInput" name="upi_id" class="form-control gsrtc-input"
                                       placeholder="e.g., student@okaxis or demo@upi" autocomplete="off">
                                <small class="text-muted d-block mt-1">Format: <code>username@bankhandle</code> (e.g., <code>demo@okaxis</code>). Use <code>fail@upi</code> or the Failure toggle below to test failure.</small>
                                <div>
                                    <button type="button" class="demo-quick-btn" data-fill-upi="student@okaxis">Fill Valid Demo UPI</button>
                                    <button type="button" class="demo-quick-btn" data-fill-upi="fail@upi">Fill Test-Fail UPI</button>
                                </div>
                            </div>
                        </div>

                        <!-- Panel B: Card -->
                        <div class="pm-panel <?php echo $selected_method === 'Card' ? 'active' : ''; ?>" id="panel-Card">
                            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                                <h5 class="mb-0">Pay via Dummy Debit / Credit Card</h5>
                                <button type="button" class="demo-quick-btn mt-0" id="fillDemoCardBtn">Fill Dummy Test Card</button>
                            </div>
                            <div class="form-group">
                                <label for="cardHolderInput">Cardholder Name</label>
                                <input type="text" id="cardHolderInput" name="card_holder" class="form-control gsrtc-input"
                                       placeholder="Name printed on card" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="cardNumberInput">Card Number (16 Digits - Dummy Only)</label>
                                <input type="text" id="cardNumberInput" name="card_number" class="form-control gsrtc-input"
                                       placeholder="4111 1111 1111 1111" maxlength="19" inputmode="numeric" autocomplete="off">
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group mb-md-0">
                                    <label for="cardExpiryInput">Expiry Date (MM/YY)</label>
                                    <input type="text" id="cardExpiryInput" name="card_expiry" class="form-control gsrtc-input"
                                           placeholder="12/28" maxlength="5" autocomplete="off">
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label for="cardCvvInput">CVV (Never Stored)</label>
                                    <input type="password" id="cardCvvInput" name="card_cvv" class="form-control gsrtc-input"
                                           placeholder="123" maxlength="4" inputmode="numeric" autocomplete="off">
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="fa fa-info-circle mr-1"></i>Card numbers and CVVs are validated in memory only and are <strong>never</strong> stored in the database. Card ending in <code>0000</code> simulates a decline.
                            </small>
                        </div>

                        <!-- Panel C: Net Banking -->
                        <div class="pm-panel <?php echo $selected_method === 'Net Banking' ? 'active' : ''; ?>" id="panel-Net Banking">
                            <h5 class="mb-3">Pay via Simulated Net Banking</h5>
                            <div class="form-group mb-2">
                                <label for="bankSelect">Select Your Bank</label>
                                <select id="bankSelect" name="bank_name" class="form-control gsrtc-select payment-native-select">
                                    <option value="">-- Choose a Bank --</option>
                                    <?php foreach ($banks as $bank): ?>
                                        <option value="<?php echo e($bank); ?>"><?php echo e($bank); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted d-block mt-1">Simulated bank authorization step — no bank credentials required.</small>
                            </div>
                        </div>

                        <!-- Demo Outcome Selector -->
                        <div class="demo-sim-box">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <strong class="small text-dark"><i class="fa fa-flask mr-1"></i>Demo Simulation Outcome (For Project Presentation)</strong>
                                <span class="badge badge-warning">Testing Control</span>
                            </div>
                            <div class="demo-sim-options">
                                <label class="demo-sim-chip">
                                    <input type="radio" name="sim_outcome" value="success" checked>
                                    <span class="text-success font-weight-bold">Simulate Payment Success</span>
                                </label>
                                <label class="demo-sim-chip">
                                    <input type="radio" name="sim_outcome" value="fail">
                                    <span class="text-danger font-weight-bold">Simulate Payment Failure</span>
                                </label>
                            </div>
                        </div>

                        <div id="clientPaymentError" class="alert alert-warning d-none mb-3"></div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                            <a href="book_now.php?tt_id=<?php echo (int)$schedule['tt_id']; ?>" class="gsrtc-btn-secondary">
                                <i class="fa fa-arrow-left"></i> Edit Booking
                            </a>
                            <button type="submit" id="payNowBtn" class="gsrtc-btn-primary">
                                <i class="fa fa-lock"></i> Pay &#8377;<?php echo number_format($fare['total_fair'], 2); ?> Now (Demo)
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column: Booking & Fare Summary -->
            <div class="col-lg-5 mb-4">
                <div class="gsrtc-card">
                    <div class="gsrtc-card-title">
                        <span>Booking Summary</span>
                        <span class="bus-type-pill"><?php echo e($schedule['bt_name']); ?></span>
                    </div>

                    <div class="summary-row">
                        <span class="text-muted">Source &rarr; Destination</span>
                        <strong class="text-right"><?php echo e($schedule['route_from_place']); ?> &rarr; <?php echo e($schedule['route_to_place']); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Journey Date</span>
                        <strong><?php echo e($pending['booking_day']); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Bus Schedule</span>
                        <strong class="text-right"><?php echo e($schedule['arrival_time']); ?> &ndash; <?php echo e($schedule['departure_time']); ?> (<?php echo e($schedule['total_hours']); ?>)</strong>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Route Details</span>
                        <span class="text-right small"><?php echo e($schedule['route_description']); ?></span>
                    </div>

                    <div class="mt-3 mb-2 font-weight-bold text-dark" style="font-size: 14px;">Passenger Details</div>
                    <div class="summary-row">
                        <span class="text-muted">Passenger Name</span>
                        <strong><?php echo e($user['user_name']); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Email / Mobile</span>
                        <span class="text-right small"><?php echo e($user['user_email']); ?><br><?php echo e($user['user_mobile']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Tickets</span>
                        <strong><?php echo $adult; ?> Adult, <?php echo $child; ?> Child<?php echo ($pending['single_lady'] === '1') ? ' (Single Lady)' : ''; ?></strong>
                    </div>

                    <div class="mt-3 mb-2 font-weight-bold text-dark" style="font-size: 14px;">Fare Breakdown</div>
                    <div class="summary-row">
                        <span class="text-muted">Adult Fare (<?php echo $adult; ?> &times; &#8377;<?php echo number_format($fare['unit_fare'], 2); ?>)</span>
                        <strong>&#8377;<?php echo number_format($fare['adult_fair'], 2); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Child Fare (<?php echo $child; ?> &times; &#8377;<?php echo number_format($fare['unit_fare'] / 2, 2); ?>)</span>
                        <strong>&#8377;<?php echo number_format($fare['child_fair'], 2); ?></strong>
                    </div>
                    <div class="summary-total">
                        <span>Total Payable Amount</span>
                        <span>&#8377;<?php echo number_format($fare['total_fair'], 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Simulated Payment Processing Overlay -->
<div class="payment-processing-overlay" id="processingOverlay" aria-hidden="true">
    <div class="processing-modal-box">
        <div class="gsrtc-spinner"></div>
        <span class="demo-badge mb-2">DEMO PAYMENT PROCESSING</span>
        <h4 class="mb-2" id="processingTitle">Processing Simulated Payment...</h4>
        <p class="text-muted small mb-0" id="processingSubtitle">
            Verifying your simulated payment request and calculating fare server-side. Please do not close or refresh this page.
        </p>
    </div>
</div>

<?php
include("footer.php");
?>
<script>
(function ($) {
    $(function () {
        if ($.fn.niceSelect) {
            $('.payment-native-select').niceSelect('destroy');
        }

        var form = document.getElementById('demoPaymentForm');
        var errBox = document.getElementById('clientPaymentError');
        var overlay = document.getElementById('processingOverlay');
        var payBtn = document.getElementById('payNowBtn');
        var isSubmitting = false;

        function getActiveMethod() {
            var checked = document.querySelector('input[name="payment_method"]:checked');
            return checked ? checked.value : 'UPI';
        }

        function switchMethod(method) {
            document.querySelectorAll('.pm-tab-label').forEach(function (lbl) {
                lbl.classList.toggle('active', lbl.getAttribute('data-method') === method);
            });
            document.querySelectorAll('.pm-panel').forEach(function (panel) {
                panel.classList.toggle('active', panel.id === 'panel-' + method);
            });
            errBox.classList.add('d-none');
        }

        document.querySelectorAll('input[name="payment_method"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                switchMethod(this.value);
            });
        });

        document.querySelectorAll('[data-fill-upi]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('upiIdInput').value = this.getAttribute('data-fill-upi');
            });
        });

        var fillCardBtn = document.getElementById('fillDemoCardBtn');
        if (fillCardBtn) {
            fillCardBtn.addEventListener('click', function () {
                document.getElementById('cardHolderInput').value = <?php echo json_encode($user['user_name']); ?>;
                document.getElementById('cardNumberInput').value = '4111 1111 1111 1111';
                document.getElementById('cardExpiryInput').value = '12/28';
                document.getElementById('cardCvvInput').value = '123';
            });
        }

        var cardNumInput = document.getElementById('cardNumberInput');
        if (cardNumInput) {
            cardNumInput.addEventListener('input', function () {
                var digits = this.value.replace(/\D/g, '').substring(0, 16);
                this.value = digits.replace(/(.{4})/g, '$1 ').trim();
            });
        }

        var cardExpInput = document.getElementById('cardExpiryInput');
        if (cardExpInput) {
            cardExpInput.addEventListener('input', function () {
                var d = this.value.replace(/\D/g, '').substring(0, 4);
                if (d.length >= 3) {
                    this.value = d.substring(0, 2) + '/' + d.substring(2);
                } else {
                    this.value = d;
                }
            });
        }

        function showError(msg) {
            errBox.textContent = msg;
            errBox.classList.remove('d-none');
        }

        function validateFormClient() {
            var method = getActiveMethod();
            if (method === 'UPI') {
                var upi = (document.getElementById('upiIdInput').value || '').trim();
                if (!/^[a-zA-Z0-9._-]{2,50}@[a-zA-Z]{2,20}$/.test(upi)) {
                    showError('Please enter a valid UPI ID (example: name@okaxis).');
                    return false;
                }
            } else if (method === 'Card') {
                var holder = (document.getElementById('cardHolderInput').value || '').trim();
                var digits = (document.getElementById('cardNumberInput').value || '').replace(/\D/g, '');
                var exp = (document.getElementById('cardExpiryInput').value || '').trim();
                var cvv = (document.getElementById('cardCvvInput').value || '').replace(/\D/g, '');
                if (holder.length < 2) {
                    showError('Please enter the cardholder name.');
                    return false;
                }
                if (digits.length !== 16) {
                    showError('Please enter a 16-digit dummy card number.');
                    return false;
                }
                var expMatch = /^(0[1-9]|1[0-2])\/(\d{2})$/.exec(exp);
                if (!expMatch) {
                    showError('Please enter expiry date in MM/YY format.');
                    return false;
                }
                var expMonth = parseInt(expMatch[1], 10);
                var expYear = 2000 + parseInt(expMatch[2], 10);
                var now = new Date();
                if (expYear < now.getFullYear() || (expYear === now.getFullYear() && expMonth < (now.getMonth() + 1))) {
                    showError('Card expiry date cannot be in the past.');
                    return false;
                }
                if (cvv.length < 3 || cvv.length > 4) {
                    showError('Please enter a valid 3 or 4 digit CVV.');
                    return false;
                }
            } else if (method === 'Net Banking') {
                var bank = document.getElementById('bankSelect').value;
                if (!bank) {
                    showError('Please choose a bank from the Net Banking dropdown.');
                    return false;
                }
            }
            errBox.classList.add('d-none');
            return true;
        }

        if (form) {
            form.addEventListener('submit', function (ev) {
                if (isSubmitting) {
                    ev.preventDefault();
                    return;
                }
                ev.preventDefault();
                if (!validateFormClient()) {
                    return;
                }

                isSubmitting = true;
                payBtn.disabled = true;
                overlay.classList.add('show');
                overlay.setAttribute('aria-hidden', 'false');

                setTimeout(function () {
                    document.getElementById('processingTitle').textContent = 'Finalizing Demo Transaction...';
                }, 550);

                setTimeout(function () {
                    form.submit();
                }, 1150);
            });
        }
    });
})(jQuery);
</script>

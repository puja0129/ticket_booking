<?php
include("connect.php");
include("payment_helpers.php");

ensure_session_started();

if (!empty($_SESSION['r_username'])) {
    include("rheader.php");
    $home_link = "user_home.php";
} else {
    include("vheader.php");
    $home_link = "index.php";
}

$source = trim((string)($_POST['source'] ?? $_GET['source'] ?? '0'));
$destination = trim((string)($_POST['destination'] ?? $_GET['destination'] ?? '0'));
$bt_id = (int)($_POST['bt_id'] ?? $_GET['bt_id'] ?? 0);
$raw_date = trim((string)($_POST['journey_date'] ?? $_GET['journey_date'] ?? ''));
$date_warning = null;

if ($raw_date === '') {
    $journey_date = date('Y-m-d');
} else {
    $dt_chk = DateTimeImmutable::createFromFormat('Y-m-d', $raw_date);
    $is_valid_date = $dt_chk && $dt_chk->format('Y-m-d') === $raw_date;
    if (!$is_valid_date || $raw_date < date('Y-m-d')) {
        $journey_date = date('Y-m-d');
        $date_warning = "Invalid or past journey date is not allowed. Showing schedules for today (" . $journey_date . ").";
    } else {
        $journey_date = $raw_date;
    }
}

$rows = [];
$search_error = null;
$has_valid_places = ($source !== '' && $source !== '0' && $destination !== '' && $destination !== '0');
if ($has_valid_places && strcasecmp($source, $destination) === 0) {
    $search_error = "Source and Destination cannot be the same city (" . $source . "). Please select two different cities.";
    $search_submitted = false;
} else {
    $search_submitted = $has_valid_places;
}

if ($search_submitted) {
    $route_name_guess = $source . '-' . $destination;
    if ($bt_id > 0) {
        $stmt = mysqli_prepare(
            $cn,
            "SELECT t.tt_id, t.bt_id, t.arrival_time, t.departure_time, t.total_hours, t.fair_charge,
                    r.route_name, r.route_from_place, r.route_to_place, r.route_description,
                    b.bt_name
             FROM time_table_master t
             INNER JOIN route_master r ON t.route_id = r.route_id
             INNER JOIN bus_type_master b ON t.bt_id = b.bt_id
             WHERE ((r.route_from_place = ? AND r.route_to_place = ?) OR r.route_name = ?)
               AND t.bt_id = ?
             ORDER BY t.arrival_time ASC"
        );
        mysqli_stmt_bind_param($stmt, "sssi", $source, $destination, $route_name_guess, $bt_id);
    } else {
        $stmt = mysqli_prepare(
            $cn,
            "SELECT t.tt_id, t.bt_id, t.arrival_time, t.departure_time, t.total_hours, t.fair_charge,
                    r.route_name, r.route_from_place, r.route_to_place, r.route_description,
                    b.bt_name
             FROM time_table_master t
             INNER JOIN route_master r ON t.route_id = r.route_id
             INNER JOIN bus_type_master b ON t.bt_id = b.bt_id
             WHERE ((r.route_from_place = ? AND r.route_to_place = ?) OR r.route_name = ?)
             ORDER BY t.arrival_time ASC"
        );
        mysqli_stmt_bind_param($stmt, "sss", $source, $destination, $route_name_guess);
    }

    if ($stmt) {
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($res)) {
            $rows[] = $row;
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<section class="gsrtc-page-banner">
    <div class="container d-flex justify-content-between align-items-center flex-wrap" style="gap: 14px;">
        <div>
            <h1><i class="fa-solid fa-bus mr-2"></i>Available Bus Schedules</h1>
            <p>
                <?php if ($search_submitted): ?>
                    Route: <strong><?php echo e($source); ?></strong> &rarr; <strong><?php echo e($destination); ?></strong>
                    &bull; Journey Date: <strong><?php echo e($journey_date); ?></strong>
                    &bull; <?php echo count($rows); ?> bus(es) available
                <?php else: ?>
                    Select a source and destination on the home page to view available buses.
                <?php endif; ?>
            </p>
        </div>
        <a href="<?php echo e($home_link); ?>" class="gsrtc-btn gsrtc-btn-cyan">
            <i class="fa-solid fa-magnifying-glass"></i> Modify Search
        </a>
    </div>
</section>

<div class="gsrtc-flow">
    <div class="container">
        <div class="booking-stepper">
            <div class="booking-step is-active"><span class="step-num">1</span> Select Bus</div>
            <div class="booking-step"><span class="step-num">2</span> Passenger Details</div>
            <div class="booking-step"><span class="step-num">3</span> Demo Payment</div>
            <div class="booking-step"><span class="step-num">4</span> E-Ticket</div>
        </div>

        <?php if (!empty($date_warning)): ?>
            <div class="alert alert-warning mb-4" role="alert">
                <i class="fa-solid fa-calendar-xmark mr-1"></i> <?php echo e($date_warning); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($search_error)): ?>
            <div class="gsrtc-surface-card text-center py-5">
                <i class="fa-solid fa-triangle-exclamation fa-2x text-warning mb-3"></i>
                <h4>Invalid Route Selection</h4>
                <p class="text-muted mb-4"><?php echo e($search_error); ?></p>
                <a href="<?php echo e($home_link); ?>" class="gsrtc-btn gsrtc-btn-navy">Choose Different Cities</a>
            </div>
        <?php elseif (!$search_submitted): ?>
            <div class="gsrtc-surface-card text-center py-5">
                <i class="fa-solid fa-route fa-2x text-primary mb-3"></i>
                <h4>Please Select Both Source and Destination</h4>
                <p class="text-muted mb-3">Return to the home page to pick your departure city, destination, and travel date.</p>
                <a href="<?php echo e($home_link); ?>" class="gsrtc-btn gsrtc-btn-navy">Search Buses</a>
            </div>
        <?php elseif (empty($rows)): ?>
            <div class="gsrtc-surface-card text-center py-5">
                <i class="fa-solid fa-bus-simple fa-2x text-muted mb-3"></i>
                <h4>No Buses Found for This Selection</h4>
                <p class="text-muted mb-4">
                    No schedules matched <strong><?php echo e($source); ?> &rarr; <?php echo e($destination); ?></strong><?php echo $bt_id > 0 ? ' for the selected bus type' : ''; ?>.
                    Try choosing <strong>All Bus Types</strong> or inspect the complete timetable.
                </p>
                <div class="d-flex justify-content-center flex-wrap" style="gap: 10px;">
                    <a href="<?php echo e($home_link); ?>" class="gsrtc-btn gsrtc-btn-navy">Search Again</a>
                    <a href="<?php echo !empty($_SESSION['r_username']) ? 'r_time_table.php' : 'v_time_table.php'; ?>" class="gsrtc-btn gsrtc-btn-light">View Full Time-Table</a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <div class="bus-result-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-4 mb-3 mb-md-0">
                            <span class="bus-type-pill"><i class="fa-solid fa-bus mr-1"></i><?php echo e($row['bt_name']); ?></span>
                            <h5 class="mt-2 mb-1"><?php echo e($row['route_name']); ?></h5>
                            <div class="small text-muted">Schedule #<?php echo e($row['tt_id']); ?></div>
                        </div>

                        <div class="col-lg-6 col-md-5 mb-3 mb-md-0">
                            <div class="d-flex justify-content-between align-items-center p-2 rounded mb-2" style="background: #f8fafc; border: 1px solid #eef2f7;">
                                <div>
                                    <div class="ticket-field-label">Boarding / Arrival</div>
                                    <div class="ticket-field-value" style="font-size: 17px;"><?php echo e($row['arrival_time']); ?></div>
                                </div>
                                <div class="text-center px-2">
                                    <div class="small font-weight-bold text-primary"><?php echo e($row['total_hours']); ?> hrs</div>
                                    <div style="height: 2px; width: 64px; background: #cbd5e1; margin: 4px auto;"></div>
                                    <div class="small text-muted" style="font-size: 11px;">Direct Route</div>
                                </div>
                                <div class="text-right">
                                    <div class="ticket-field-label">Drop / Departure</div>
                                    <div class="ticket-field-value" style="font-size: 17px;"><?php echo e($row['departure_time']); ?></div>
                                </div>
                            </div>
                            <div class="small text-muted">
                                <i class="fa-solid fa-map-signs mr-1 text-info"></i><strong>Stops:</strong> <?php echo e($row['route_description']); ?>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-3 text-md-right">
                            <div class="ticket-field-label">Adult Fare (Child 50%)</div>
                            <div class="fare-tag mb-2">&#8377;<?php echo e($row['fair_charge']); ?></div>
                            <form action="book_now.php" method="post" class="d-inline">
                                <input type="hidden" name="tt_id" value="<?php echo (int)$row['tt_id']; ?>">
                                <input type="hidden" name="journey_date" value="<?php echo e($journey_date); ?>">
                                <button type="submit" class="gsrtc-btn gsrtc-btn-navy" name="save">
                                    Book Now <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
include("footer.php");
?>

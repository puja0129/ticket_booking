<?php
$sources = [];
$res_src = mysqli_query($cn, "SELECT DISTINCT route_from_place FROM route_master ORDER BY route_from_place ASC");
if ($res_src) {
    while ($r = mysqli_fetch_assoc($res_src)) {
        $sources[] = $r['route_from_place'];
    }
}

$destinations = [];
$res_dst = mysqli_query($cn, "SELECT DISTINCT route_to_place FROM route_master ORDER BY route_to_place ASC");
if ($res_dst) {
    while ($r = mysqli_fetch_assoc($res_dst)) {
        $destinations[] = $r['route_to_place'];
    }
}

$bus_types = [];
$res_bt = mysqli_query($cn, "SELECT bt_id, bt_name, bt_description FROM bus_type_master ORDER BY bt_id ASC");
if ($res_bt) {
    while ($r = mysqli_fetch_assoc($res_bt)) {
        $bus_types[] = $r;
    }
}

$route_count = 0;
$res_rc = mysqli_query($cn, "SELECT COUNT(*) AS cnt FROM route_master");
if ($res_rc && ($row_rc = mysqli_fetch_assoc($res_rc))) {
    $route_count = (int)$row_rc['cnt'];
}

$schedule_count = 0;
$res_sc = mysqli_query($cn, "SELECT COUNT(*) AS cnt FROM time_table_master");
if ($res_sc && ($row_sc = mysqli_fetch_assoc($res_sc))) {
    $schedule_count = (int)$row_sc['cnt'];
}
?>

<!-- Hero + Floating Search Card -->
<section class="gsrtc-hero-wrapper">
    <div id="gsrtcHeroCarousel" class="carousel slide gsrtc-hero-carousel" data-ride="carousel" data-interval="5000">
        <ol class="carousel-indicators">
            <li data-target="#gsrtcHeroCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#gsrtcHeroCarousel" data-slide-to="1"></li>
            <li data-target="#gsrtcHeroCarousel" data-slide-to="2"></li>
        </ol>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/img2.jpg" class="gsrtc-hero-slide-img" alt="GSRTC Rajkot Bus Port Evening View">
            </div>
            <div class="carousel-item">
                <img src="images/img4.jpg" class="gsrtc-hero-slide-img" alt="GSRTC Modern Bus Terminal">
            </div>
            <div class="carousel-item">
                <img src="images/img3.jpg" class="gsrtc-hero-slide-img" alt="GSRTC Bus Fleet Bay">
            </div>
        </div>

        <div class="gsrtc-hero-overlay">
            <div class="container">
                <div class="gsrtc-hero-content">
                    <div class="gsrtc-hero-eyebrow">
                        <i class="fa-solid fa-bus"></i>
                        <?php if (!empty($is_registered_home) && !empty($logged_user_name)): ?>
                            Welcome back, <?php echo htmlspecialchars($logged_user_name, ENT_QUOTES, 'UTF-8'); ?>
                        <?php else: ?>
                            Gujarat State Road Transport Corporation
                        <?php endif; ?>
                    </div>
                    <h1 class="gsrtc-hero-title">
                        Travel Across Gujarat with <span>Comfort &amp; Confidence</span>
                    </h1>
                    <p class="gsrtc-hero-subtitle">
                        Explore <?php echo $route_count; ?> active routes and <?php echo $schedule_count; ?> scheduled bus services across Local, Express, Volvo, Sleeper Coach, and Luxury coaches.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="gsrtc-search-dock">
        <div class="container">
            <div class="gsrtc-search-card">
                <div class="gsrtc-search-head">
                    <h2><i class="fa-solid fa-magnifying-glass text-primary"></i> Find &amp; Book Your Bus</h2>
                    <span class="gsrtc-search-tag"><i class="fa-solid fa-shield-halved mr-1"></i> Official Timetable &amp; Instant E-Ticket</span>
                </div>

                <form action="book.php" method="post" id="homeBusSearchForm" novalidate>
                    <div class="row align-items-end">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <label class="gsrtc-field-label" for="homeSource">From (Source) <span class="text-danger">*</span></label>
                            <div class="gsrtc-input-wrap">
                                <i class="fa-solid fa-location-dot gsrtc-input-icon"></i>
                                <select name="source" id="homeSource" class="gsrtc-control gsrtc-control-icon" required>
                                    <option value="0">Select Source</option>
                                    <?php foreach ($sources as $src): ?>
                                        <option value="<?php echo htmlspecialchars($src, ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php echo htmlspecialchars($src, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <label class="gsrtc-field-label" for="homeDestination">To (Destination) <span class="text-danger">*</span></label>
                            <div class="gsrtc-input-wrap">
                                <i class="fa-solid fa-map-pin gsrtc-input-icon"></i>
                                <select name="destination" id="homeDestination" class="gsrtc-control gsrtc-control-icon" required>
                                    <option value="0">Select Destination</option>
                                    <?php foreach ($destinations as $dst): ?>
                                        <option value="<?php echo htmlspecialchars($dst, ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php echo htmlspecialchars($dst, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <label class="gsrtc-field-label" for="homeJourneyDate">Journey Date <span class="text-danger">*</span></label>
                            <div class="gsrtc-input-wrap">
                                <i class="fa-regular fa-calendar gsrtc-input-icon"></i>
                                <input type="date" name="journey_date" id="homeJourneyDate"
                                       class="gsrtc-control gsrtc-control-icon"
                                       value="<?php echo date('Y-m-d'); ?>"
                                       min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <label class="gsrtc-field-label" for="homeBusType">Bus Type</label>
                            <div class="gsrtc-input-wrap">
                                <i class="fa-solid fa-bus-simple gsrtc-input-icon"></i>
                                <select name="bt_id" id="homeBusType" class="gsrtc-control gsrtc-control-icon">
                                    <option value="0">All Bus Types</option>
                                    <?php foreach ($bus_types as $bt): ?>
                                        <option value="<?php echo (int)$bt['bt_id']; ?>">
                                            <?php echo htmlspecialchars($bt['bt_name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-12">
                            <button type="submit" class="gsrtc-btn gsrtc-btn-navy btn-block" style="height: 46px;">
                                <i class="fa-solid fa-magnifying-glass"></i> Search Bus
                            </button>
                        </div>
                    </div>
                    <div id="homeSearchError" class="alert alert-warning mt-3 mb-0 py-2 small d-none" role="alert"></div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Booking Process Section -->
<section class="gsrtc-section">
    <div class="container">
        <div class="gsrtc-section-heading">
            <span class="gsrtc-section-kicker">Simple Booking Flow</span>
            <h2>Book Your Ticket in 4 Easy Steps</h2>
            <p>From checking available routes to printing your e-ticket, everything stays clear and fast.</p>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="step-process-card">
                    <div class="step-process-num">01</div>
                    <h5 class="mb-2">Search Your Route</h5>
                    <p class="small text-muted mb-0">Pick your source, destination, journey date, and preferred GSRTC bus type.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="step-process-card">
                    <div class="step-process-num">02</div>
                    <h5 class="mb-2">Compare Timings &amp; Fares</h5>
                    <p class="small text-muted mb-0">Review arrival and departure schedules, route stops, travel duration, and seat fares.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="step-process-card">
                    <div class="step-process-num">03</div>
                    <h5 class="mb-2">Enter Passenger Details</h5>
                    <p class="small text-muted mb-0">Select adult and child passengers (50% child fare) and single lady priority if needed.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="step-process-card">
                    <div class="step-process-num">04</div>
                    <h5 class="mb-2">Demo Pay &amp; Print Ticket</h5>
                    <p class="small text-muted mb-0">Complete the simulated payment via UPI, Card, or Net Banking and print your e-ticket.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Real Bus Fleet Types from bus_type_master -->
<section class="gsrtc-section pt-0">
    <div class="container">
        <div class="gsrtc-section-heading">
            <span class="gsrtc-section-kicker">Our Fleet Categories</span>
            <h2>Travel Classes Available on GSRTC</h2>
            <p>Live service categories configured in our bus booking portal for comfortable regional and intercity travel.</p>
        </div>

        <div class="row">
            <?php foreach ($bus_types as $bt): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="fleet-type-card">
                        <div class="fleet-icon-box">
                            <i class="fa-solid fa-bus"></i>
                        </div>
                        <h5 class="mb-2"><?php echo htmlspecialchars($bt['bt_name'], ENT_QUOTES, 'UTF-8'); ?></h5>
                        <p class="small text-muted mb-3 flex-grow-1">
                            <?php echo htmlspecialchars(ucfirst(trim((string)$bt['bt_description'])), ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                        <a href="<?php echo (!empty($is_registered_home) ? 'r_time_table.php' : 'v_time_table.php') . '?bt_id=' . (int)$bt['bt_id']; ?>"
                           class="small font-weight-bold text-primary">
                            Check Schedules <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Quick Shortcuts & Bus Pass Services -->
<section class="gsrtc-section pt-0">
    <div class="container">
        <div class="shortcut-strip">
            <div class="row align-items-center">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <span class="demo-badge mb-2" style="background: rgba(50, 202, 235, 0.2); color: #9be8fa;">Quick Access</span>
                    <h3 class="mb-2">Essential Services &amp; Bus Pass Forms</h3>
                    <p class="small mb-0" style="color: rgba(255,255,255,0.82);">
                        Quickly inspect daily timetables, explore GSRTC coach photos, or download official Student &amp; Passenger Pass application PDFs.
                    </p>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="<?php echo !empty($is_registered_home) ? 'r_time_table.php' : 'v_time_table.php'; ?>" class="shortcut-tile">
                                <i class="fa-solid fa-clock"></i>
                                <div>
                                    <div class="font-weight-bold">Bus Time-Table</div>
                                    <div class="small" style="opacity: 0.8;">View all <?php echo $schedule_count; ?> scheduled trips</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="Student-Pass-Form.pdf" download class="shortcut-tile">
                                <i class="fa-solid fa-graduation-cap"></i>
                                <div>
                                    <div class="font-weight-bold">Student Bus Pass Form</div>
                                    <div class="small" style="opacity: 0.8;">Download PDF application</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 mb-3 mb-md-0">
                            <a href="Passenger-Pass-Application-Form.pdf" download class="shortcut-tile">
                                <i class="fa-solid fa-id-card"></i>
                                <div>
                                    <div class="font-weight-bold">Passenger Pass Form</div>
                                    <div class="small" style="opacity: 0.8;">Download PDF application</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($is_registered_home)): ?>
                                <a href="my_booking.php" class="shortcut-tile">
                                    <i class="fa-solid fa-ticket"></i>
                                    <div>
                                        <div class="font-weight-bold">My Booking History</div>
                                        <div class="small" style="opacity: 0.8;">View &amp; print confirmed tickets</div>
                                    </div>
                                </a>
                            <?php else: ?>
                                <a href="v_photogallery.php" class="shortcut-tile">
                                    <i class="fa-solid fa-images"></i>
                                    <div>
                                        <div class="font-weight-bold">GSRTC Fleet Gallery</div>
                                        <div class="small" style="opacity: 0.8;">Browse coach &amp; seating photos</div>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchForm = document.getElementById('homeBusSearchForm');
    var srcEl = document.getElementById('homeSource');
    var dstEl = document.getElementById('homeDestination');
    var dateEl = document.getElementById('homeJourneyDate');
    var errEl = document.getElementById('homeSearchError');
    if (!searchForm || !srcEl || !dstEl || !dateEl) return;

    function showSearchError(msg, focusEl) {
        if (errEl) {
            errEl.textContent = msg;
            errEl.classList.remove('d-none');
        }
        if (typeof window.gsrtcToast === 'function') {
            window.gsrtcToast(msg, 'warning', 'Search Validation');
        }
        if (focusEl) focusEl.focus();
    }

    searchForm.addEventListener('submit', function (e) {
        [srcEl, dstEl, dateEl].forEach(function (el) { el.classList.remove('is-invalid'); });
        if (errEl) errEl.classList.add('d-none');

        var src = srcEl.value.trim();
        var dst = dstEl.value.trim();
        var jDate = dateEl.value.trim();
        var today = dateEl.getAttribute('min') || '';

        if (!src || src === '0') {
            e.preventDefault();
            srcEl.classList.add('is-invalid');
            showSearchError('Please select a Source (From) city.', srcEl);
            return;
        }
        if (!dst || dst === '0') {
            e.preventDefault();
            dstEl.classList.add('is-invalid');
            showSearchError('Please select a Destination (To) city.', dstEl);
            return;
        }
        if (src.toLowerCase() === dst.toLowerCase()) {
            e.preventDefault();
            dstEl.classList.add('is-invalid');
            showSearchError('Source and Destination cannot be the same city.', dstEl);
            return;
        }
        if (!jDate || (today && jDate < today)) {
            e.preventDefault();
            dateEl.classList.add('is-invalid');
            showSearchError('Please choose today or a future Journey Date.', dateEl);
        }
    });
});
</script>

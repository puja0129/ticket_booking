<?php
$selected_bt_id = isset($_GET['bt_id']) ? (int)$_GET['bt_id'] : 0;
$requested_category = trim((string)($_GET['category'] ?? ''));
$selected_bt_name = '';
$has_category_filter = false;

if ($selected_bt_id > 0) {
    $has_category_filter = true;
    $stmt_bt = mysqli_prepare($cn, "SELECT bt_id, bt_name FROM bus_type_master WHERE bt_id = ? LIMIT 1");
    if ($stmt_bt) {
        mysqli_stmt_bind_param($stmt_bt, 'i', $selected_bt_id);
        mysqli_stmt_execute($stmt_bt);
        $res_bt = mysqli_stmt_get_result($stmt_bt);
        if ($res_bt && ($bt_row = mysqli_fetch_assoc($res_bt))) {
            $selected_bt_name = trim((string)$bt_row['bt_name']);
        }
        mysqli_stmt_close($stmt_bt);
    }
} elseif ($requested_category !== '') {
    $has_category_filter = true;
    $stmt_bt = mysqli_prepare($cn, "SELECT bt_id, bt_name FROM bus_type_master WHERE LOWER(TRIM(bt_name)) = LOWER(?) LIMIT 1");
    if ($stmt_bt) {
        mysqli_stmt_bind_param($stmt_bt, 's', $requested_category);
        mysqli_stmt_execute($stmt_bt);
        $res_bt = mysqli_stmt_get_result($stmt_bt);
        if ($res_bt && ($bt_row = mysqli_fetch_assoc($res_bt))) {
            $selected_bt_id = (int)$bt_row['bt_id'];
            $selected_bt_name = trim((string)$bt_row['bt_name']);
        }
        mysqli_stmt_close($stmt_bt);
    }
}

$schedules = [];
$base_query = "SELECT t.tt_id, t.arrival_time, t.departure_time, t.total_hours, t.fair_charge,
                      r.route_name, r.route_description,
                      b.bt_name,
                      d.dm_name
               FROM time_table_master t
               LEFT JOIN route_master r ON t.route_id = r.route_id
               LEFT JOIN bus_type_master b ON t.bt_id = b.bt_id
               LEFT JOIN depo_manager d ON t.dm_id = d.dm_id";

if ($has_category_filter) {
    if ($selected_bt_id > 0) {
        $stmt = mysqli_prepare($cn, $base_query . " WHERE t.bt_id = ? ORDER BY t.tt_id ASC");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'i', $selected_bt_id);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            if ($res) {
                while ($r = mysqli_fetch_assoc($res)) {
                    $schedules[] = $r;
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
} else {
    $res = mysqli_query($cn, $base_query . " ORDER BY t.tt_id ASC");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $schedules[] = $r;
        }
    }
}

$timetable_reset_url = basename($_SERVER['PHP_SELF'] ?? 'v_time_table.php');
?>

<section class="gsrtc-page-banner">
    <div class="container d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
        <div>
            <h1>
                <i class="fa-solid fa-clock mr-2"></i>Bus Time-Table<?php if ($selected_bt_name !== ''): ?> &mdash; <?php echo htmlspecialchars($selected_bt_name, ENT_QUOTES, 'UTF-8'); ?><?php endif; ?>
            </h1>
            <p>
                <?php if ($selected_bt_name !== ''): ?>
                    Showing scheduled <strong><?php echo htmlspecialchars($selected_bt_name, ENT_QUOTES, 'UTF-8'); ?></strong> routes, departure/arrival timings, and fares.
                <?php else: ?>
                    Browse all active GSRTC routes, bus categories, departure/arrival timings, and fares.
                <?php endif; ?>
            </p>
        </div>
        <span class="demo-badge" style="background: rgba(50, 202, 235, 0.22); color: #9be8fa; font-size: 12px; padding: 6px 14px;">
            <?php echo count($schedules); ?> Scheduled Trips
        </span>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card">
            <div class="row align-items-center mb-3">
                <div class="col-md-6 mb-2 mb-md-0 d-flex align-items-center flex-wrap" style="gap: 10px;">
                    <h4 class="mb-0" style="color: var(--gsrtc-navy);">
                        <?php echo $selected_bt_name !== '' ? htmlspecialchars($selected_bt_name, ENT_QUOTES, 'UTF-8') . ' Routes' : 'Scheduled Routes'; ?>
                    </h4>
                    <?php if ($has_category_filter): ?>
                        <span class="bus-type-pill">
                            Category: <?php echo htmlspecialchars($selected_bt_name !== '' ? $selected_bt_name : ($requested_category !== '' ? $requested_category : 'Selected'), ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <a href="<?php echo htmlspecialchars($timetable_reset_url, ENT_QUOTES, 'UTF-8'); ?>" class="small font-weight-bold text-primary">
                            Show All Categories
                        </a>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <div class="gsrtc-input-wrap">
                        <i class="fa-solid fa-magnifying-glass gsrtc-input-icon"></i>
                        <input type="text" id="timetableSearch" class="gsrtc-control gsrtc-control-icon"
                               placeholder="<?php echo $selected_bt_name !== '' ? 'Search within ' . htmlspecialchars($selected_bt_name, ENT_QUOTES, 'UTF-8') . ' routes...' : 'Filter by route, bus type, or depo manager...'; ?>">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table gsrtc-table table-hover" id="timetableTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Route</th>
                            <th>Bus Type</th>
                            <th>Depo Manager</th>
                            <th>Arrival</th>
                            <th>Departure</th>
                            <th>Duration</th>
                            <th>Fare</th>
                            <th>Book</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedules as $row): ?>
                            <tr class="gsrtc-timetable-row">
                                <td><strong>#<?php echo (int)$row['tt_id']; ?></strong></td>
                                <td>
                                    <strong><?php echo htmlspecialchars((string)($row['route_name'] ?? 'Route'), ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <?php if (!empty($row['route_description'])): ?>
                                        <div class="small text-muted" style="max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                             title="<?php echo htmlspecialchars((string)$row['route_description'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php echo htmlspecialchars((string)$row['route_description'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><span class="bus-type-pill"><?php echo htmlspecialchars((string)($row['bt_name'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td><?php echo htmlspecialchars((string)($row['dm_name'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$row['arrival_time'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$row['departure_time'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$row['total_hours'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><strong>&#8377;<?php echo htmlspecialchars((string)$row['fair_charge'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td>
                                    <form action="book_now.php" method="post" class="m-0">
                                        <input type="hidden" name="tt_id" value="<?php echo (int)$row['tt_id']; ?>">
                                        <button type="submit" class="gsrtc-btn gsrtc-btn-navy py-1 px-3" style="font-size: 12.5px; white-space: nowrap;">
                                            Book
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="timetableNoMatch" style="<?php echo empty($schedules) ? '' : 'display: none;'; ?>">
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fa-solid fa-magnifying-glass mr-2"></i>No scheduled routes match your filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('timetableSearch');
    var table = document.getElementById('timetableTable');
    var emptyRow = document.getElementById('timetableNoMatch');
    if (input && table) {
        input.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            var rows = table.querySelectorAll('tbody tr.gsrtc-timetable-row');
            var visibleCount = 0;
            rows.forEach(function (tr) {
                var matched = tr.textContent.toLowerCase().indexOf(q) !== -1;
                tr.style.display = matched ? '' : 'none';
                if (matched) {
                    visibleCount++;
                }
            });
            if (emptyRow) {
                emptyRow.style.display = visibleCount === 0 ? '' : 'none';
            }
        });
    }
});
</script>

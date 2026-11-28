<?php
$schedules = [];
$q = "SELECT t.tt_id, t.arrival_time, t.departure_time, t.total_hours, t.fair_charge,
             r.route_name, r.route_description,
             b.bt_name,
             d.dm_name
      FROM time_table_master t
      LEFT JOIN route_master r ON t.route_id = r.route_id
      LEFT JOIN bus_type_master b ON t.bt_id = b.bt_id
      LEFT JOIN depo_manager d ON t.dm_id = d.dm_id
      ORDER BY t.tt_id ASC";
$res = mysqli_query($cn, $q);
if ($res) {
    while ($r = mysqli_fetch_assoc($res)) {
        $schedules[] = $r;
    }
}
?>

<section class="gsrtc-page-banner">
    <div class="container d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
        <div>
            <h1><i class="fa-solid fa-clock mr-2"></i>Bus Time-Table</h1>
            <p>Browse all active GSRTC routes, bus categories, departure/arrival timings, and fares.</p>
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
                <div class="col-md-6 mb-2 mb-md-0">
                    <h4 class="mb-0" style="color: var(--gsrtc-navy);">Scheduled Routes</h4>
                </div>
                <div class="col-md-6">
                    <div class="gsrtc-input-wrap">
                        <i class="fa-solid fa-magnifying-glass gsrtc-input-icon"></i>
                        <input type="text" id="timetableSearch" class="gsrtc-control gsrtc-control-icon"
                               placeholder="Filter by route, bus type, or depo manager...">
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

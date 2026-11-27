<?php
$admin_page_title = "Time-Table Schedules";
$admin_active = "timetable";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Time-Table', 'url' => '']
];
include("admin_header.php");

$q = "SELECT t.*, r.route_name, b.bt_name, d.dm_name
      FROM time_table_master t
      LEFT JOIN route_master r ON t.route_id = r.route_id
      LEFT JOIN bus_type_master b ON t.bt_id = b.bt_id
      LEFT JOIN depo_manager d ON t.dm_id = d.dm_id
      ORDER BY t.tt_id ASC";
$res = mysqli_query($cn, $q);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Time-Table Schedules</h1>
        <p class="admin-page-subtitle">Manage all scheduled bus trips, timings, and fares.</p>
    </div>
    <a href="time_table_master.php" class="adm-btn adm-btn-navy"><i class="fa-solid fa-plus"></i> Add Time-Table</a>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-clock mr-2"></i>All Schedules</h2>
        <input type="text" id="ttFilterInput" class="admin-control" style="max-width: 280px; padding: 7px 12px;" placeholder="Filter schedules...">
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table" id="ttTable">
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
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><strong>#<?php echo (int)$row['tt_id']; ?></strong></td>
                            <td><strong><?php echo e($row['route_name'] ?? '-'); ?></strong></td>
                            <td><span class="adm-pill adm-pill-cyan"><?php echo e($row['bt_name'] ?? '-'); ?></span></td>
                            <td><?php echo e($row['dm_name'] ?? '-'); ?></td>
                            <td><?php echo e($row['arrival_time']); ?></td>
                            <td><?php echo e($row['departure_time']); ?></td>
                            <td><?php echo e($row['total_hours']); ?></td>
                            <td><strong>&#8377;<?php echo e($row['fair_charge']); ?></strong></td>
                            <td>
                                <div class="d-flex align-items-center" style="gap: 8px;">
                                    <a href="time_table_edit_data.php?tt_id=<?php echo (int)$row['tt_id']; ?>" class="adm-btn adm-btn-edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <form action="time_table_delete_data.php" method="post" class="m-0"
                                          data-confirm="Delete schedule #<?php echo (int)$row['tt_id']; ?> (<?php echo e($row['route_name'] ?? 'Schedule'); ?>)?"
                                          data-confirm-title="Delete Time-Table">
                                        <?php echo csrf_input_field(); ?>
                                        <input type="hidden" name="tt_id" value="<?php echo (int)$row['tt_id']; ?>">
                                        <button type="submit" class="adm-btn adm-btn-danger">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No schedules configured yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('ttFilterInput');
    var tbl = document.getElementById('ttTable');
    if (inp && tbl) {
        inp.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            tbl.querySelectorAll('tbody tr').forEach(function (tr) {
                tr.style.display = tr.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
            });
        });
    }
});
</script>

<?php include("admin_footer.php"); ?>

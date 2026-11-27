<?php
include("dheader.php");
include("connect.php");
require_once("auth_helpers.php");

$q = "SELECT t.*, r.route_name, b.bt_name, d.dm_name
      FROM time_table_master t
      LEFT JOIN route_master r ON t.route_id = r.route_id
      LEFT JOIN bus_type_master b ON t.bt_id = b.bt_id
      LEFT JOIN depo_manager d ON t.dm_id = d.dm_id
      ORDER BY t.tt_id ASC";
$res = mysqli_query($cn, $q);
?>

<section class="gsrtc-page-banner">
    <div class="container d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
        <div>
            <h1><i class="fa-solid fa-clock mr-2"></i>Time-Table Schedules</h1>
            <p>View, edit, or delete bus schedules for your depot operations.</p>
        </div>
        <a href="d_time_table_master.php" class="gsrtc-btn gsrtc-btn-cyan"><i class="fa-solid fa-plus"></i> Add Time-Table</a>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card">
            <div class="table-responsive">
                <table class="table gsrtc-table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Route</th>
                            <th>Bus Type</th>
                            <th>Depo Manager</th>
                            <th>Arrival</th>
                            <th>Departure</th>
                            <th>Total Hours</th>
                            <th>Fare</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($res && ($row = mysqli_fetch_assoc($res))): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$row['tt_id']; ?></strong></td>
                                <td><strong><?php echo e($row['route_name'] ?? '-'); ?></strong></td>
                                <td><span class="bus-type-pill"><?php echo e($row['bt_name'] ?? '-'); ?></span></td>
                                <td><?php echo e($row['dm_name'] ?? '-'); ?></td>
                                <td><?php echo e($row['arrival_time']); ?></td>
                                <td><?php echo e($row['departure_time']); ?></td>
                                <td><?php echo e($row['total_hours']); ?></td>
                                <td><strong>&#8377;<?php echo e($row['fair_charge']); ?></strong></td>
                                <td>
                                    <div class="action-btn-group">
                                        <a href="d_time_table_edit_data.php?tt_id=<?php echo (int)$row['tt_id']; ?>" class="btn-table-edit">
                                            <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <form action="d_time_time_table_delete_data.php" method="post" class="d-inline m-0"
                                              data-confirm="Delete schedule #<?php echo (int)$row['tt_id']; ?> (<?php echo e($row['route_name'] ?? 'Schedule'); ?>)?"
                                              data-confirm-title="Delete Schedule">
                                            <?php echo csrf_input_field(); ?>
                                            <input type="hidden" name="tt_id" value="<?php echo (int)$row['tt_id']; ?>">
                                            <button type="submit" class="btn-table-delete border-0">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

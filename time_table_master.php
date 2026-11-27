<?php
$admin_page_title = "Add Bus Time-Table";
$admin_active = "add_timetable";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Time-Table', 'url' => 'view_time_table_detail.php'],
    ['label' => 'Add Schedule', 'url' => '']
];
include("admin_header.php");

$routes = mysqli_query($cn, "SELECT * FROM route_master ORDER BY route_name ASC");
$bus_types = mysqli_query($cn, "SELECT * FROM bus_type_master ORDER BY bt_id ASC");
$dms = mysqli_query($cn, "SELECT * FROM depo_manager ORDER BY dm_name ASC");
$flash = consume_form_flash('tt_add');
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Add Bus Time-Table</h1>
        <p class="admin-page-subtitle">Assign a bus category, route, depot manager, timings, and ticket fare.</p>
    </div>
    <a href="view_time_table_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-list"></i> View Time-Table</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-clock mr-2"></i>Schedule Configuration</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!empty($flash['summary'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
            </div>
        <?php endif; ?>

        <form action="time_table_master_code.php" method="post" class="admin-validate">
            <?php echo csrf_input_field(); ?>
            <div class="row">
                <div class="col-md-12 form-group mb-3">
                    <label class="admin-field-label" for="ttRoute">Route <span class="text-danger">*</span></label>
                    <select id="ttRoute" name="route_id" class="admin-control <?php echo field_error($flash, 'route_id') ? 'is-invalid' : ''; ?>" required>
                        <option value="0">Select Route</option>
                        <?php $selRoute = (int)old_field($flash, 'route_id', '0'); ?>
                        <?php while ($routes && ($row = mysqli_fetch_assoc($routes))): ?>
                            <option value="<?php echo (int)$row['route_id']; ?>" <?php echo $selRoute === (int)$row['route_id'] ? 'selected' : ''; ?>>
                                <?php echo e($row['route_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_id')); ?></div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="ttBusType">Bus Type <span class="text-danger">*</span></label>
                    <select id="ttBusType" name="bt_id" class="admin-control <?php echo field_error($flash, 'bt_id') ? 'is-invalid' : ''; ?>" required>
                        <option value="0">Select Bus Type</option>
                        <?php $selBt = (int)old_field($flash, 'bt_id', '0'); ?>
                        <?php while ($bus_types && ($row = mysqli_fetch_assoc($bus_types))): ?>
                            <option value="<?php echo (int)$row['bt_id']; ?>" <?php echo $selBt === (int)$row['bt_id'] ? 'selected' : ''; ?>>
                                <?php echo e($row['bt_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'bt_id')); ?></div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="ttDm">Depo Manager <span class="text-danger">*</span></label>
                    <select id="ttDm" name="dm_id" class="admin-control <?php echo field_error($flash, 'dm_id') ? 'is-invalid' : ''; ?>" required>
                        <option value="0">Select Depo Manager</option>
                        <?php $selDm = (int)old_field($flash, 'dm_id', '0'); ?>
                        <?php while ($dms && ($row = mysqli_fetch_assoc($dms))): ?>
                            <option value="<?php echo (int)$row['dm_id']; ?>" <?php echo $selDm === (int)$row['dm_id'] ? 'selected' : ''; ?>>
                                <?php echo e($row['dm_name']); ?> (<?php echo e($row['dm_deponame']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_id')); ?></div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="ttArr">Arrival Time <span class="text-danger">*</span></label>
                    <input type="time" id="ttArr" name="arrival_time"
                           class="admin-control <?php echo field_error($flash, 'arrival_time') ? 'is-invalid' : ''; ?>"
                           value="<?php echo e(old_field($flash, 'arrival_time')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'arrival_time')); ?></div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="ttDep">Departure Time <span class="text-danger">*</span></label>
                    <input type="time" id="ttDep" name="departure_time"
                           class="admin-control <?php echo field_error($flash, 'departure_time') ? 'is-invalid' : ''; ?>"
                           value="<?php echo e(old_field($flash, 'departure_time')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'departure_time')); ?></div>
                </div>

                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="ttHours">Total Hours <span class="text-danger">*</span></label>
                    <input type="text" id="ttHours" name="total_hours"
                           class="admin-control <?php echo field_error($flash, 'total_hours') ? 'is-invalid' : ''; ?>"
                           placeholder="e.g., 02:30:00" maxlength="20"
                           value="<?php echo e(old_field($flash, 'total_hours')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'total_hours')); ?></div>
                </div>

                <div class="col-md-6 form-group mb-4">
                    <label class="admin-field-label" for="ttFare">Fare Charge (&#8377;) <span class="text-danger">*</span></label>
                    <input type="number" id="ttFare" name="fair_charge"
                           class="admin-control <?php echo field_error($flash, 'fair_charge') ? 'is-invalid' : ''; ?>"
                           placeholder="e.g., 250" min="1" step="1"
                           value="<?php echo e(old_field($flash, 'fair_charge')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'fair_charge')); ?></div>
                </div>
            </div>

            <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                <a href="view_time_table_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                <button type="submit" class="adm-btn adm-btn-navy" name="save">
                    <i class="fa-solid fa-floppy-disk"></i> Save Schedule
                </button>
            </div>
        </form>
    </div>
</div>

<?php include("admin_footer.php"); ?>

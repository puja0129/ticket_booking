<?php
include("dheader.php");
include("connect.php");
require_once("auth_helpers.php");

$routes = mysqli_query($cn, "SELECT * FROM route_master ORDER BY route_name ASC");
$bus_types = mysqli_query($cn, "SELECT * FROM bus_type_master ORDER BY bt_id ASC");
$dms = mysqli_query($cn, "SELECT * FROM depo_manager ORDER BY dm_name ASC");
$flash = consume_form_flash('d_tt_add');
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-clock mr-2"></i>Add Bus Time-Table</h1>
        <p>Schedule a bus trip with route, bus category, timings, and fare.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card" style="max-width: 760px; margin: 0 auto;">
            <?php if (!empty($flash['summary'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
                </div>
            <?php endif; ?>

            <form action="d_view_time_table_master_code.php" method="post" class="gsrtc-validate">
                <?php echo csrf_input_field(); ?>
                <div class="row">
                    <div class="col-md-12 form-group">
                        <label class="gsrtc-field-label" for="dTtRoute">Select Route <span class="text-danger">*</span></label>
                        <select id="dTtRoute" name="route_id" class="gsrtc-control <?php echo field_error($flash, 'route_id') ? 'is-invalid' : ''; ?>" required>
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

                    <div class="col-md-6 form-group">
                        <label class="gsrtc-field-label" for="dTtBt">Select Bus Type <span class="text-danger">*</span></label>
                        <select id="dTtBt" name="bt_id" class="gsrtc-control <?php echo field_error($flash, 'bt_id') ? 'is-invalid' : ''; ?>" required>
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

                    <div class="col-md-6 form-group">
                        <label class="gsrtc-field-label" for="dTtDm">Select Depo Manager <span class="text-danger">*</span></label>
                        <select id="dTtDm" name="dm_id" class="gsrtc-control <?php echo field_error($flash, 'dm_id') ? 'is-invalid' : ''; ?>" required>
                            <option value="0">Select Depo Manager</option>
                            <?php $selDm = (int)old_field($flash, 'dm_id', (string)$dm_id); ?>
                            <?php while ($dms && ($row = mysqli_fetch_assoc($dms))): ?>
                                <option value="<?php echo (int)$row['dm_id']; ?>" <?php echo ((int)$row['dm_id'] === $selDm) ? 'selected' : ''; ?>>
                                    <?php echo e($row['dm_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_id')); ?></div>
                    </div>

                    <div class="col-md-6 form-group">
                        <label class="gsrtc-field-label" for="dTtArr">Arrival Time <span class="text-danger">*</span></label>
                        <input type="time" id="dTtArr" class="gsrtc-control <?php echo field_error($flash, 'arrival_time') ? 'is-invalid' : ''; ?>"
                               name="arrival_time" value="<?php echo e(old_field($flash, 'arrival_time')); ?>" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'arrival_time')); ?></div>
                    </div>

                    <div class="col-md-6 form-group">
                        <label class="gsrtc-field-label" for="dTtDep">Departure Time <span class="text-danger">*</span></label>
                        <input type="time" id="dTtDep" class="gsrtc-control <?php echo field_error($flash, 'departure_time') ? 'is-invalid' : ''; ?>"
                               name="departure_time" value="<?php echo e(old_field($flash, 'departure_time')); ?>" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'departure_time')); ?></div>
                    </div>

                    <div class="col-md-6 form-group">
                        <label class="gsrtc-field-label" for="dTtHours">Total Hours <span class="text-danger">*</span></label>
                        <input type="text" id="dTtHours" class="gsrtc-control <?php echo field_error($flash, 'total_hours') ? 'is-invalid' : ''; ?>"
                               placeholder="e.g., 02:30:00" name="total_hours" value="<?php echo e(old_field($flash, 'total_hours')); ?>" maxlength="20" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'total_hours')); ?></div>
                    </div>

                    <div class="col-md-6 form-group mb-4">
                        <label class="gsrtc-field-label" for="dTtFare">Fare Charge (&#8377;) <span class="text-danger">*</span></label>
                        <input type="number" id="dTtFare" class="gsrtc-control <?php echo field_error($flash, 'fair_charge') ? 'is-invalid' : ''; ?>"
                               placeholder="e.g., 250" name="fair_charge" value="<?php echo e(old_field($flash, 'fair_charge')); ?>" min="1" step="1" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'fair_charge')); ?></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                    <a href="d_view_dm_detail.php" class="gsrtc-btn gsrtc-btn-light">View Time-Table</a>
                    <button type="submit" class="gsrtc-btn gsrtc-btn-navy" name="save">
                        <i class="fa-solid fa-floppy-disk"></i> Save Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

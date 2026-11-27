<?php
$admin_page_title = "Edit Time-Table Schedule";
$admin_active = "timetable";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Time-Table', 'url' => 'view_time_table_detail.php'],
    ['label' => 'Edit Schedule', 'url' => '']
];
include("admin_header.php");

$tt_id = (int)($_GET['tt_id'] ?? 0);
$stmt = mysqli_prepare($cn, "SELECT * FROM time_table_master WHERE tt_id = ? LIMIT 1");
$tt_row = null;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $tt_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $tt_row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}

$routes = mysqli_query($cn, "SELECT * FROM route_master ORDER BY route_name ASC");
$bus_types = mysqli_query($cn, "SELECT * FROM bus_type_master ORDER BY bt_id ASC");
$dms = mysqli_query($cn, "SELECT * FROM depo_manager ORDER BY dm_name ASC");

$fmt_time = function ($t) {
    $t = trim((string)$t);
    if (preg_match('/^(\d):(\d{2})$/', $t, $m)) {
        return '0' . $m[1] . ':' . $m[2];
    }
    return $t;
};

$flash = consume_form_flash('tt_edit_' . $tt_id);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Edit Time-Table Schedule</h1>
        <p class="admin-page-subtitle">Update assigned route, bus type, timings, and fare.</p>
    </div>
    <a href="view_time_table_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-arrow-left"></i> Back to Time-Table</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-pen-to-square mr-2"></i>Update Schedule</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!$tt_row): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Time-table schedule not found.</p>
                <a href="view_time_table_detail.php" class="adm-btn adm-btn-navy">Back to Time-Table</a>
            </div>
        <?php else: ?>
            <?php if (!empty($flash['summary'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
                </div>
            <?php endif; ?>

            <form action="time_table_edit_data_code.php" method="post" class="admin-validate">
                <?php echo csrf_input_field(); ?>
                <input type="hidden" value="<?php echo (int)$tt_row['tt_id']; ?>" name="tt_id">
                <div class="row">
                    <div class="col-md-12 form-group mb-3">
                        <label class="admin-field-label" for="ttEditRoute">Route <span class="text-danger">*</span></label>
                        <select id="ttEditRoute" class="admin-control <?php echo field_error($flash, 'route_id') ? 'is-invalid' : ''; ?>" name="route_id" required>
                            <option value="0">Select Route</option>
                            <?php $curRoute = (int)old_field($flash, 'route_id', $tt_row['route_id']); ?>
                            <?php while ($routes && ($opt = mysqli_fetch_assoc($routes))): ?>
                                <option value="<?php echo (int)$opt['route_id']; ?>" <?php echo ((int)$opt['route_id'] === $curRoute) ? 'selected' : ''; ?>>
                                    <?php echo e($opt['route_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_id')); ?></div>
                    </div>

                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ttEditBt">Bus Type <span class="text-danger">*</span></label>
                        <select id="ttEditBt" class="admin-control <?php echo field_error($flash, 'bt_id') ? 'is-invalid' : ''; ?>" name="bt_id" required>
                            <option value="0">Select Bus Type</option>
                            <?php $curBt = (int)old_field($flash, 'bt_id', $tt_row['bt_id']); ?>
                            <?php while ($bus_types && ($opt = mysqli_fetch_assoc($bus_types))): ?>
                                <option value="<?php echo (int)$opt['bt_id']; ?>" <?php echo ((int)$opt['bt_id'] === $curBt) ? 'selected' : ''; ?>>
                                    <?php echo e($opt['bt_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'bt_id')); ?></div>
                    </div>

                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ttEditDm">Depo Manager <span class="text-danger">*</span></label>
                        <select id="ttEditDm" class="admin-control <?php echo field_error($flash, 'dm_id') ? 'is-invalid' : ''; ?>" name="dm_id" required>
                            <option value="0">Select Depo Manager</option>
                            <?php $curDm = (int)old_field($flash, 'dm_id', $tt_row['dm_id']); ?>
                            <?php while ($dms && ($opt = mysqli_fetch_assoc($dms))): ?>
                                <option value="<?php echo (int)$opt['dm_id']; ?>" <?php echo ((int)$opt['dm_id'] === $curDm) ? 'selected' : ''; ?>>
                                    <?php echo e($opt['dm_name']); ?> (<?php echo e($opt['dm_deponame']); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_id')); ?></div>
                    </div>

                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ttEditArr">Arrival Time <span class="text-danger">*</span></label>
                        <input type="time" id="ttEditArr" name="arrival_time"
                               class="admin-control <?php echo field_error($flash, 'arrival_time') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'arrival_time', $fmt_time($tt_row['arrival_time']))); ?>" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'arrival_time')); ?></div>
                    </div>

                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ttEditDep">Departure Time <span class="text-danger">*</span></label>
                        <input type="time" id="ttEditDep" name="departure_time"
                               class="admin-control <?php echo field_error($flash, 'departure_time') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'departure_time', $fmt_time($tt_row['departure_time']))); ?>" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'departure_time')); ?></div>
                    </div>

                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ttEditHours">Total Hours <span class="text-danger">*</span></label>
                        <input type="text" id="ttEditHours" name="total_hours"
                               class="admin-control <?php echo field_error($flash, 'total_hours') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'total_hours', trim((string)$tt_row['total_hours']))); ?>" maxlength="20" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'total_hours')); ?></div>
                    </div>

                    <div class="col-md-6 form-group mb-4">
                        <label class="admin-field-label" for="ttEditFare">Fare Charge (&#8377;) <span class="text-danger">*</span></label>
                        <input type="number" id="ttEditFare" name="fair_charge"
                               class="admin-control <?php echo field_error($flash, 'fair_charge') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'fair_charge', $tt_row['fair_charge'])); ?>" min="1" step="1" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'fair_charge')); ?></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                    <a href="view_time_table_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                    <button type="submit" class="adm-btn adm-btn-navy" name="save">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include("admin_footer.php"); ?>

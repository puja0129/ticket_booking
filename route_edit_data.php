<?php
$admin_page_title = "Edit Route";
$admin_active = "routes";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Routes', 'url' => 'view_route_detail.php'],
    ['label' => 'Edit Route', 'url' => '']
];
include("admin_header.php");

$route_id = (int)($_GET['route_id'] ?? 0);
$stmt = mysqli_prepare($cn, "SELECT * FROM route_master WHERE route_id = ? LIMIT 1");
$row = null;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $route_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}
$flash = consume_form_flash('route_edit_' . $route_id);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Edit Route</h1>
        <p class="admin-page-subtitle">Modify route endpoints and intermediate stops.</p>
    </div>
    <a href="view_route_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-arrow-left"></i> Back to Routes</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-pen-to-square mr-2"></i>Route Details</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!$row): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Route record not found.</p>
                <a href="view_route_detail.php" class="adm-btn adm-btn-navy">Back to Routes</a>
            </div>
        <?php else: ?>
            <?php if (!empty($flash['summary'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
                </div>
            <?php endif; ?>

            <form action="route_edit_data_code.php" method="post" class="admin-validate">
                <?php echo csrf_input_field(); ?>
                <input type="hidden" value="<?php echo (int)$row['route_id']; ?>" name="route_id">
                <div class="row">
                    <div class="col-md-12 form-group mb-3">
                        <label class="admin-field-label" for="routeNameEdit">Route Name <span class="text-danger">*</span></label>
                        <input type="text" id="routeNameEdit" name="route_name"
                               class="admin-control <?php echo field_error($flash, 'route_name') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'route_name', $row['route_name'])); ?>" minlength="3" maxlength="100" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_name')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="routeFromEdit">From Place <span class="text-danger">*</span></label>
                        <input type="text" id="routeFromEdit" name="route_from_place"
                               class="admin-control <?php echo field_error($flash, 'route_from_place') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'route_from_place', $row['route_from_place'])); ?>" minlength="2" maxlength="80" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_from_place')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="routeToEdit">To Place <span class="text-danger">*</span></label>
                        <input type="text" id="routeToEdit" name="route_to_place"
                               class="admin-control <?php echo field_error($flash, 'route_to_place') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'route_to_place', $row['route_to_place'])); ?>" minlength="2" maxlength="80" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_to_place')); ?></div>
                    </div>
                    <div class="col-md-12 form-group mb-4">
                        <label class="admin-field-label" for="routeDescEdit">Route Description / Via Stops <span class="text-danger">*</span></label>
                        <textarea id="routeDescEdit" name="route_description"
                                  class="admin-control <?php echo field_error($flash, 'route_description') ? 'is-invalid' : ''; ?>"
                                  rows="4" minlength="3" maxlength="300" required><?php echo e(old_field($flash, 'route_description', $row['route_description'])); ?></textarea>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_description')); ?></div>
                    </div>
                </div>
                <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                    <a href="view_route_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                    <button type="submit" class="adm-btn adm-btn-navy" name="save">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include("admin_footer.php"); ?>

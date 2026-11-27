<?php
include("dheader.php");
include("connect.php");
require_once("auth_helpers.php");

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
$flash = consume_form_flash('d_route_edit_' . $route_id);
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-pen-to-square mr-2"></i>Edit Route</h1>
        <p>Update route details and stop description.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card" style="max-width: 700px; margin: 0 auto;">
            <?php if (!$row): ?>
                <div class="text-center py-4">
                    <p class="text-muted">Route not found.</p>
                    <a href="d_view_route_deatil.php" class="gsrtc-btn gsrtc-btn-navy">Back to Routes</a>
                </div>
            <?php else: ?>
                <?php if (!empty($flash['summary'])): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
                    </div>
                <?php endif; ?>

                <form action="d_route_edit_data_code.php" method="post" class="gsrtc-validate">
                    <?php echo csrf_input_field(); ?>
                    <input type="hidden" value="<?php echo (int)$row['route_id']; ?>" name="route_id">
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label class="gsrtc-field-label" for="deRouteName">Route Name <span class="text-danger">*</span></label>
                            <input type="text" id="deRouteName" class="gsrtc-control <?php echo field_error($flash, 'route_name') ? 'is-invalid' : ''; ?>"
                                   value="<?php echo e(old_field($flash, 'route_name', $row['route_name'])); ?>" name="route_name" minlength="3" maxlength="100" required>
                            <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_name')); ?></div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="gsrtc-field-label" for="deRouteFrom">From Place <span class="text-danger">*</span></label>
                            <input type="text" id="deRouteFrom" class="gsrtc-control <?php echo field_error($flash, 'route_from_place') ? 'is-invalid' : ''; ?>"
                                   value="<?php echo e(old_field($flash, 'route_from_place', $row['route_from_place'])); ?>" name="route_from_place" minlength="2" maxlength="80" required>
                            <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_from_place')); ?></div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="gsrtc-field-label" for="deRouteTo">To Place <span class="text-danger">*</span></label>
                            <input type="text" id="deRouteTo" class="gsrtc-control <?php echo field_error($flash, 'route_to_place') ? 'is-invalid' : ''; ?>"
                                   value="<?php echo e(old_field($flash, 'route_to_place', $row['route_to_place'])); ?>" name="route_to_place" minlength="2" maxlength="80" required>
                            <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_to_place')); ?></div>
                        </div>
                        <div class="col-md-12 form-group mb-4">
                            <label class="gsrtc-field-label" for="deRouteDesc">Route Description <span class="text-danger">*</span></label>
                            <textarea id="deRouteDesc" class="gsrtc-control <?php echo field_error($flash, 'route_description') ? 'is-invalid' : ''; ?>"
                                      rows="4" name="route_description" minlength="3" maxlength="300" required><?php echo e(old_field($flash, 'route_description', $row['route_description'])); ?></textarea>
                            <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_description')); ?></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                        <a href="d_view_route_deatil.php" class="gsrtc-btn gsrtc-btn-light">Back</a>
                        <button type="submit" class="gsrtc-btn gsrtc-btn-navy" name="save">Save Changes</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

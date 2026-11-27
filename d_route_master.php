<?php
include("dheader.php");
require_once("auth_helpers.php");
$flash = consume_form_flash('d_route_add');
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-route mr-2"></i>Add Bus Route</h1>
        <p>Create a new route and intermediate stops for your depot operations.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card" style="max-width: 700px; margin: 0 auto;">
            <?php if (!empty($flash['summary'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
                </div>
            <?php endif; ?>

            <form action="d_route_master_code.php" method="post" class="gsrtc-validate">
                <?php echo csrf_input_field(); ?>
                <div class="row">
                    <div class="col-md-12 form-group">
                        <label class="gsrtc-field-label" for="dRouteName">Route Name <span class="text-danger">*</span></label>
                        <input type="text" id="dRouteName" class="gsrtc-control <?php echo field_error($flash, 'route_name') ? 'is-invalid' : ''; ?>"
                               placeholder="e.g., Dhrangadhra-Ahmedabad" name="route_name"
                               value="<?php echo e(old_field($flash, 'route_name')); ?>" minlength="3" maxlength="100" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_name')); ?></div>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="gsrtc-field-label" for="dRouteFrom">Route From Place <span class="text-danger">*</span></label>
                        <input type="text" id="dRouteFrom" class="gsrtc-control <?php echo field_error($flash, 'route_from_place') ? 'is-invalid' : ''; ?>"
                               placeholder="Origin city" name="route_from_place"
                               value="<?php echo e(old_field($flash, 'route_from_place')); ?>" minlength="2" maxlength="80" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_from_place')); ?></div>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="gsrtc-field-label" for="dRouteTo">Route To Place <span class="text-danger">*</span></label>
                        <input type="text" id="dRouteTo" class="gsrtc-control <?php echo field_error($flash, 'route_to_place') ? 'is-invalid' : ''; ?>"
                               placeholder="Destination city" name="route_to_place"
                               value="<?php echo e(old_field($flash, 'route_to_place')); ?>" minlength="2" maxlength="80" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_to_place')); ?></div>
                    </div>
                    <div class="col-md-12 form-group mb-4">
                        <label class="gsrtc-field-label" for="dRouteDesc">Route Description / Via Stops <span class="text-danger">*</span></label>
                        <textarea id="dRouteDesc" class="gsrtc-control <?php echo field_error($flash, 'route_description') ? 'is-invalid' : ''; ?>"
                                  rows="4" placeholder="Enter intermediate bus stops" name="route_description"
                                  minlength="3" maxlength="300" required><?php echo e(old_field($flash, 'route_description')); ?></textarea>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_description')); ?></div>
                    </div>
                </div>
                <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                    <a href="d_view_route_deatil.php" class="gsrtc-btn gsrtc-btn-light">View All Routes</a>
                    <button type="submit" class="gsrtc-btn gsrtc-btn-navy" name="save">
                        <i class="fa-solid fa-floppy-disk"></i> Save Route
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

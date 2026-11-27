<?php
$admin_page_title = "Add Bus Route";
$admin_active = "add_route";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Routes', 'url' => 'view_route_detail.php'],
    ['label' => 'Add Route', 'url' => '']
];
include("admin_header.php");

$flash = consume_form_flash('route_add');
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Add Bus Route</h1>
        <p class="admin-page-subtitle">Define a new origin-to-destination route and intermediate stops.</p>
    </div>
    <a href="view_route_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-list"></i> View All Routes</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-route mr-2"></i>Route Information</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!empty($flash['summary'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
            </div>
        <?php endif; ?>

        <form action="route_master_code.php" method="post" class="admin-validate">
            <?php echo csrf_input_field(); ?>
            <div class="row">
                <div class="col-md-12 form-group mb-3">
                    <label class="admin-field-label" for="routeName">Route Name <span class="text-danger">*</span></label>
                    <input type="text" id="routeName" name="route_name"
                           class="admin-control <?php echo field_error($flash, 'route_name') ? 'is-invalid' : ''; ?>"
                           placeholder="e.g., Surendranagar-Ahmedabad" minlength="3" maxlength="100"
                           value="<?php echo e(old_field($flash, 'route_name')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_name')); ?></div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="routeFrom">From Place <span class="text-danger">*</span></label>
                    <input type="text" id="routeFrom" name="route_from_place"
                           class="admin-control <?php echo field_error($flash, 'route_from_place') ? 'is-invalid' : ''; ?>"
                           placeholder="Origin city" minlength="2" maxlength="80"
                           value="<?php echo e(old_field($flash, 'route_from_place')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_from_place')); ?></div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="routeTo">To Place <span class="text-danger">*</span></label>
                    <input type="text" id="routeTo" name="route_to_place"
                           class="admin-control <?php echo field_error($flash, 'route_to_place') ? 'is-invalid' : ''; ?>"
                           placeholder="Destination city" minlength="2" maxlength="80"
                           value="<?php echo e(old_field($flash, 'route_to_place')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_to_place')); ?></div>
                </div>
                <div class="col-md-12 form-group mb-4">
                    <label class="admin-field-label" for="routeDesc">Route Description / Via Stops <span class="text-danger">*</span></label>
                    <textarea id="routeDesc" name="route_description"
                              class="admin-control <?php echo field_error($flash, 'route_description') ? 'is-invalid' : ''; ?>"
                              rows="4" placeholder="e.g., Surendranagar-Limbdi-Bagodara-Bavla-Ahmedabad" minlength="3" maxlength="300" required><?php echo e(old_field($flash, 'route_description')); ?></textarea>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'route_description')); ?></div>
                </div>
            </div>
            <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                <a href="view_route_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                <button type="submit" class="adm-btn adm-btn-navy" name="save">
                    <i class="fa-solid fa-floppy-disk"></i> Save Route
                </button>
            </div>
        </form>
    </div>
</div>

<?php include("admin_footer.php"); ?>

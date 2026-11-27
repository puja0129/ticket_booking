<?php
$admin_page_title = "Add Bus Type";
$admin_active = "add_bus_type";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Bus Types', 'url' => 'view_bus_type_detail.php'],
    ['label' => 'Add Bus Type', 'url' => '']
];
include("admin_header.php");

$flash = consume_form_flash('bus_type_add');
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Add Bus Type</h1>
        <p class="admin-page-subtitle">Create a new GSRTC bus category (e.g., Local, Express, Volvo, Sleeper Coach).</p>
    </div>
    <a href="view_bus_type_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-list"></i> View All Bus Types</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-bus mr-2"></i>Bus Category Details</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!empty($flash['summary'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
            </div>
        <?php endif; ?>

        <form action="bus_type_master_code.php" method="post" class="admin-validate">
            <?php echo csrf_input_field(); ?>

            <div class="form-group mb-3">
                <label class="admin-field-label" for="btName">Bus Type Name <span class="text-danger">*</span></label>
                <input type="text" id="btName" name="bt_name"
                       class="admin-control <?php echo field_error($flash, 'bt_name') ? 'is-invalid' : ''; ?>"
                       placeholder="e.g., Volvo AC Sleeper" minlength="2" maxlength="80"
                       value="<?php echo e(old_field($flash, 'bt_name')); ?>" required>
                <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'bt_name')); ?></div>
            </div>

            <div class="form-group mb-4">
                <label class="admin-field-label" for="btDesc">Description &amp; Amenities <span class="text-danger">*</span></label>
                <textarea id="btDesc" name="bt_description"
                          class="admin-control <?php echo field_error($flash, 'bt_description') ? 'is-invalid' : ''; ?>"
                          rows="4" placeholder="Describe seating comfort, AC, charging points, etc." minlength="4" maxlength="250" required><?php echo e(old_field($flash, 'bt_description')); ?></textarea>
                <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'bt_description')); ?></div>
            </div>

            <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                <a href="view_bus_type_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                <button type="submit" class="adm-btn adm-btn-navy" name="save">
                    <i class="fa-solid fa-floppy-disk"></i> Save Bus Type
                </button>
            </div>
        </form>
    </div>
</div>

<?php include("admin_footer.php"); ?>

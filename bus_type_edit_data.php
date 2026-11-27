<?php
$admin_page_title = "Edit Bus Type";
$admin_active = "bus_types";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Bus Types', 'url' => 'view_bus_type_detail.php'],
    ['label' => 'Edit Bus Type', 'url' => '']
];
include("admin_header.php");

$bt_id = (int)($_GET['bt_id'] ?? 0);
$stmt = mysqli_prepare($cn, "SELECT * FROM bus_type_master WHERE bt_id = ? LIMIT 1");
$row = null;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $bt_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}

$flash = consume_form_flash('bus_type_edit_' . $bt_id);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Edit Bus Type</h1>
        <p class="admin-page-subtitle">Update bus category name and amenities description.</p>
    </div>
    <a href="view_bus_type_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-arrow-left"></i> Back to Bus Types</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-pen-to-square mr-2"></i>Update Bus Category</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!$row): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Bus type record not found.</p>
                <a href="view_bus_type_detail.php" class="adm-btn adm-btn-navy">Back to Bus Types</a>
            </div>
        <?php else: ?>
            <?php if (!empty($flash['summary'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
                </div>
            <?php endif; ?>

            <form action="bus_type_edit_data_code.php" method="post" class="admin-validate">
                <?php echo csrf_input_field(); ?>
                <input type="hidden" value="<?php echo (int)$row['bt_id']; ?>" name="bt_id">

                <div class="form-group mb-3">
                    <label class="admin-field-label" for="btNameEdit">Bus Type Name <span class="text-danger">*</span></label>
                    <input type="text" id="btNameEdit" name="bt_name"
                           class="admin-control <?php echo field_error($flash, 'bt_name') ? 'is-invalid' : ''; ?>"
                           minlength="2" maxlength="80"
                           value="<?php echo e(old_field($flash, 'bt_name', $row['bt_name'])); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'bt_name')); ?></div>
                </div>

                <div class="form-group mb-4">
                    <label class="admin-field-label" for="btDescEdit">Description <span class="text-danger">*</span></label>
                    <textarea id="btDescEdit" name="bt_description"
                              class="admin-control <?php echo field_error($flash, 'bt_description') ? 'is-invalid' : ''; ?>"
                              rows="4" minlength="4" maxlength="250" required><?php echo e(old_field($flash, 'bt_description', $row['bt_description'])); ?></textarea>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'bt_description')); ?></div>
                </div>

                <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                    <a href="view_bus_type_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                    <button type="submit" class="adm-btn adm-btn-navy" name="save">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include("admin_footer.php"); ?>

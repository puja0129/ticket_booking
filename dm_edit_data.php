<?php
$admin_page_title = "Edit Depo Manager";
$admin_active = "depo_managers";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Depo Managers', 'url' => 'view_dm_detail.php'],
    ['label' => 'Edit Depo Manager', 'url' => '']
];
include("admin_header.php");

$dm_id = (int)($_GET['dm_id'] ?? 0);
$stmt = mysqli_prepare($cn, "SELECT * FROM depo_manager WHERE dm_id = ? LIMIT 1");
$row = null;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $dm_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}
$flash = consume_form_flash('dm_edit_' . $dm_id);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Edit Depo Manager</h1>
        <p class="admin-page-subtitle">Update depot manager contact and login details.</p>
    </div>
    <a href="view_dm_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-arrow-left"></i> Back to Depo Managers</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-user-pen mr-2"></i>Depo Manager Details</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!$row): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Depo manager not found.</p>
                <a href="view_dm_detail.php" class="adm-btn adm-btn-navy">Back to Depo Managers</a>
            </div>
        <?php else: ?>
            <?php if (!empty($flash['summary'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
                </div>
            <?php endif; ?>

            <form action="dm_edit_data_code.php" method="post" class="admin-validate">
                <?php echo csrf_input_field(); ?>
                <input type="hidden" value="<?php echo (int)$row['dm_id']; ?>" name="dm_id">
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="dmEditName">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="dmEditName" name="dm_name"
                               class="admin-control <?php echo field_error($flash, 'dm_name') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'dm_name', $row['dm_name'])); ?>" minlength="2" maxlength="25" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_name')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="dmEditDepot">Depot Name <span class="text-danger">*</span></label>
                        <input type="text" id="dmEditDepot" name="dm_deponame"
                               class="admin-control <?php echo field_error($flash, 'dm_deponame') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'dm_deponame', $row['dm_deponame'])); ?>" minlength="2" maxlength="25" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_deponame')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="dmEditContact">Contact Number <span class="text-danger">*</span></label>
                        <input type="tel" id="dmEditContact" name="dm_contactno"
                               class="admin-control <?php echo field_error($flash, 'dm_contactno') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'dm_contactno', $row['dm_contactno'])); ?>"
                               pattern="[0-9]{10}" maxlength="10" data-error="Enter a valid 10-digit contact number." required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_contactno')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="dmEditEmail">Email Address <span class="text-danger">*</span></label>
                        <input type="email" id="dmEditEmail" name="dm_email"
                               class="admin-control <?php echo field_error($flash, 'dm_email') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'dm_email', $row['dm_email'])); ?>" maxlength="50" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_email')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="dmEditCity">City <span class="text-danger">*</span></label>
                        <input type="text" id="dmEditCity" name="dm_city"
                               class="admin-control <?php echo field_error($flash, 'dm_city') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'dm_city', $row['dm_city'])); ?>" minlength="2" maxlength="25" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_city')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="dmEditPin">Pincode <span class="text-danger">*</span></label>
                        <input type="text" inputmode="numeric" id="dmEditPin" name="dm_pincode"
                               class="admin-control <?php echo field_error($flash, 'dm_pincode') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'dm_pincode', $row['dm_pincode'])); ?>"
                               pattern="[0-9]{6}" maxlength="6" data-error="Enter a valid 6-digit pincode." required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_pincode')); ?></div>
                    </div>
                    <div class="col-md-12 form-group mb-3">
                        <label class="admin-field-label" for="dmEditPass">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" id="dmEditPass" name="dm_password"
                                   class="form-control admin-control <?php echo field_error($flash, 'dm_password') ? 'is-invalid' : ''; ?>"
                                   style="border-right: 0; border-radius: 10px 0 0 10px;"
                                   value="<?php echo e($row['dm_password']); ?>" minlength="4" maxlength="50" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle="dmEditPass"
                                        style="border-radius: 0 10px 10px 0; border-color: #cbd5e1;" aria-label="Toggle password visibility">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_password')); ?></div>
                    </div>
                    <div class="col-md-12 form-group mb-4">
                        <label class="admin-field-label" for="dmEditAddr">Address <span class="text-danger">*</span></label>
                        <textarea id="dmEditAddr" name="dm_address"
                                  class="admin-control <?php echo field_error($flash, 'dm_address') ? 'is-invalid' : ''; ?>"
                                  rows="3" minlength="4" maxlength="150" required><?php echo e(old_field($flash, 'dm_address', $row['dm_address'])); ?></textarea>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_address')); ?></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                    <a href="view_dm_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                    <button type="submit" class="adm-btn adm-btn-navy" name="save">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include("admin_footer.php"); ?>

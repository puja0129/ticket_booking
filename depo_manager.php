<?php
$admin_page_title = "Add Depo Manager";
$admin_active = "add_depo";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Depo Managers', 'url' => 'view_dm_detail.php'],
    ['label' => 'Add Depo Manager', 'url' => '']
];
include("admin_header.php");

$flash = consume_form_flash('dm_add');
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Add Depo Manager</h1>
        <p class="admin-page-subtitle">Create a depot manager account for managing routes and bus schedules.</p>
    </div>
    <a href="view_dm_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-list"></i> View All Depo Managers</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-user-tie mr-2"></i>Depo Manager Account Details</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!empty($flash['summary'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
            </div>
        <?php endif; ?>

        <form action="depo_manager_code.php" method="post" class="admin-validate">
            <?php echo csrf_input_field(); ?>
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="dmName">Full Name <span class="text-danger">*</span></label>
                    <input type="text" id="dmName" name="dm_name"
                           class="admin-control <?php echo field_error($flash, 'dm_name') ? 'is-invalid' : ''; ?>"
                           placeholder="Manager name" minlength="2" maxlength="25"
                           value="<?php echo e(old_field($flash, 'dm_name')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_name')); ?></div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="dmDepot">Depot Name <span class="text-danger">*</span></label>
                    <input type="text" id="dmDepot" name="dm_deponame"
                           class="admin-control <?php echo field_error($flash, 'dm_deponame') ? 'is-invalid' : ''; ?>"
                           placeholder="e.g., Surendranagar" minlength="2" maxlength="25"
                           value="<?php echo e(old_field($flash, 'dm_deponame')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_deponame')); ?></div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="dmContact">Contact Number <span class="text-danger">*</span></label>
                    <input type="tel" id="dmContact" name="dm_contactno"
                           class="admin-control <?php echo field_error($flash, 'dm_contactno') ? 'is-invalid' : ''; ?>"
                           placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10"
                           data-error="Enter a valid 10-digit contact number."
                           value="<?php echo e(old_field($flash, 'dm_contactno')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_contactno')); ?></div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="dmEmail">Email Address <span class="text-danger">*</span></label>
                    <input type="email" id="dmEmail" name="dm_email"
                           class="admin-control <?php echo field_error($flash, 'dm_email') ? 'is-invalid' : ''; ?>"
                           placeholder="name@example.com" maxlength="50"
                           value="<?php echo e(old_field($flash, 'dm_email')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_email')); ?></div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="dmCity">City <span class="text-danger">*</span></label>
                    <input type="text" id="dmCity" name="dm_city"
                           class="admin-control <?php echo field_error($flash, 'dm_city') ? 'is-invalid' : ''; ?>"
                           placeholder="City" minlength="2" maxlength="25"
                           value="<?php echo e(old_field($flash, 'dm_city')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_city')); ?></div>
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label class="admin-field-label" for="dmPin">Pincode <span class="text-danger">*</span></label>
                    <input type="text" inputmode="numeric" id="dmPin" name="dm_pincode"
                           class="admin-control <?php echo field_error($flash, 'dm_pincode') ? 'is-invalid' : ''; ?>"
                           placeholder="6-digit pincode (e.g., 363001)" pattern="[0-9]{6}" maxlength="6"
                           data-error="Enter a valid 6-digit pincode."
                           value="<?php echo e(old_field($flash, 'dm_pincode')); ?>" required>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_pincode')); ?></div>
                </div>
                <div class="col-md-12 form-group mb-3">
                    <label class="admin-field-label" for="dmPassword">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" id="dmPassword" name="dm_password"
                               class="form-control admin-control <?php echo field_error($flash, 'dm_password') ? 'is-invalid' : ''; ?>"
                               style="border-right: 0; border-radius: 10px 0 0 10px;"
                               placeholder="Account password (4-50 chars)" minlength="4" maxlength="50" required>
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" data-password-toggle="dmPassword"
                                    style="border-radius: 0 10px 10px 0; border-color: #cbd5e1;" aria-label="Toggle password visibility">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_password')); ?></div>
                </div>
                <div class="col-md-12 form-group mb-4">
                    <label class="admin-field-label" for="dmAddr">Address <span class="text-danger">*</span></label>
                    <textarea id="dmAddr" name="dm_address"
                              class="admin-control <?php echo field_error($flash, 'dm_address') ? 'is-invalid' : ''; ?>"
                              rows="3" placeholder="Depot / office address" minlength="4" maxlength="150" required><?php echo e(old_field($flash, 'dm_address')); ?></textarea>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'dm_address')); ?></div>
                </div>
            </div>
            <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                <a href="view_dm_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                <button type="submit" class="adm-btn adm-btn-navy" name="save">
                    <i class="fa-solid fa-floppy-disk"></i> Save Depo Manager
                </button>
            </div>
        </form>
    </div>
</div>

<?php include("admin_footer.php"); ?>

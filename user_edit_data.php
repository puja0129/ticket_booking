<?php
$admin_page_title = "Edit Passenger Profile";
$admin_active = "passengers";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Passengers', 'url' => 'view_user_detail.php'],
    ['label' => 'Edit Passenger', 'url' => '']
];
include("admin_header.php");

$user_id = (int)($_GET['user_id'] ?? 0);
$stmt = mysqli_prepare($cn, "SELECT * FROM user_master WHERE user_id = ? LIMIT 1");
$row = null;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
}
$flash = consume_form_flash('user_edit_' . $user_id);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Edit Passenger Profile</h1>
        <p class="admin-page-subtitle">Update passenger account details.</p>
    </div>
    <a href="view_user_detail.php" class="adm-btn adm-btn-light"><i class="fa-solid fa-arrow-left"></i> Back to Passengers</a>
</div>

<div class="admin-card admin-form-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-user-pen mr-2"></i>Passenger Account Details</h2>
    </div>
    <div class="admin-card-body">
        <?php if (!$row): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Passenger record not found.</p>
                <a href="view_user_detail.php" class="adm-btn adm-btn-navy">Back to Passengers</a>
            </div>
        <?php else:
            $cur_gender = strtolower(trim(old_field($flash, 'select_gender', $row['select_gender'])));
        ?>
            <?php if (!empty($flash['summary'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($flash['summary']); ?>
                </div>
            <?php endif; ?>

            <form action="user_edit_data_code.php" method="post" class="admin-validate">
                <?php echo csrf_input_field(); ?>
                <input type="hidden" name="user_id" value="<?php echo (int)$row['user_id']; ?>">
                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ueName">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="ueName" name="user_name"
                               class="admin-control <?php echo field_error($flash, 'user_name') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'user_name', $row['user_name'])); ?>" minlength="2" maxlength="80" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'user_name')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ueEmail">Email <span class="text-danger">*</span></label>
                        <input type="email" id="ueEmail" name="user_email"
                               class="admin-control <?php echo field_error($flash, 'user_email') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'user_email', $row['user_email'])); ?>" maxlength="100" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'user_email')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ueMobile">Mobile Number <span class="text-danger">*</span></label>
                        <input type="tel" id="ueMobile" name="user_mobile"
                               class="admin-control <?php echo field_error($flash, 'user_mobile') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'user_mobile', $row['user_mobile'])); ?>"
                               pattern="[0-9]{10}" maxlength="10" data-error="Enter a valid 10-digit mobile number." required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'user_mobile')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ueGender">Gender <span class="text-danger">*</span></label>
                        <select id="ueGender" class="admin-control <?php echo field_error($flash, 'select_gender') ? 'is-invalid' : ''; ?>" name="select_gender" required>
                            <option value="Men" <?php echo $cur_gender === 'men' ? 'selected' : ''; ?>>Men</option>
                            <option value="Women" <?php echo $cur_gender === 'women' ? 'selected' : ''; ?>>Women</option>
                        </select>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'select_gender')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="ueCity">City <span class="text-danger">*</span></label>
                        <input type="text" id="ueCity" name="user_city"
                               class="admin-control <?php echo field_error($flash, 'user_city') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'user_city', $row['user_city'])); ?>" maxlength="60" required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'user_city')); ?></div>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="admin-field-label" for="uePin">Pincode <span class="text-danger">*</span></label>
                        <input type="text" inputmode="numeric" id="uePin" name="user_pincode"
                               class="admin-control <?php echo field_error($flash, 'user_pincode') ? 'is-invalid' : ''; ?>"
                               value="<?php echo e(old_field($flash, 'user_pincode', $row['user_pincode'])); ?>"
                               pattern="[0-9]{6}" maxlength="6" data-error="Enter a valid 6-digit pincode." required>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'user_pincode')); ?></div>
                    </div>
                    <div class="col-md-12 form-group mb-3">
                        <label class="admin-field-label" for="uePass">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" id="uePass" name="user_password"
                                   class="form-control admin-control <?php echo field_error($flash, 'user_password') ? 'is-invalid' : ''; ?>"
                                   style="border-right: 0; border-radius: 10px 0 0 10px;"
                                   value="<?php echo e($row['user_password']); ?>" minlength="4" maxlength="15" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle="uePass"
                                        style="border-radius: 0 10px 10px 0; border-color: #cbd5e1;" aria-label="Toggle password visibility">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'user_password')); ?></div>
                    </div>
                    <div class="col-md-12 form-group mb-4">
                        <label class="admin-field-label" for="ueAddr">Address <span class="text-danger">*</span></label>
                        <textarea id="ueAddr" name="user_address"
                                  class="admin-control <?php echo field_error($flash, 'user_address') ? 'is-invalid' : ''; ?>"
                                  rows="3" minlength="4" maxlength="250" required><?php echo e(old_field($flash, 'user_address', $row['user_address'])); ?></textarea>
                        <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'user_address')); ?></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between flex-wrap" style="gap: 10px;">
                    <a href="view_user_detail.php" class="adm-btn adm-btn-light">Cancel</a>
                    <button type="submit" name="submit" class="adm-btn adm-btn-navy">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include("admin_footer.php"); ?>

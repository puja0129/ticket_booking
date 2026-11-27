<?php
require_once("connect.php");
require_once("auth_helpers.php");
ensure_session_started();

$reg_error = $_SESSION['reg_error'] ?? null;
$reg_old = $_SESSION['reg_old'] ?? [];
$reg_errors = $_SESSION['reg_errors'] ?? [];
unset($_SESSION['reg_error'], $_SESSION['reg_old'], $_SESSION['reg_errors']);

$selected_role = strtolower(trim((string)($reg_old['account_type'] ?? 'passenger')));
if (!in_array($selected_role, ['passenger', 'depomanager'], true)) {
    $selected_role = 'passenger';
}

include("vheader.php");
?>

<section class="gsrtc-auth-section">
    <div class="container">
        <div class="gsrtc-auth-card">
            <div class="row no-gutters">
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="gsrtc-auth-visual" style="background-image: linear-gradient(160deg, rgba(0, 31, 77, 0.90) 0%, rgba(0, 71, 133, 0.85) 100%), url('images/img4.jpg');">
                        <div>
                            <span class="demo-badge mb-3" style="background: rgba(50, 202, 235, 0.22); color: #9be8fa;">Portal Registration</span>
                            <h2>Join the GSRTC Bus Portal</h2>
                            <p>Create a Passenger account to book tickets immediately, or apply for a Depo Manager account subject to Administrator approval.</p>

                            <ul class="auth-benefit-list">
                                <li><i class="fa-solid fa-ticket"></i> Passengers: instant activation &amp; booking</li>
                                <li><i class="fa-solid fa-user-tie"></i> Depo Managers: verified by Admin approval</li>
                                <li><i class="fa-solid fa-shield-halved"></i> Role-isolated secure dashboard access</li>
                            </ul>
                        </div>
                        <div class="small" style="color: rgba(255,255,255,0.72);">
                            Safe &amp; Academic GSRTC Portal
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="gsrtc-auth-form-pane">
                        <div class="mb-4">
                            <h2 class="mb-1" style="color: var(--gsrtc-navy);">Create Account</h2>
                            <p class="text-muted small mb-0">Choose your account type and complete the required fields (<span class="text-danger">*</span>).</p>
                        </div>

                        <?php if (!empty($reg_error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($reg_error); ?>
                            </div>
                        <?php endif; ?>

                        <div id="regDepoNotice" class="alert alert-warning <?php echo $selected_role === 'depomanager' ? '' : 'd-none'; ?>" role="alert">
                            <i class="fa-solid fa-user-shield mr-1"></i>
                            <strong>Administrator Approval Required:</strong> Depo Manager registrations are reviewed and approved by an Administrator before sign-in is enabled.
                        </div>

                        <form action="user_registation_code.php" method="post" class="gsrtc-validate" id="gsrtcRegistrationForm">
                            <?php echo csrf_input_field(); ?>
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <label class="gsrtc-field-label" for="regAccountType">Account Type <span class="text-danger">*</span></label>
                                    <select id="regAccountType" name="account_type"
                                            class="gsrtc-control <?php echo isset($reg_errors['account_type']) ? 'is-invalid' : ''; ?>" required>
                                        <option value="passenger" <?php echo $selected_role === 'passenger' ? 'selected' : ''; ?>>
                                            Passenger (Book Bus Tickets)
                                        </option>
                                        <option value="depomanager" <?php echo $selected_role === 'depomanager' ? 'selected' : ''; ?>>
                                            Depo Manager (Requires Admin Approval)
                                        </option>
                                    </select>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['account_type'] ?? ''); ?></div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="gsrtc-field-label" for="regName">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" id="regName" name="user_name"
                                           class="gsrtc-control <?php echo isset($reg_errors['user_name']) ? 'is-invalid' : ''; ?>"
                                           placeholder="Your full name" minlength="2" maxlength="<?php echo $selected_role === 'depomanager' ? '25' : '50'; ?>"
                                           value="<?php echo e($reg_old['user_name'] ?? ''); ?>" required>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['user_name'] ?? ''); ?></div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="gsrtc-field-label" for="regEmail">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" id="regEmail" name="user_email"
                                           class="gsrtc-control <?php echo isset($reg_errors['user_email']) ? 'is-invalid' : ''; ?>"
                                           placeholder="name@example.com" maxlength="50"
                                           value="<?php echo e($reg_old['user_email'] ?? ''); ?>" required>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['user_email'] ?? ''); ?></div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="gsrtc-field-label" for="regMobile" id="regMobileLabel">
                                        <?php echo $selected_role === 'depomanager' ? 'Contact Number' : 'Mobile Number'; ?> <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" id="regMobile" name="user_mobile"
                                           class="gsrtc-control <?php echo isset($reg_errors['user_mobile']) ? 'is-invalid' : ''; ?>"
                                           placeholder="10-digit number" pattern="[0-9]{10}" maxlength="10"
                                           data-error="Enter a valid 10-digit number."
                                           value="<?php echo e($reg_old['user_mobile'] ?? ''); ?>" required>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['user_mobile'] ?? ''); ?></div>
                                </div>

                                <!-- Passenger-only field: Gender -->
                                <div class="col-md-6 form-group <?php echo $selected_role === 'depomanager' ? 'd-none' : ''; ?>" id="regGenderGroup">
                                    <label class="gsrtc-field-label" for="regGender">Gender <span class="text-danger">*</span></label>
                                    <select id="regGender" name="select_gender"
                                            class="gsrtc-control <?php echo isset($reg_errors['select_gender']) ? 'is-invalid' : ''; ?>"
                                            <?php echo $selected_role === 'depomanager' ? 'disabled' : 'required'; ?>>
                                        <option value="">Select Gender</option>
                                        <option value="Men" <?php echo (($reg_old['select_gender'] ?? '') === 'Men') ? 'selected' : ''; ?>>Men</option>
                                        <option value="Women" <?php echo (($reg_old['select_gender'] ?? '') === 'Women') ? 'selected' : ''; ?>>Women</option>
                                    </select>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['select_gender'] ?? ''); ?></div>
                                </div>

                                <!-- Depo Manager-only field: Depot Name -->
                                <div class="col-md-6 form-group <?php echo $selected_role === 'depomanager' ? '' : 'd-none'; ?>" id="regDepotGroup">
                                    <label class="gsrtc-field-label" for="regDepot">Depot Name <span class="text-danger">*</span></label>
                                    <input type="text" id="regDepot" name="dm_deponame"
                                           class="gsrtc-control <?php echo isset($reg_errors['dm_deponame']) ? 'is-invalid' : ''; ?>"
                                           placeholder="e.g., Surendranagar" minlength="2" maxlength="25"
                                           value="<?php echo e($reg_old['dm_deponame'] ?? ''); ?>"
                                           <?php echo $selected_role === 'depomanager' ? 'required' : 'disabled'; ?>>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['dm_deponame'] ?? ''); ?></div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="gsrtc-field-label" for="regCity">City <span class="text-danger">*</span></label>
                                    <input type="text" id="regCity" name="user_city"
                                           class="gsrtc-control <?php echo isset($reg_errors['user_city']) ? 'is-invalid' : ''; ?>"
                                           placeholder="Your city" minlength="2" maxlength="<?php echo $selected_role === 'depomanager' ? '25' : '50'; ?>"
                                           value="<?php echo e($reg_old['user_city'] ?? ''); ?>" required>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['user_city'] ?? ''); ?></div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="gsrtc-field-label" for="regPin">Pincode <span class="text-danger">*</span></label>
                                    <input type="text" inputmode="numeric" id="regPin" name="user_pincode"
                                           class="gsrtc-control <?php echo isset($reg_errors['user_pincode']) ? 'is-invalid' : ''; ?>"
                                           placeholder="6-digit pincode (e.g., 363310)" pattern="[0-9]{6}" maxlength="6"
                                           data-error="Enter a valid 6-digit pincode."
                                           value="<?php echo e($reg_old['user_pincode'] ?? ''); ?>" required>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['user_pincode'] ?? ''); ?></div>
                                </div>

                                <div class="col-md-12 form-group">
                                    <label class="gsrtc-field-label" for="regPass">Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" id="regPass" name="user_password"
                                               class="form-control gsrtc-control <?php echo isset($reg_errors['user_password']) ? 'is-invalid' : ''; ?>"
                                               style="border-right: 0; border-radius: 10px 0 0 10px;"
                                               placeholder="<?php echo $selected_role === 'depomanager' ? 'Choose a password (4-50 chars)' : 'Choose a password (4-15 chars)'; ?>"
                                               minlength="4" maxlength="<?php echo $selected_role === 'depomanager' ? '50' : '15'; ?>" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary"
                                                    type="button"
                                                    data-password-toggle="regPass"
                                                    style="border-radius: 0 10px 10px 0; border-color: #d7e1ef;"
                                                    aria-label="Toggle password visibility">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['user_password'] ?? ''); ?></div>
                                </div>

                                <div class="col-md-12 form-group">
                                    <label class="gsrtc-field-label" for="regAddr" id="regAddrLabel">
                                        <?php echo $selected_role === 'depomanager' ? 'Depot / Office Address' : 'Residential Address'; ?> <span class="text-danger">*</span>
                                    </label>
                                    <textarea id="regAddr" name="user_address"
                                              class="gsrtc-control <?php echo isset($reg_errors['user_address']) ? 'is-invalid' : ''; ?>" rows="3"
                                              placeholder="<?php echo $selected_role === 'depomanager' ? 'Enter depot or office address' : 'Enter your complete address'; ?>"
                                              minlength="4" maxlength="150" required><?php echo e($reg_old['user_address'] ?? ''); ?></textarea>
                                    <div class="gsrtc-field-error"><?php echo e($reg_errors['user_address'] ?? ''); ?></div>
                                </div>
                            </div>

                            <button type="submit" name="save" id="regSubmitBtn" class="gsrtc-btn gsrtc-btn-navy btn-block mb-3" style="height: 48px;">
                                <i class="fa-solid fa-user-plus"></i>
                                <span id="regSubmitLabel"><?php echo $selected_role === 'depomanager' ? 'Submit Depo Manager Request' : 'Create Passenger Account'; ?></span>
                            </button>

                            <div class="text-center pt-2 border-top">
                                <span class="small text-muted">Already have an account?</span>
                                <a href="login.php" class="small font-weight-bold text-primary ml-1">
                                    Sign In <i class="fa-solid fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var roleSelect = document.getElementById('regAccountType');
    var genderGroup = document.getElementById('regGenderGroup');
    var genderEl = document.getElementById('regGender');
    var depotGroup = document.getElementById('regDepotGroup');
    var depotEl = document.getElementById('regDepot');
    var depoNotice = document.getElementById('regDepoNotice');
    var nameEl = document.getElementById('regName');
    var cityEl = document.getElementById('regCity');
    var passEl = document.getElementById('regPass');
    var mobileLabel = document.getElementById('regMobileLabel');
    var addrLabel = document.getElementById('regAddrLabel');
    var addrEl = document.getElementById('regAddr');
    var submitLabel = document.getElementById('regSubmitLabel');

    function syncRoleFields() {
        if (!roleSelect) return;
        var isDepo = roleSelect.value === 'depomanager';

        if (genderGroup && genderEl) {
            genderGroup.classList.toggle('d-none', isDepo);
            genderEl.disabled = isDepo;
            genderEl.required = !isDepo;
            genderEl.classList.remove('is-invalid');
        }
        if (depotGroup && depotEl) {
            depotGroup.classList.toggle('d-none', !isDepo);
            depotEl.disabled = !isDepo;
            depotEl.required = isDepo;
            depotEl.classList.remove('is-invalid');
        }
        if (depoNotice) {
            depoNotice.classList.toggle('d-none', !isDepo);
        }
        if (nameEl) {
            nameEl.setAttribute('maxlength', isDepo ? '25' : '50');
        }
        if (cityEl) {
            cityEl.setAttribute('maxlength', isDepo ? '25' : '50');
        }
        if (passEl) {
            passEl.setAttribute('maxlength', isDepo ? '50' : '15');
            passEl.placeholder = isDepo ? 'Choose a password (4-50 chars)' : 'Choose a password (4-15 chars)';
        }
        if (mobileLabel) {
            mobileLabel.innerHTML = (isDepo ? 'Contact Number' : 'Mobile Number') + ' <span class="text-danger">*</span>';
        }
        if (addrLabel && addrEl) {
            addrLabel.innerHTML = (isDepo ? 'Depot / Office Address' : 'Residential Address') + ' <span class="text-danger">*</span>';
            addrEl.placeholder = isDepo ? 'Enter depot or office address' : 'Enter your complete address';
        }
        if (submitLabel) {
            submitLabel.textContent = isDepo ? 'Submit Depo Manager Request' : 'Create Passenger Account';
        }
    }

    if (roleSelect) {
        roleSelect.addEventListener('change', syncRoleFields);
        syncRoleFields();
    }
});
</script>

<?php include("footer.php"); ?>

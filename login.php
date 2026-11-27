<?php
require_once("connect.php");
require_once("auth_helpers.php");
ensure_session_started();

$old = consume_form_flash('login');
$login_error = $_SESSION['login_error'] ?? ($old['summary'] ?? null);
$register_success = $_SESSION['register_success'] ?? null;
$register_pending = $_SESSION['register_pending'] ?? null;
unset($_SESSION['login_error'], $_SESSION['register_success'], $_SESSION['register_pending']);

$loggedRole = current_logged_role();
$loggedDash = dashboard_for_role($loggedRole);

include("vheader.php");
?>

<section class="gsrtc-auth-section">
    <div class="container">
        <div class="gsrtc-auth-card">
            <div class="row no-gutters">
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="gsrtc-auth-visual" style="background-image: linear-gradient(160deg, rgba(0, 31, 77, 0.90) 0%, rgba(0, 71, 133, 0.85) 100%), url('images/img3.jpg');">
                        <div>
                            <span class="demo-badge mb-3" style="background: rgba(50, 202, 235, 0.22); color: #9be8fa;">
                                <i class="fa-solid fa-shield-halved mr-1"></i> Unified Smart Sign In
                            </span>
                            <h2>Welcome Back to GSRTC</h2>
                            <p>Sign in with your registered email and password. Our system automatically identifies your account role and routes you to the right dashboard.</p>

                            <ul class="auth-benefit-list">
                                <li><i class="fa-solid fa-wand-magic-sparkles"></i> Automatic role detection — no role dropdown</li>
                                <li><i class="fa-solid fa-ticket"></i> Passengers: search routes, pay &amp; download E-Tickets</li>
                                <li><i class="fa-solid fa-bus"></i> Approved Depo Managers &amp; Admins: dedicated panels</li>
                            </ul>
                        </div>
                        <div class="small" style="color: rgba(255,255,255,0.72);">
                            Gujarat State Road Transport Corporation &bull; Portal Access
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="gsrtc-auth-form-pane">
                        <div class="mb-4">
                            <h2 class="mb-1" style="color: var(--gsrtc-navy);">Sign In</h2>
                            <p class="text-muted small mb-0">Enter your credentials to continue to your dashboard.</p>
                        </div>

                        <?php if ($loggedRole !== null): ?>
                            <div class="alert alert-info d-flex align-items-center justify-content-between flex-wrap" style="gap: 10px;" role="alert">
                                <div>
                                    <i class="fa-solid fa-circle-info mr-1"></i>
                                    You are currently signed in as <strong><?php echo e(ucfirst($loggedRole)); ?></strong>.
                                </div>
                                <a href="<?php echo e($loggedDash); ?>" class="btn btn-sm btn-primary" style="background: var(--gsrtc-navy); border-color: var(--gsrtc-navy);">
                                    Go to Dashboard
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($register_success)): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fa-solid fa-circle-check mr-1"></i> <?php echo e($register_success); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($register_pending)): ?>
                            <div class="alert alert-warning" role="alert">
                                <i class="fa-solid fa-hourglass-half mr-1"></i> <?php echo e($register_pending); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($login_error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($login_error); ?>
                            </div>
                        <?php endif; ?>

                        <form action="login_check.php" method="post" class="gsrtc-validate">
                            <?php echo csrf_input_field(); ?>

                            <div class="form-group mb-3">
                                <label class="gsrtc-field-label" for="loginEmail">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       id="loginEmail"
                                       name="email"
                                       class="gsrtc-control"
                                       placeholder="Enter your registered email"
                                       value="<?php echo e(old_field($old, 'email')); ?>"
                                       autocomplete="email"
                                       required>
                                <div class="gsrtc-field-error"></div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="gsrtc-field-label" for="loginPassword">
                                    Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           id="loginPassword"
                                           name="password"
                                           class="form-control gsrtc-control"
                                           style="border-right: 0; border-radius: 10px 0 0 10px;"
                                           placeholder="Enter your password"
                                           autocomplete="current-password"
                                           required>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary"
                                                type="button"
                                                data-password-toggle="loginPassword"
                                                style="border-radius: 0 10px 10px 0; border-color: #d7e1ef;"
                                                aria-label="Toggle password visibility">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="gsrtc-field-error"></div>
                            </div>

                            <button type="submit" class="gsrtc-btn gsrtc-btn-navy btn-block mb-3" style="height: 48px;">
                                <i class="fa-solid fa-right-to-bracket"></i> Sign In
                            </button>

                            <div class="text-center pt-2 border-top">
                                <span class="text-muted small">Don't have an account?</span>
                                <a href="user_registration.php" class="small font-weight-bold ml-1" style="color: var(--gsrtc-navy);">
                                    Create an Account
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

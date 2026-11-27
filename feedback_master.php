<?php
require_once("auth_helpers.php");
include("rheader.php");
$feedback_success = $_SESSION['feedback_success'] ?? null;
$feedback_error = $_SESSION['feedback_error'] ?? null;
$flash = consume_form_flash('feedback');
unset($_SESSION['feedback_success'], $_SESSION['feedback_error']);
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-comment-dots mr-2"></i>Passenger Feedback</h1>
        <p>Tell us how we can improve your GSRTC travel and online booking experience.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card" style="max-width: 680px; margin: 0 auto;">
            <h4 class="mb-2" style="color: var(--gsrtc-navy);">Share Your Suggestions</h4>
            <p class="small text-muted mb-4">
                Submitting as <strong><?php echo e($logged_user_name); ?></strong>. Your feedback helps our depot and administration team improve bus services.
            </p>

            <?php if (!empty($feedback_success)): ?>
                <div class="alert alert-success" role="alert">
                    <i class="fa-solid fa-circle-check mr-1"></i> <?php echo e($feedback_success); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($feedback_error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> <?php echo e($feedback_error); ?>
                </div>
            <?php endif; ?>

            <form action="feedback_master_code.php" method="post" class="gsrtc-validate">
                <?php echo csrf_input_field(); ?>

                <div class="form-group mb-4">
                    <label class="gsrtc-field-label" for="feedbackMsg">
                        Your Feedback Message <span class="text-danger">*</span>
                    </label>
                    <textarea id="feedbackMsg" name="feedback_message" class="gsrtc-control <?php echo field_error($flash, 'feedback_message') ? 'is-invalid' : ''; ?>" rows="5"
                              placeholder="Do you have suggestions on what we can do to provide you with a better service? (5 to 150 characters)"
                              minlength="5" maxlength="150" required><?php echo e(old_field($flash, 'feedback_message')); ?></textarea>
                    <div class="gsrtc-field-error"><?php echo e(field_error($flash, 'feedback_message')); ?></div>
                </div>

                <button type="submit" name="save" class="gsrtc-btn gsrtc-btn-navy">
                    <i class="fa-solid fa-paper-plane"></i> Submit Feedback
                </button>
            </form>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

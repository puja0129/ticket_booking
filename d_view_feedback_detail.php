<?php
include("dheader.php");
include("connect.php");
require_once("auth_helpers.php");
$q = "SELECT f.*, u.user_name FROM feedback_master f LEFT JOIN user_master u ON f.user_id = u.user_id ORDER BY f.feedback_id DESC";
$res = mysqli_query($cn, $q);
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-comments mr-2"></i>Passenger Feedback</h1>
        <p>Review passenger suggestions and service comments.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card">
            <div class="table-responsive">
                <table class="table gsrtc-table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Passenger</th>
                            <th>Feedback Message</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($res && ($row = mysqli_fetch_assoc($res))): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$row['feedback_id']; ?></strong></td>
                                <td><strong><?php echo e($row['user_name'] ?? ('User #' . $row['user_id'])); ?></strong></td>
                                <td><?php echo e($row['feedback_message']); ?></td>
                                <td><?php echo e($row['feedback_date']); ?></td>
                                <td>
                                    <form action="feedback_delete_data.php" method="post" class="d-inline m-0"
                                          data-confirm="Delete feedback #<?php echo (int)$row['feedback_id']; ?>?"
                                          data-confirm-title="Delete Feedback">
                                        <?php echo csrf_input_field(); ?>
                                        <input type="hidden" name="feedback_id" value="<?php echo (int)$row['feedback_id']; ?>">
                                        <button type="submit" class="btn-table-delete border-0">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

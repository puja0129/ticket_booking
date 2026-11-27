<?php
include("dheader.php");
include("connect.php");
require_once("auth_helpers.php");
$res = mysqli_query($cn, "SELECT * FROM user_master ORDER BY user_id DESC");
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-users mr-2"></i>Registered Users</h1>
        <p>View registered passenger accounts across Gujarat.</p>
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
                            <th>Name</th>
                            <th>City &amp; Address</th>
                            <th>Pincode</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Gender</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($res && ($row = mysqli_fetch_assoc($res))): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$row['user_id']; ?></strong></td>
                                <td><strong><?php echo e($row['user_name']); ?></strong></td>
                                <td>
                                    <div><?php echo e($row['user_city']); ?></div>
                                    <small class="text-muted"><?php echo e($row['user_address']); ?></small>
                                </td>
                                <td><?php echo e($row['user_pincode']); ?></td>
                                <td><?php echo e($row['user_email']); ?></td>
                                <td><?php echo e($row['user_mobile']); ?></td>
                                <td><?php echo e($row['select_gender']); ?></td>
                                <td>
                                    <form action="user_delete_data.php" method="post" class="d-inline m-0"
                                          data-confirm="Delete passenger '<?php echo e($row['user_name']); ?>'?"
                                          data-confirm-title="Delete User">
                                        <?php echo csrf_input_field(); ?>
                                        <input type="hidden" name="user_id" value="<?php echo (int)$row['user_id']; ?>">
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

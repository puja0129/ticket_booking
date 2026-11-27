<?php
$admin_page_title = "Passenger Feedback";
$admin_active = "feedback";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Feedback', 'url' => '']
];
include("admin_header.php");

$q = "SELECT f.*, u.user_name FROM feedback_master f LEFT JOIN user_master u ON f.user_id = u.user_id ORDER BY f.feedback_id DESC";
$res = mysqli_query($cn, $q);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Passenger Feedback</h1>
        <p class="admin-page-subtitle">Review feedback and service suggestions submitted by passengers.</p>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-comments mr-2"></i>Submitted Feedback</h2>
        <input type="text" id="fbFilterInput" class="admin-control" style="max-width: 280px; padding: 7px 12px;" placeholder="Filter feedback...">
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table" id="fbTable">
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
                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><strong>#<?php echo (int)$row['feedback_id']; ?></strong></td>
                            <td><strong><?php echo e($row['user_name'] ?? ('User #' . $row['user_id'])); ?></strong></td>
                            <td><?php echo e($row['feedback_message']); ?></td>
                            <td><?php echo e($row['feedback_date']); ?></td>
                            <td>
                                <form action="feedback_delete_data.php" method="post" class="m-0"
                                      data-confirm="Delete feedback #<?php echo (int)$row['feedback_id']; ?>?"
                                      data-confirm-title="Delete Feedback">
                                    <?php echo csrf_input_field(); ?>
                                    <input type="hidden" name="feedback_id" value="<?php echo (int)$row['feedback_id']; ?>">
                                    <button type="submit" class="adm-btn adm-btn-danger">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No feedback submitted yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('fbFilterInput');
    var tbl = document.getElementById('fbTable');
    if (inp && tbl) {
        inp.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            tbl.querySelectorAll('tbody tr').forEach(function (tr) {
                tr.style.display = tr.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
            });
        });
    }
});
</script>

<?php include("admin_footer.php"); ?>

<?php
$admin_page_title = "Registered Passengers";
$admin_active = "passengers";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Passengers', 'url' => '']
];
include("admin_header.php");

$res = mysqli_query($cn, "SELECT * FROM user_master ORDER BY user_id DESC");
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Registered Passengers</h1>
        <p class="admin-page-subtitle">View, update, or remove registered passenger accounts.</p>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-users mr-2"></i>Passenger Accounts</h2>
        <input type="text" id="userFilterInput" class="admin-control" style="max-width: 280px; padding: 7px 12px;" placeholder="Filter passengers...">
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table" id="userTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>City &amp; Address</th>
                    <th>Pincode</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Gender</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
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
                            <td><span class="adm-pill adm-pill-cyan"><?php echo e($row['select_gender']); ?></span></td>
                            <td>
                                <div class="d-flex align-items-center" style="gap: 8px;">
                                    <a href="user_edit_data.php?user_id=<?php echo (int)$row['user_id']; ?>" class="adm-btn adm-btn-edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <form action="user_delete_data.php" method="post" class="m-0"
                                          data-confirm="Delete passenger account '<?php echo e($row['user_name']); ?>' (#<?php echo (int)$row['user_id']; ?>)?"
                                          data-confirm-title="Delete Passenger Account">
                                        <?php echo csrf_input_field(); ?>
                                        <input type="hidden" name="user_id" value="<?php echo (int)$row['user_id']; ?>">
                                        <button type="submit" class="adm-btn adm-btn-danger">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No registered passengers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('userFilterInput');
    var tbl = document.getElementById('userTable');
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

<?php
$admin_page_title = "Bus Types";
$admin_active = "bus_types";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Bus Types', 'url' => '']
];
include("admin_header.php");

$res = mysqli_query($cn, "SELECT * FROM bus_type_master ORDER BY bt_id ASC");
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Bus Types</h1>
        <p class="admin-page-subtitle">Manage GSRTC bus classes and service descriptions.</p>
    </div>
    <a href="bus_type_master.php" class="adm-btn adm-btn-navy"><i class="fa-solid fa-plus"></i> Add Bus Type</a>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-bus mr-2"></i>All Bus Categories</h2>
        <input type="text" id="btFilterInput" class="admin-control" style="max-width: 280px; padding: 7px 12px;" placeholder="Filter bus types...">
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table" id="btTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bus Type Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><strong>#<?php echo (int)$row['bt_id']; ?></strong></td>
                            <td><span class="adm-pill adm-pill-navy"><?php echo e($row['bt_name']); ?></span></td>
                            <td><?php echo e($row['bt_description']); ?></td>
                            <td>
                                <div class="d-flex align-items-center" style="gap: 8px;">
                                    <a href="bus_type_edit_data.php?bt_id=<?php echo (int)$row['bt_id']; ?>" class="adm-btn adm-btn-edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <form action="bus_type_delete_data.php" method="post" class="m-0"
                                          data-confirm="Are you sure you want to delete bus type '<?php echo e($row['bt_name']); ?>'?"
                                          data-confirm-title="Delete Bus Type">
                                        <?php echo csrf_input_field(); ?>
                                        <input type="hidden" name="bt_id" value="<?php echo (int)$row['bt_id']; ?>">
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
                        <td colspan="4" class="text-center text-muted py-4">No bus types found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('btFilterInput');
    var tbl = document.getElementById('btTable');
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

<?php
$admin_page_title = "Bus Routes";
$admin_active = "routes";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Routes', 'url' => '']
];
include("admin_header.php");

$res = mysqli_query($cn, "SELECT * FROM route_master ORDER BY route_id ASC");
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">All Bus Routes</h1>
        <p class="admin-page-subtitle">View, filter, edit, or delete configured GSRTC routes.</p>
    </div>
    <a href="route_master.php" class="adm-btn adm-btn-navy"><i class="fa-solid fa-plus"></i> Add Route</a>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-route mr-2"></i>Route Directory</h2>
        <input type="text" id="routeFilterInput" class="admin-control" style="max-width: 300px; padding: 7px 12px;" placeholder="Filter by route, city, or stops...">
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table" id="routeTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Route Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Description / Via</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><strong>#<?php echo (int)$row['route_id']; ?></strong></td>
                            <td><strong><?php echo e($row['route_name']); ?></strong></td>
                            <td><?php echo e($row['route_from_place']); ?></td>
                            <td><?php echo e($row['route_to_place']); ?></td>
                            <td class="small text-muted"><?php echo e($row['route_description']); ?></td>
                            <td>
                                <div class="d-flex align-items-center" style="gap: 8px;">
                                    <a href="route_edit_data.php?route_id=<?php echo (int)$row['route_id']; ?>" class="adm-btn adm-btn-edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <form action="route_delete_data.php" method="post" class="m-0"
                                          data-confirm="Delete route '<?php echo e($row['route_name']); ?>'? Any schedules linked to this route may lose route references."
                                          data-confirm-title="Delete Route">
                                        <?php echo csrf_input_field(); ?>
                                        <input type="hidden" name="route_id" value="<?php echo (int)$row['route_id']; ?>">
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
                        <td colspan="6" class="text-center text-muted py-4">No routes found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('routeFilterInput');
    var tbl = document.getElementById('routeTable');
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

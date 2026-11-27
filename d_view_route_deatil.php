<?php
include("dheader.php");
include("connect.php");
require_once("auth_helpers.php");
$res = mysqli_query($cn, "SELECT * FROM route_master ORDER BY route_id ASC");
?>

<section class="gsrtc-page-banner">
    <div class="container d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
        <div>
            <h1><i class="fa-solid fa-route mr-2"></i>Route Directory</h1>
            <p>View, filter, edit, or remove GSRTC routes.</p>
        </div>
        <a href="d_route_master.php" class="gsrtc-btn gsrtc-btn-cyan"><i class="fa-solid fa-plus"></i> Add Route</a>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card">
            <div class="row align-items-center mb-3">
                <div class="col-md-6 mb-2 mb-md-0">
                    <h4 class="mb-0" style="color: var(--gsrtc-navy);">Configured Routes</h4>
                </div>
                <div class="col-md-6">
                    <div class="gsrtc-input-wrap">
                        <i class="fa-solid fa-magnifying-glass gsrtc-input-icon"></i>
                        <input type="text" id="dRouteFilter" class="gsrtc-control gsrtc-control-icon" placeholder="Filter routes...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table gsrtc-table table-hover" id="dRouteTable">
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
                        <?php while ($res && ($row = mysqli_fetch_assoc($res))): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$row['route_id']; ?></strong></td>
                                <td><strong><?php echo e($row['route_name']); ?></strong></td>
                                <td><?php echo e($row['route_from_place']); ?></td>
                                <td><?php echo e($row['route_to_place']); ?></td>
                                <td class="small text-muted"><?php echo e($row['route_description']); ?></td>
                                <td>
                                    <div class="action-btn-group">
                                        <a href="d_route_edit_data.php?route_id=<?php echo (int)$row['route_id']; ?>" class="btn-table-edit">
                                            <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <form action="d_route_delete_data.php" method="post" class="d-inline m-0"
                                              data-confirm="Delete route '<?php echo e($row['route_name']); ?>'?"
                                              data-confirm-title="Delete Route">
                                            <?php echo csrf_input_field(); ?>
                                            <input type="hidden" name="route_id" value="<?php echo (int)$row['route_id']; ?>">
                                            <button type="submit" class="btn-table-delete border-0">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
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
<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('dRouteFilter');
    var tbl = document.getElementById('dRouteTable');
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

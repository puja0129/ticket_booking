<?php
$admin_page_title = "Depo Managers";
$admin_active = "depo_managers";
$admin_breadcrumb = [
    ['label' => 'Dashboard', 'url' => 'admin_page.php'],
    ['label' => 'Depo Managers', 'url' => '']
];
include("admin_header.php");
ensure_depo_approval_column($cn);

$res = mysqli_query(
    $cn,
    "SELECT * FROM depo_manager
     ORDER BY FIELD(dm_status, 'PENDING', 'APPROVED', 'REJECTED'), dm_id DESC"
);

$pendingRes = mysqli_query($cn, "SELECT COUNT(*) AS c FROM depo_manager WHERE dm_status = 'PENDING'");
$pendingRow = $pendingRes ? mysqli_fetch_assoc($pendingRes) : null;
$pendingCount = (int)($pendingRow['c'] ?? 0);
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Depo Managers</h1>
        <p class="admin-page-subtitle">Manage depot manager accounts, review registration requests, and control access.</p>
    </div>
    <a href="depo_manager.php" class="adm-btn adm-btn-navy"><i class="fa-solid fa-plus"></i> Add Depo Manager</a>
</div>

<?php if ($pendingCount > 0): ?>
    <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap mb-4" style="border-radius: 12px;" role="alert">
        <div>
            <i class="fa-solid fa-hourglass-half mr-2"></i>
            <strong><?php echo $pendingCount; ?> Depo Manager request(s) awaiting approval.</strong>
            Public applicants cannot sign in until approved by an Administrator.
        </div>
    </div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title"><i class="fa-solid fa-user-tie mr-2"></i>All Depo Managers</h2>
        <input type="text" id="dmFilterInput" class="admin-control" style="max-width: 280px; padding: 7px 12px;" placeholder="Filter managers or status...">
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table" id="dmTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Depot</th>
                    <th>City &amp; Address</th>
                    <th>Pincode</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($res)):
                        $st = strtoupper(trim((string)($row['dm_status'] ?? 'APPROVED')));
                        $stPill = $st === 'APPROVED' ? 'adm-pill-green' : ($st === 'PENDING' ? 'adm-pill-amber' : 'adm-pill-red');
                    ?>
                        <tr>
                            <td><strong>#<?php echo (int)$row['dm_id']; ?></strong></td>
                            <td><strong><?php echo e($row['dm_name']); ?></strong></td>
                            <td><span class="adm-pill adm-pill-navy"><?php echo e($row['dm_deponame']); ?></span></td>
                            <td>
                                <div><?php echo e($row['dm_city']); ?></div>
                                <small class="text-muted"><?php echo e($row['dm_address']); ?></small>
                            </td>
                            <td><?php echo e($row['dm_pincode']); ?></td>
                            <td><?php echo e($row['dm_contactno']); ?></td>
                            <td><?php echo e($row['dm_email']); ?></td>
                            <td><span class="adm-pill <?php echo $stPill; ?>"><?php echo e($st); ?></span></td>
                            <td>
                                <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                    <?php if ($st !== 'APPROVED'): ?>
                                        <form action="dm_approval_code.php" method="post" class="m-0"
                                              data-confirm="Approve Depo Manager '<?php echo e($row['dm_name']); ?>' (<?php echo e($row['dm_deponame']); ?>) for portal login?"
                                              data-confirm-title="Approve Depo Manager"
                                              data-confirm-btn="Yes, Approve"
                                              data-confirm-variant="navy">
                                            <?php echo csrf_input_field(); ?>
                                            <input type="hidden" name="dm_id" value="<?php echo (int)$row['dm_id']; ?>">
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" class="adm-btn" style="background: rgba(22,163,74,.14); color: #15803d; padding: 6px 11px; font-size: 0.79rem; border-radius: 8px;">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($st === 'PENDING'): ?>
                                        <form action="dm_approval_code.php" method="post" class="m-0"
                                              data-confirm="Decline Depo Manager registration request for '<?php echo e($row['dm_name']); ?>'?"
                                              data-confirm-title="Decline Request"
                                              data-confirm-btn="Decline">
                                            <?php echo csrf_input_field(); ?>
                                            <input type="hidden" name="dm_id" value="<?php echo (int)$row['dm_id']; ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="adm-btn" style="background: rgba(217,119,6,.14); color: #b45309; padding: 6px 11px; font-size: 0.79rem; border-radius: 8px;">
                                                <i class="fa-solid fa-ban"></i> Reject
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <a href="dm_edit_data.php?dm_id=<?php echo (int)$row['dm_id']; ?>" class="adm-btn adm-btn-edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>
                                    <form action="dm_delete_data.php" method="post" class="m-0"
                                          data-confirm="Delete Depo Manager '<?php echo e($row['dm_name']); ?>' (<?php echo e($row['dm_deponame']); ?>)?"
                                          data-confirm-title="Delete Depo Manager">
                                        <?php echo csrf_input_field(); ?>
                                        <input type="hidden" name="dm_id" value="<?php echo (int)$row['dm_id']; ?>">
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
                        <td colspan="9" class="text-center text-muted py-4">No depot managers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var inp = document.getElementById('dmFilterInput');
    var tbl = document.getElementById('dmTable');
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

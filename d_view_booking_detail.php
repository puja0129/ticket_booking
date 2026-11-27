<?php
include("dheader.php");
include("connect.php");

$q = "SELECT b.*, u.user_name, r.route_name, p.transaction_id, p.payment_method, p.payment_status
      FROM booking_master b
      LEFT JOIN user_master u ON b.user_id = u.user_id
      LEFT JOIN time_table_master t ON b.tt_id = t.tt_id
      LEFT JOIN route_master r ON t.route_id = r.route_id
      LEFT JOIN payment_master p ON p.payment_id = (
          SELECT p2.payment_id FROM payment_master p2
          WHERE p2.booking_id = b.booking_id
          ORDER BY (p2.payment_status = 'SUCCESS') DESC, p2.payment_id DESC
          LIMIT 1
      )
      ORDER BY b.booking_id DESC";
$res = mysqli_query($cn, $q);
?>

<section class="gsrtc-page-banner">
    <div class="container">
        <h1><i class="fa-solid fa-ticket mr-2"></i>Booking Details</h1>
        <p>Review passenger bookings and payment transaction status across schedules.</p>
    </div>
</section>

<section class="gsrtc-section-compact">
    <div class="container">
        <div class="gsrtc-surface-card">
            <div class="table-responsive">
                <table class="table gsrtc-table table-hover">
                    <thead>
                        <tr>
                            <th>booking id</th>
                            <th>tt id</th>
                            <th>user id</th>
                            <th>no of adult</th>
                            <th>no of child</th>
                            <th>single lady</th>
                            <th>bookingcurrentday</th>
                            <th>bookingdate</th>
                            <th>totalfair</th>
                            <th>transaction id</th>
                            <th>payment method</th>
                            <th>payment status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($res && ($row = mysqli_fetch_assoc($res))): ?>
                            <tr>
                                <td><strong>#<?php echo htmlspecialchars((string)$row['booking_id'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td>
                                    #<?php echo htmlspecialchars((string)$row['tt_id'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if (!empty($row['route_name'])): ?>
                                        <div class="small text-muted"><?php echo htmlspecialchars((string)$row['route_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    #<?php echo htmlspecialchars((string)$row['user_id'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if (!empty($row['user_name'])): ?>
                                        <div class="small text-muted"><?php echo htmlspecialchars((string)$row['user_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars((string)$row['adult'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$row['child'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo $row['single_lady'] === '1' ? 'Yes' : 'No'; ?></td>
                                <td><?php echo htmlspecialchars((string)$row['booking_day'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars((string)$row['booking_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><strong>&#8377;<?php echo htmlspecialchars((string)$row['total_fair'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?php echo !empty($row['transaction_id']) ? '<code>' . htmlspecialchars((string)$row['transaction_id'], ENT_QUOTES, 'UTF-8') . '</code>' : '-'; ?></td>
                                <td><?php echo !empty($row['payment_method']) ? htmlspecialchars((string)$row['payment_method'], ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                                <td>
                                    <?php $st = !empty($row['payment_status']) ? $row['payment_status'] : 'LEGACY'; ?>
                                    <span class="status-badge <?php echo $st === 'SUCCESS' ? 'status-success' : ($st === 'FAILED' ? 'status-failed' : 'status-legacy'); ?>">
                                        <?php echo htmlspecialchars($st, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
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

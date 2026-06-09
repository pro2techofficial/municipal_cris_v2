<?php
include "../config/db.php";
$page_title="Payments";
include "../includes/header.php"; include "../includes/sidebar.php"; include "../includes/topbar.php";
$payments=mysqli_query($conn,"SELECT payments.*, certificate_requests.reference_no, certificate_requests.requester_name FROM payments INNER JOIN certificate_requests ON payments.request_id=certificate_requests.id ORDER BY payments.id DESC");
?>
<div class="panel">
<div class="text-end mb-3"><a class="btn btn-orange" href="form.php">Receive Payment</a></div>
<table class="table table-bordered table-hover">
<thead><tr><th>OR No.</th><th>Reference No.</th><th>Requester</th><th>Amount</th><th>Cashier</th><th>Date</th></tr></thead>
<tbody>
<?php while($p=mysqli_fetch_assoc($payments)): ?>
<tr><td><?php echo $p['or_no']; ?></td><td><?php echo $p['reference_no']; ?></td><td><?php echo htmlspecialchars($p['requester_name']); ?></td><td>₱<?php echo number_format($p['amount'],2); ?></td><td><?php echo htmlspecialchars($p['cashier']); ?></td><td><?php echo $p['payment_date']; ?></td></tr>
<?php endwhile; ?>
</tbody></table>
</div>
<?php include "../includes/footer.php"; ?>

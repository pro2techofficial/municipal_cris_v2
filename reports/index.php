<?php
include "../config/db.php";
$page_title="Summary Report";
include "../includes/header.php"; include "../includes/sidebar.php"; include "../includes/topbar.php";
function t($conn,$sql){return mysqli_fetch_assoc(mysqli_query($conn,$sql))['total'];}
$birth=t($conn,"SELECT COUNT(*) total FROM civil_records WHERE record_type='Birth'");
$marriage=t($conn,"SELECT COUNT(*) total FROM civil_records WHERE record_type='Marriage'");
$death=t($conn,"SELECT COUNT(*) total FROM civil_records WHERE record_type='Death'");
$requests=t($conn,"SELECT COUNT(*) total FROM certificate_requests");
$released=t($conn,"SELECT COUNT(*) total FROM certificate_requests WHERE status='Released'");
$revenue=mysqli_fetch_assoc(mysqli_query($conn,"SELECT IFNULL(SUM(amount),0) total FROM payments"))['total'];
?>
<div class="panel">
<h4 class="text-center">Municipal Civil Registry Office</h4>
<p class="text-center">Civil Registry Summary Report</p><hr>
<table class="table table-bordered">
<tr><th>Total Birth Records</th><td><?php echo $birth; ?></td></tr>
<tr><th>Total Marriage Records</th><td><?php echo $marriage; ?></td></tr>
<tr><th>Total Death Records</th><td><?php echo $death; ?></td></tr>
<tr><th>Total Certificate Requests</th><td><?php echo $requests; ?></td></tr>
<tr><th>Released Requests</th><td><?php echo $released; ?></td></tr>
<tr><th>Total Revenue</th><td>₱<?php echo number_format($revenue,2); ?></td></tr>
</table>
<button class="btn btn-orange no-print" onclick="window.print()">Print Report</button>
</div>
<?php include "../includes/footer.php"; ?>

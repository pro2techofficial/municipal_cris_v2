<?php
include "../config/db.php";
$page_title="Certificate Requests";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/topbar.php";
$records=mysqli_query($conn,"SELECT * FROM certificate_requests ORDER BY id DESC");
?>
<div class="panel">
<div class="text-end mb-3"><a class="btn btn-orange" href="form.php">New Certificate Request</a></div>
<table class="table table-bordered table-hover">
<thead><tr><th>Reference No.</th><th>Requester</th><th>Type</th><th>Registry No.</th><th>Purpose</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
<tbody>
<?php while($r=mysqli_fetch_assoc($records)): ?>
<tr>
<td><?php echo $r['reference_no']; ?></td>
<td><?php echo htmlspecialchars($r['requester_name']); ?></td>
<td><?php echo $r['certificate_type']; ?></td>
<td><?php echo htmlspecialchars($r['registry_no']); ?></td>
<td><?php echo htmlspecialchars($r['purpose']); ?></td>
<td><span class="badge bg-warning text-dark"><?php echo $r['status']; ?></span></td>
<td><?php echo $r['request_date']; ?></td>
<td><a class="btn btn-sm btn-primary" href="form.php?id=<?php echo $r['id']; ?>">Update</a> <a onclick="return confirm('Delete request?')" class="btn btn-sm btn-danger" href="delete.php?id=<?php echo $r['id']; ?>">Delete</a></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<?php include "../includes/footer.php"; ?>

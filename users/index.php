<?php
include "../config/db.php";
$page_title="Users Management";
include "../includes/header.php"; include "../includes/sidebar.php"; include "../includes/topbar.php";
$users=mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
?>
<div class="panel">
<table class="table table-bordered table-hover">
<thead><tr><th>Full Name</th><th>Username</th><th>Role</th><th>Status</th><th>Date Created</th></tr></thead>
<tbody>
<?php while($u=mysqli_fetch_assoc($users)): ?>
<tr><td><?php echo htmlspecialchars($u['fullname']); ?></td><td><?php echo htmlspecialchars($u['username']); ?></td><td><?php echo htmlspecialchars($u['role']); ?></td><td><span class="badge bg-success"><?php echo $u['status']; ?></span></td><td><?php echo $u['created_at']; ?></td></tr>
<?php endwhile; ?>
</tbody></table>
</div>
<?php include "../includes/footer.php"; ?>

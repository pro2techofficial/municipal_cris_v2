<?php
include "../config/db.php";
$type = $_GET['type'] ?? 'Birth';
if(!in_array($type,['Birth','Marriage','Death'])) $type='Birth';
$page_title = "$type Records";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/topbar.php";

$search = clean($conn, $_GET['search'] ?? '');
$sql = "SELECT * FROM civil_records WHERE record_type='$type'";
if($search!=''){
    $sql .= " AND (registry_no LIKE '%$search%' OR person_name LIKE '%$search%' OR event_place LIKE '%$search%')";
}
$sql .= " ORDER BY id DESC";
$records = mysqli_query($conn,$sql);
?>
<div class="panel">
    <div class="d-flex justify-content-between mb-3">
        <form method="GET" class="d-flex" style="max-width:460px;width:100%;">
            <input type="hidden" name="type" value="<?php echo $type; ?>">
            <input class="form-control me-2" name="search" placeholder="Search record..." value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn btn-primary">Search</button>
        </form>
        <a class="btn btn-orange" href="form.php?type=<?php echo $type; ?>">Add <?php echo $type; ?> Record</a>
    </div>
    <table class="table table-bordered table-hover">
        <thead><tr><th>Registry No.</th><th>Name</th><th>Date</th><th>Place</th><th>Status</th><th width="230">Action</th></tr></thead>
        <tbody>
        <?php while($row=mysqli_fetch_assoc($records)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['registry_no']); ?></td>
                <td><?php echo htmlspecialchars($row['person_name']); ?></td>
                <td><?php echo $row['event_date']; ?></td>
                <td><?php echo htmlspecialchars($row['event_place']); ?></td>
                <td><span class="badge bg-primary"><?php echo htmlspecialchars($row['status']); ?></span></td>
                <td>
                    <a class="btn btn-sm btn-info" href="view.php?id=<?php echo $row['id']; ?>">Print</a>
                    <a class="btn btn-sm btn-primary" href="form.php?id=<?php echo $row['id']; ?>&type=<?php echo $type; ?>">Edit</a>
                    <a class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')" href="delete.php?id=<?php echo $row['id']; ?>&type=<?php echo $type; ?>">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include "../includes/footer.php"; ?>

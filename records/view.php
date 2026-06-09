<?php
include "../config/db.php";
$id=intval($_GET['id']);
$row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM civil_records WHERE id=$id"));
$page_title="Print Record";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/topbar.php";
?>
<div class="panel print-box">
    <h3 class="text-center">Republic of the Philippines</h3>
    <h5 class="text-center">Municipal Civil Registry Office</h5>
    <p class="text-center">Civil Registry Information System</p><hr>
    <h4 class="text-center text-primary">Certificate of <?php echo $row['record_type']; ?> Record</h4><br>
    <p><b>Registry Number:</b> <?php echo htmlspecialchars($row['registry_no']); ?></p>
    <p><b>Name:</b> <?php echo htmlspecialchars($row['person_name']); ?></p>
    <p><b>Date:</b> <?php echo $row['event_date']; ?></p>
    <p><b>Place:</b> <?php echo htmlspecialchars($row['event_place']); ?></p>
    <p><b>Sex:</b> <?php echo htmlspecialchars($row['sex']); ?></p>
    <p><b>Father Name:</b> <?php echo htmlspecialchars($row['father_name']); ?></p>
    <p><b>Mother Name:</b> <?php echo htmlspecialchars($row['mother_name']); ?></p>
    <p><b>Spouse Name:</b> <?php echo htmlspecialchars($row['spouse_name']); ?></p>
    <p><b>Details:</b> <?php echo htmlspecialchars($row['cause_of_death']); ?></p>
    <p><b>Remarks:</b> <?php echo htmlspecialchars($row['remarks']); ?></p>
    <br><br><p class="text-end"><b>Municipal Civil Registrar</b></p>
    <button class="btn btn-orange no-print" onclick="window.print()">Print</button>
    <a class="btn btn-secondary no-print" href="index.php?type=<?php echo $row['record_type']; ?>">Back</a>
</div>
<?php include "../includes/footer.php"; ?>

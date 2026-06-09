<?php
include "../config/db.php";
$id = intval($_GET['id'] ?? 0);
$type = $_GET['type'] ?? 'Birth';
if(!in_array($type,['Birth','Marriage','Death'])) $type='Birth';

$record = ['registry_no'=>'','person_name'=>'','event_date'=>'','event_place'=>'','sex'=>'','father_name'=>'','mother_name'=>'','spouse_name'=>'','cause_of_death'=>'','remarks'=>'','status'=>'Registered'];
if($id){
    $q=mysqli_query($conn,"SELECT * FROM civil_records WHERE id=$id");
    $record=mysqli_fetch_assoc($q);
    $type=$record['record_type'];
}
$page_title = ($id ? "Edit" : "Add") . " $type Record";
include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/topbar.php";

if(isset($_POST['save'])){
    $registry_no=clean($conn,$_POST['registry_no']);
    $person_name=clean($conn,$_POST['person_name']);
    $event_date=clean($conn,$_POST['event_date']);
    $event_place=clean($conn,$_POST['event_place']);
    $sex=clean($conn,$_POST['sex']);
    $father_name=clean($conn,$_POST['father_name']);
    $mother_name=clean($conn,$_POST['mother_name']);
    $spouse_name=clean($conn,$_POST['spouse_name']);
    $cause_of_death=clean($conn,$_POST['cause_of_death']);
    $remarks=clean($conn,$_POST['remarks']);
    $status=clean($conn,$_POST['status']);
    if($id){
        mysqli_query($conn,"UPDATE civil_records SET registry_no='$registry_no', person_name='$person_name', event_date='$event_date', event_place='$event_place', sex='$sex', father_name='$father_name', mother_name='$mother_name', spouse_name='$spouse_name', cause_of_death='$cause_of_death', remarks='$remarks', status='$status' WHERE id=$id");
    } else {
        mysqli_query($conn,"INSERT INTO civil_records(record_type,registry_no,person_name,event_date,event_place,sex,father_name,mother_name,spouse_name,cause_of_death,remarks,status) VALUES('$type','$registry_no','$person_name','$event_date','$event_place','$sex','$father_name','$mother_name','$spouse_name','$cause_of_death','$remarks','$status')");
    }
    header("Location: index.php?type=$type"); exit();
}
?>
<div class="panel">
<form method="POST">
<div class="row">
    <div class="col-md-4 mb-3"><label>Registry Number</label><input class="form-control" name="registry_no" value="<?php echo htmlspecialchars($record['registry_no']); ?>" required></div>
    <div class="col-md-8 mb-3"><label>Name</label><input class="form-control" name="person_name" value="<?php echo htmlspecialchars($record['person_name']); ?>" required></div>
    <div class="col-md-4 mb-3"><label>Event Date</label><input type="date" class="form-control" name="event_date" value="<?php echo $record['event_date']; ?>" required></div>
    <div class="col-md-8 mb-3"><label>Event Place</label><input class="form-control" name="event_place" value="<?php echo htmlspecialchars($record['event_place']); ?>" required></div>
    <div class="col-md-3 mb-3"><label>Sex</label><select class="form-select" name="sex"><option value="">N/A</option><option <?php if($record['sex']=='Male')echo'selected'; ?>>Male</option><option <?php if($record['sex']=='Female')echo'selected'; ?>>Female</option></select></div>
    <div class="col-md-3 mb-3"><label>Status</label><select class="form-select" name="status"><option>Registered</option><option <?php if($record['status']=='For Verification')echo'selected'; ?>>For Verification</option><option <?php if($record['status']=='Delayed Registration')echo'selected'; ?>>Delayed Registration</option></select></div>
    <div class="col-md-6 mb-3"><label>Spouse Name / Wife Name</label><input class="form-control" name="spouse_name" value="<?php echo htmlspecialchars($record['spouse_name']); ?>"></div>
    <div class="col-md-6 mb-3"><label>Father Name</label><input class="form-control" name="father_name" value="<?php echo htmlspecialchars($record['father_name']); ?>"></div>
    <div class="col-md-6 mb-3"><label>Mother Name</label><input class="form-control" name="mother_name" value="<?php echo htmlspecialchars($record['mother_name']); ?>"></div>
    <div class="col-md-12 mb-3"><label>Cause of Death / Details</label><input class="form-control" name="cause_of_death" value="<?php echo htmlspecialchars($record['cause_of_death']); ?>"></div>
    <div class="col-md-12 mb-3"><label>Remarks</label><textarea class="form-control" name="remarks"><?php echo htmlspecialchars($record['remarks']); ?></textarea></div>
</div>
<button class="btn btn-orange" name="save">Save Record</button>
<a class="btn btn-secondary" href="index.php?type=<?php echo $type; ?>">Cancel</a>
</form>
</div>
<?php include "../includes/footer.php"; ?>

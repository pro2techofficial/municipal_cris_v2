<?php
include "../config/db.php";
$id=intval($_GET['id'] ?? 0);
$request=['requester_name'=>'','certificate_type'=>'Birth','registry_no'=>'','purpose'=>'','status'=>'Pending','request_date'=>date('Y-m-d'),'release_date'=>''];
if($id){$request=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM certificate_requests WHERE id=$id"));}
$page_title=$id?'Update Certificate Request':'New Certificate Request';
include "../includes/header.php"; include "../includes/sidebar.php"; include "../includes/topbar.php";
if(isset($_POST['save'])){
    $requester_name=clean($conn,$_POST['requester_name']); $certificate_type=clean($conn,$_POST['certificate_type']); $registry_no=clean($conn,$_POST['registry_no']);
    $purpose=clean($conn,$_POST['purpose']); $status=clean($conn,$_POST['status']); $request_date=clean($conn,$_POST['request_date']); $release_date=clean($conn,$_POST['release_date']);
    if($id){
        mysqli_query($conn,"UPDATE certificate_requests SET requester_name='$requester_name',certificate_type='$certificate_type',registry_no='$registry_no',purpose='$purpose',status='$status',request_date='$request_date',release_date='$release_date' WHERE id=$id");
    }else{
        $ref="CR-".date("Y")."-".rand(10000,99999);
        mysqli_query($conn,"INSERT INTO certificate_requests(reference_no,requester_name,certificate_type,registry_no,purpose,status,request_date,release_date) VALUES('$ref','$requester_name','$certificate_type','$registry_no','$purpose','$status','$request_date','$release_date')");
    }
    header("Location: index.php"); exit();
}
?>
<div class="panel">
<form method="POST">
<div class="row">
<div class="col-md-6 mb-3"><label>Requester Name</label><input class="form-control" name="requester_name" value="<?php echo htmlspecialchars($request['requester_name']); ?>" required></div>
<div class="col-md-3 mb-3"><label>Certificate Type</label><select class="form-select" name="certificate_type"><?php foreach(['Birth','Marriage','Death','Certification'] as $t): ?><option <?php if($request['certificate_type']==$t)echo'selected'; ?>><?php echo $t; ?></option><?php endforeach; ?></select></div>
<div class="col-md-3 mb-3"><label>Registry No.</label><input class="form-control" name="registry_no" value="<?php echo htmlspecialchars($request['registry_no']); ?>" required></div>
<div class="col-md-12 mb-3"><label>Purpose</label><input class="form-control" name="purpose" value="<?php echo htmlspecialchars($request['purpose']); ?>"></div>
<div class="col-md-4 mb-3"><label>Status</label><select class="form-select" name="status"><?php foreach(['Pending','Under Verification','Approved','For Payment','For Printing','Ready for Release','Released'] as $s): ?><option <?php if($request['status']==$s)echo'selected'; ?>><?php echo $s; ?></option><?php endforeach; ?></select></div>
<div class="col-md-4 mb-3"><label>Request Date</label><input type="date" class="form-control" name="request_date" value="<?php echo $request['request_date']; ?>"></div>
<div class="col-md-4 mb-3"><label>Release Date</label><input type="date" class="form-control" name="release_date" value="<?php echo $request['release_date']; ?>"></div>
</div>
<button class="btn btn-orange" name="save">Save Request</button>
<a class="btn btn-secondary" href="index.php">Cancel</a>
</form>
</div>
<?php include "../includes/footer.php"; ?>

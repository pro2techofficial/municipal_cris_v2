<?php
include "../config/db.php";
$page_title="Receive Payment";
include "../includes/header.php"; include "../includes/sidebar.php"; include "../includes/topbar.php";
$requests=mysqli_query($conn,"SELECT * FROM certificate_requests ORDER BY id DESC");
if(isset($_POST['save'])){
    $request_id=intval($_POST['request_id']); $or_no=clean($conn,$_POST['or_no']); $amount=clean($conn,$_POST['amount']); $cashier=clean($conn,$_POST['cashier']); $payment_date=clean($conn,$_POST['payment_date']);
    mysqli_query($conn,"INSERT INTO payments(request_id,or_no,amount,cashier,payment_date) VALUES($request_id,'$or_no','$amount','$cashier','$payment_date')");
    mysqli_query($conn,"UPDATE certificate_requests SET status='Approved' WHERE id=$request_id");
    header("Location: index.php"); exit();
}
?>
<div class="panel">
<form method="POST">
<div class="row">
<div class="col-md-8 mb-3"><label>Certificate Request</label><select class="form-select" name="request_id" required><option value="">Select Request</option><?php while($r=mysqli_fetch_assoc($requests)): ?><option value="<?php echo $r['id']; ?>"><?php echo $r['reference_no']; ?> - <?php echo htmlspecialchars($r['requester_name']); ?> - <?php echo $r['certificate_type']; ?></option><?php endwhile; ?></select></div>
<div class="col-md-4 mb-3"><label>OR Number</label><input class="form-control" name="or_no" required></div>
<div class="col-md-4 mb-3"><label>Amount</label><input type="number" step="0.01" class="form-control" name="amount" required></div>
<div class="col-md-4 mb-3"><label>Cashier</label><input class="form-control" name="cashier" value="<?php echo htmlspecialchars($_SESSION['fullname']); ?>" required></div>
<div class="col-md-4 mb-3"><label>Payment Date</label><input type="date" class="form-control" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required></div>
</div>
<button class="btn btn-orange" name="save">Save Payment</button>
<a class="btn btn-secondary" href="index.php">Cancel</a>
</form>
</div>
<?php include "../includes/footer.php"; ?>

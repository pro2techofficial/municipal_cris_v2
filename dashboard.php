<?php
include "config/db.php";
$page_title = "Dashboard";
include "includes/header.php";
include "includes/sidebar.php";
include "includes/topbar.php";

function total($conn,$sql){ return mysqli_fetch_assoc(mysqli_query($conn,$sql))['total']; }

$birth = total($conn,"SELECT COUNT(*) total FROM civil_records WHERE record_type='Birth'");
$marriage = total($conn,"SELECT COUNT(*) total FROM civil_records WHERE record_type='Marriage'");
$death = total($conn,"SELECT COUNT(*) total FROM civil_records WHERE record_type='Death'");
$requests = total($conn,"SELECT COUNT(*) total FROM certificate_requests");
$pending = total($conn,"SELECT COUNT(*) total FROM certificate_requests WHERE status='Pending'");
$revenue = mysqli_fetch_assoc(mysqli_query($conn,"SELECT IFNULL(SUM(amount),0) total FROM payments"))['total'];

$status_labels = ['Pending','Under Verification','Approved','For Payment','For Printing','Ready for Release','Released'];
$status_counts = [];
foreach($status_labels as $s){
    $s2 = clean($conn,$s);
    $status_counts[] = total($conn,"SELECT COUNT(*) total FROM certificate_requests WHERE status='$s2'");
}
$recent = mysqli_query($conn,"SELECT * FROM certificate_requests ORDER BY id DESC LIMIT 5");
$activities = mysqli_query($conn,"SELECT * FROM activity_logs ORDER BY id DESC LIMIT 5");
?>
<script>
window.requestStatusData = <?php echo json_encode($status_counts); ?>;
</script>

<div class="row g-3">
    <div class="col-lg-2 col-md-4">
        <div class="stat-card">
            <div class="d-flex gap-3">
                <div class="stat-icon bg-blue"><i class="bi bi-person-hearts"></i></div>
                <div><h6>Total Birth Records</h6><h2><?php echo number_format($birth); ?></h2></div>
            </div>
            <a class="stat-link" href="records/index.php?type=Birth">View Details <i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-md-4">
        <div class="stat-card">
            <div class="d-flex gap-3">
                <div class="stat-icon bg-orange"><i class="bi bi-heart-fill"></i></div>
                <div><h6>Total Marriage Records</h6><h2><?php echo number_format($marriage); ?></h2></div>
            </div>
            <a class="stat-link" href="records/index.php?type=Marriage">View Details <i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-md-4">
        <div class="stat-card">
            <div class="d-flex gap-3">
                <div class="stat-icon bg-blue"><i class="bi bi-cross"></i></div>
                <div><h6>Total Death Records</h6><h2><?php echo number_format($death); ?></h2></div>
            </div>
            <a class="stat-link" href="records/index.php?type=Death">View Details <i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-md-4">
        <div class="stat-card">
            <div class="d-flex gap-3">
                <div class="stat-icon bg-orange"><i class="bi bi-file-earmark-text-fill"></i></div>
                <div><h6>Total Requests</h6><h2><?php echo number_format($requests); ?></h2></div>
            </div>
            <a class="stat-link" href="requests/index.php">View Details <i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-md-4">
        <div class="stat-card">
            <div class="d-flex gap-3">
                <div class="stat-icon bg-blue"><i class="bi bi-currency-exchange"></i></div>
                <div><h6>Revenue Collection</h6><h2 style="font-size:22px;">₱<?php echo number_format($revenue,2); ?></h2></div>
            </div>
            <a class="stat-link" href="payments/index.php">View Details <i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
    <div class="col-lg-2 col-md-4">
        <div class="stat-card">
            <div class="d-flex gap-3">
                <div class="stat-icon bg-orange"><i class="bi bi-hourglass-split"></i></div>
                <div><h6>Pending Requests</h6><h2><?php echo number_format($pending); ?></h2></div>
            </div>
            <a class="stat-link" href="requests/index.php">View Details <i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="panel">
            <div class="panel-title">Registration Summary <small class="text-muted">(This Year)</small></div>
            <canvas id="registrationChart" height="180"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-title">Requests Status</div>
            <div class="row align-items-center">
                <div class="col-6"><canvas id="requestChart"></canvas></div>
                <div class="col-6">
                    <?php foreach($status_labels as $i=>$s): ?>
                        <div class="d-flex justify-content-between mb-2"><span><?php echo $s; ?></span><b><?php echo $status_counts[$i]; ?></b></div>
                    <?php endforeach; ?>
                    <hr><div class="d-flex justify-content-between text-primary fw-bold"><span>Total</span><span><?php echo array_sum($status_counts); ?></span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-2">
        <div class="panel">
            <div class="panel-title">Recent Activities</div>
            <?php while($a=mysqli_fetch_assoc($activities)): ?>
                <div class="activity-item">
                    <i class="bi <?php echo $a['icon']; ?> <?php echo $a['color']; ?>"></i>
                    <div><p><?php echo htmlspecialchars($a['activity']); ?></p><small><?php echo date("M d, h:i A", strtotime($a['created_at'])); ?></small></div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-title">Recent Requests</div>
            <table class="table table-bordered table-hover">
                <thead><tr><th>Control No.</th><th>Request Type</th><th>Name</th><th>Date Requested</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php while($r=mysqli_fetch_assoc($recent)): ?>
                    <tr>
                        <td><?php echo $r['reference_no']; ?></td>
                        <td><?php echo $r['certificate_type']; ?> Certificate</td>
                        <td><?php echo htmlspecialchars($r['requester_name']); ?></td>
                        <td><?php echo $r['request_date']; ?></td>
                        <td><span class="badge bg-warning text-dark"><?php echo $r['status']; ?></span></td>
                        <td><a href="requests/form.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">View</a></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <div class="text-center"><a class="btn btn-orange" href="requests/index.php">View All Requests</a></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-title">Quick Actions</div>
            <div class="quick-grid">
                <a class="quick-card bg-blue" href="records/form.php?type=Birth"><i class="bi bi-person-hearts"></i>Add Birth Record</a>
                <a class="quick-card bg-orange" href="records/form.php?type=Marriage"><i class="bi bi-heart-fill"></i>Add Marriage Record</a>
                <a class="quick-card bg-blue" href="records/form.php?type=Death"><i class="bi bi-cross"></i>Add Death Record</a>
                <a class="quick-card bg-orange" href="requests/form.php"><i class="bi bi-file-earmark-plus-fill"></i>New Certificate Request</a>
                <a class="quick-card bg-blue" href="payments/form.php"><i class="bi bi-cash-coin"></i>Receive Payment</a>
                <a class="quick-card bg-orange" href="reports/index.php"><i class="bi bi-bar-chart-fill"></i>Daily Collection Report</a>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

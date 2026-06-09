<div class="topbar">
    <div class="topbar-left">
        <i class="bi bi-list hamb"></i>
        <h4><?php echo $page_title ?? 'Dashboard'; ?></h4>
    </div>
    <div class="d-flex align-items-center gap-4">
        <div><i class="bi bi-calendar3 text-primary"></i> <?php echo date("M d, Y"); ?> | <?php echo date("h:i A"); ?></div>
        <div class="user-pill">
            <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
            <div>
                <?php echo htmlspecialchars($_SESSION['username'] ?? 'admin'); ?><br>
                <small class="text-muted"><?php echo htmlspecialchars($_SESSION['role']); ?></small>
            </div>
        </div>
    </div>
</div>
<div class="content">

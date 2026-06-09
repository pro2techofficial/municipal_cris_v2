<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit();
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login - Municipal CRIS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
<div class="login-card">
    <div class="login-logo"><i class="bi bi-bank2"></i></div>
    <h3>MUNICIPAL CRIS</h3>
    <p>Civil Registry Information System</p>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger">Invalid username or password.</div>
    <?php endif; ?>

    <form method="POST" action="login_process.php">
        <label>Username</label>
        <input class="form-control mb-3" name="username" required autofocus>

        <label>Password</label>
        <input type="password" class="form-control mb-4" name="password" required>

        <button class="btn btn-warning w-100 text-white">Login</button>
    </form>

    <p class="mt-3 mb-0">Default: admin / admin123</p>
</div>
</body>
</html>

<?php
session_start();
include "../config/db.php";

$username = clean($conn, $_POST['username']);
$password = md5($_POST['password']);

$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password' AND status='Active'");
if (mysqli_num_rows($q) > 0) {
    $u = mysqli_fetch_assoc($q);
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['fullname'] = $u['fullname'];
    $_SESSION['username'] = $u['username'];
    $_SESSION['role'] = $u['role'];
    header("Location: ../dashboard.php");
    exit();
}
header("Location: login.php?error=1");
exit();
?>

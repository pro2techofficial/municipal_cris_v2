<?php
$conn = mysqli_connect("localhost", "root", "", "civil_registry_db");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
date_default_timezone_set("Asia/Manila");

function clean($conn, $value) {
    return mysqli_real_escape_string($conn, trim($value));
}
?>

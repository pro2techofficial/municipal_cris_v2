<?php
include "../config/db.php";
$id=intval($_GET['id']);
$type=$_GET['type'] ?? 'Birth';
mysqli_query($conn,"DELETE FROM civil_records WHERE id=$id");
header("Location: index.php?type=$type");
exit();
?>

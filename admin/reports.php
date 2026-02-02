<?php
include("../config/db.php");
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM services");
$row = mysqli_fetch_assoc($res);
echo "Total Services: ".$row['total'];
?>

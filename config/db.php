<?php
$servername = "127.0.0.1";
$username   = "root";
$password   = "";
$database   = "vehicle_service";
$port       = 3308; // change if your MySQL uses 3308

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>

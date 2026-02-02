<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$email = mysqli_real_escape_string($conn, $_SESSION['user']);
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT id FROM users WHERE email='$email'")
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Service History</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 900px; margin: 40px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        h2 { text-align: center; color: #333; margin-bottom: 30px; font-size: 28px; }
        .header-controls { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .home-btn { padding: 10px 20px; background: #27ae60; color: white; border: none; border-radius: 5px; font-size: 14px; cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block; }
        .home-btn:hover { background: #229954; }
        .no-services { text-align: center; padding: 40px; color: #7f8c8d; font-size: 16px; }
        .service-grid { display: grid; gap: 20px; }
        .service-card { border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: #f9f9f9; transition: 0.3s; }
        .service-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .service-card h3 { color: #333; margin-top: 0; margin-bottom: 15px; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
        .service-detail { display: flex; justify-content: space-between; margin-bottom: 10px; padding: 10px 0; border-bottom: 1px solid #eee; }
        .service-label { font-weight: bold; color: #555; }
        .service-value { color: #333; }
        .status-pending { background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 3px; display: inline-block; }
        .status-completed { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 3px; display: inline-block; }
        .status-in-progress { background: #cfe2ff; color: #084298; padding: 5px 10px; border-radius: 3px; display: inline-block; }
    </style>
</head>
<body>
<div class="container">
    <div class="header-controls">
        <h2>📜 Service History</h2>
        <a href="dashboard.php" class="home-btn">🏠 Home</a>
    </div>
    
    <?php
    $sql = "
        SELECT 
            services.id,
            services.service_date,
            services.status,
            services.cost,
            vehicles.vehicle_no,
            vehicles.model
        FROM services
        INNER JOIN vehicles ON services.vehicle_id = vehicles.id
        WHERE vehicles.user_id = {$user['id']}
        ORDER BY services.service_date DESC
    ";
    
    $res = mysqli_query($conn, $sql);
    
    if (!$res) {
        echo "<p style='color:red;'>Error fetching services: " . mysqli_error($conn) . "</p>";
    } elseif (mysqli_num_rows($res) == 0) {
        echo "<div class='no-services'>No service records found. <a href='book_service.php'>Book a service now</a></div>";
    } else {
        echo "<div class='service-grid'>";
        while ($row = mysqli_fetch_assoc($res)) {
            $status_class = "status-pending";
            if ($row['status'] == 'Completed') {
                $status_class = "status-completed";
            } elseif ($row['status'] == 'In Progress') {
                $status_class = "status-in-progress";
            }
            
            echo "
                <div class='service-card'>
                    <h3>🚗 {$row['vehicle_no']} - {$row['model']}</h3>
                    <div class='service-detail'>
                        <span class='service-label'>Service Date:</span>
                        <span class='service-value'>{$row['service_date']}</span>
                    </div>
                    <div class='service-detail'>
                        <span class='service-label'>Status:</span>
                        <span class='service-value'><span class='$status_class'>{$row['status']}</span></span>
                    </div>
                    <div class='service-detail'>
                        <span class='service-label'>Cost:</span>
                        <span class='service-value'>₹{$row['cost']}</span>
                    </div>
                </div>
            ";
        }
        echo "</div>";
    }
    ?>
</div>
</body>
</html>

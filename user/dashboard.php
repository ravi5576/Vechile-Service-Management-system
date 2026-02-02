<?php
session_start();
include("../config/db.php");

/* ------------------ LOGIN CHECK ------------------ */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* ------------------ FETCH USER ------------------ */
$email = $_SESSION['user'];
$email = mysqli_real_escape_string($conn, $email);

$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (!$userQuery || mysqli_num_rows($userQuery) == 0) {
    die("User not found. Please login again.");
}

$user = mysqli_fetch_assoc($userQuery);
$user_id = $user['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { width: 100%; max-width: 100%; margin: 0; padding: 40px; min-height: 100vh; box-sizing: border-box; display: flex; flex-direction: column; gap: 30px; }
        .header { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { color: #333; font-size: 28px; }
        .logout-btn { background: #e74c3c; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; transition: 0.3s; text-decoration: none; }
        .logout-btn:hover { background: #c0392b; }
        .menu-section { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .menu-section h3 { color: #333; margin-bottom: 20px; font-size: 20px; border-bottom: 3px solid #667eea; padding-bottom: 10px; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .menu-item { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 8px; text-decoration: none; color: white; transition: 0.3s; text-align: center; font-weight: bold; font-size: 16px; }
        .menu-item:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .services-section { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); flex: 1; overflow: auto; }
        .services-section h3 { color: #333; margin-bottom: 20px; font-size: 20px; border-bottom: 3px solid #667eea; padding-bottom: 10px; }
        .service-grid { display: grid; gap: 20px; }
        .service-card { border-left: 5px solid #667eea; background: #f9f9f9; padding: 20px; border-radius: 8px; transition: 0.3s; }
        .service-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .service-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .vehicle-name { font-weight: bold; color: #333; font-size: 16px; }
        .service-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
        .service-label { color: #666; font-weight: bold; }
        .service-value { color: #333; }
        .status-pending { background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 3px; display: inline-block; }
        .status-completed { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 3px; display: inline-block; }
        .status-in-progress { background: #cfe2ff; color: #084298; padding: 5px 10px; border-radius: 3px; display: inline-block; }
        .no-services { text-align: center; padding: 40px; color: #7f8c8d; }
        .no-services p { margin-bottom: 15px; }
        .no-services a { color: #667eea; text-decoration: none; font-weight: bold; }
        .no-services a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <!-- Header Section -->
    <div class="header">
        <h2>👋 Welcome, <?php echo htmlspecialchars($user['name']); ?></h2>
        <a href="../logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <!-- Menu Section -->
    <div class="menu-section">
        <h3>Quick Actions</h3>
        <div class="menu-grid">
            <a href="add_vehicle.php" class="menu-item">🚗 Register Vehicle</a>
            <a href="book_service.php" class="menu-item">➕ Book Service</a>
            <a href="service_history.php" class="menu-item">📜 Service History</a>
        </div>
    </div>

    <!-- Services Section -->
    <div class="services-section">
        <h3>Your Recent Services</h3>

        <?php
        /* ------------------ FETCH SERVICES ------------------ */
        $sql = "
            SELECT 
                services.service_date,
                services.status,
                services.cost,
                vehicles.vehicle_no
            FROM services
            INNER JOIN vehicles ON services.vehicle_id = vehicles.id
            WHERE vehicles.user_id = $user_id
            ORDER BY services.service_date DESC
            LIMIT 5
        ";

        $serviceQuery = mysqli_query($conn, $sql);

        /* ---------- ERROR CHECK ---------- */
        if (!$serviceQuery) {
            echo "<p style='color:red;'>SQL Error: " . mysqli_error($conn) . "</p>";
        }
        /* ---------- DATA EXISTS ---------- */
        elseif (mysqli_num_rows($serviceQuery) > 0) {
            echo "<div class='service-grid'>";
            while ($row = mysqli_fetch_assoc($serviceQuery)) {
                $status_class = "status-pending";
                if ($row['status'] == 'Completed') {
                    $status_class = "status-completed";
                } elseif ($row['status'] == 'In Progress') {
                    $status_class = "status-in-progress";
                }
                
                echo "
                    <div class='service-card'>
                        <div class='service-card-header'>
                            <span class='vehicle-name'>🚗 {$row['vehicle_no']}</span>
                        </div>
                        <div class='service-row'>
                            <span class='service-label'>Service Date:</span>
                            <span class='service-value'>{$row['service_date']}</span>
                        </div>
                        <div class='service-row'>
                            <span class='service-label'>Status:</span>
                            <span class='service-value'><span class='$status_class'>{$row['status']}</span></span>
                        </div>
                        <div class='service-row'>
                            <span class='service-label'>Cost:</span>
                            <span class='service-value'>₹{$row['cost']}</span>
                        </div>
                    </div>
                ";
            }
            echo "</div>";
        }
        /* ---------- NO DATA ---------- */
        else {
            echo "<div class='no-services'>
                <p>📭 No services booked yet.</p>
                <p><a href='book_service.php'>Book your first service now →</a></p>
            </div>";
        }
        ?>
    </div>
</div>

</body>
</html>

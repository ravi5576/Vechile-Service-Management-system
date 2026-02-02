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

$success = false;
$vehicles = [];

// Fetch user's vehicles
$vehicleQuery = mysqli_query($conn, "SELECT id, vehicle_no, model FROM vehicles WHERE user_id = {$user['id']}");
if ($vehicleQuery) {
    while ($row = mysqli_fetch_assoc($vehicleQuery)) {
        $vehicles[] = $row;
    }
}

if (isset($_POST['book'])) {
    $vehicle_id = mysqli_real_escape_string($conn, $_POST['vehicle']);
    $service_date = mysqli_real_escape_string($conn, $_POST['date']);
    
    mysqli_query($conn,
    "INSERT INTO services(vehicle_id, service_date, status, cost)
     VALUES('$vehicle_id', '$service_date', 'Pending', 0)");
    
    $success = true;
    header("refresh:3;url=dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Service</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        h2 { text-align: center; color: #333; margin-bottom: 30px; }
        form { display: flex; flex-direction: column; }
        label { color: #333; font-weight: bold; margin-top: 15px; margin-bottom: 5px; }
        input, select { padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #667eea; box-shadow: 0 0 5px rgba(102,126,234,0.3); }
        button { padding: 12px; background: #667eea; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #764ba2; }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #667eea; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
        .success-container { display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .success-tick { font-size: 80px; color: #27ae60; margin-bottom: 20px; animation: bounce 0.6s; }
        @keyframes bounce { 0%, 100% { transform: scale(0.8); } 50% { transform: scale(1.1); } }
        .success-message { font-size: 24px; color: #27ae60; font-weight: bold; text-align: center; margin-bottom: 10px; }
        .redirect-text { color: #7f8c8d; text-align: center; font-size: 14px; }
        .no-vehicles { color: #e74c3c; text-align: center; padding: 20px; }
    </style>
</head>
<body>
<div class="container">
    <?php if ($success): ?>
        <div class="success-container">
            <div class="success-tick">✓</div>
            <div class="success-message">Service Booked Successfully!</div>
            <div class="redirect-text">Redirecting to dashboard in 3 seconds...</div>
        </div>
    <?php else: ?>
        <h2>📅 Book Service</h2>
        <?php if (empty($vehicles)): ?>
            <div class="no-vehicles">
                ⚠️ No vehicles registered. Please <a href="add_vehicle.php" style="color: #667eea;">add a vehicle</a> first.
            </div>
        <?php else: ?>
            <form method="post">
                <label for="vehicle">Select Vehicle:</label>
                <select name="vehicle" id="vehicle" required>
                    <option value="">-- Select a Vehicle --</option>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <option value="<?php echo $vehicle['id']; ?>">
                            <?php echo htmlspecialchars($vehicle['vehicle_no'] . " - " . $vehicle['model']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <label for="date">Service Date:</label>
                <input type="date" id="date" name="date" required>
                
                <button name="book">Book Service</button>
            </form>
        <?php endif; ?>
        <div class="back-link">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>

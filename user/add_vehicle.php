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
if (isset($_POST['add'])) {
    $vehicle_no = mysqli_real_escape_string($conn, $_POST['vehicle_no']);
    $model = mysqli_real_escape_string($conn, $_POST['model']);

    mysqli_query($conn,
        "INSERT INTO vehicles (user_id, vehicle_no, model)
         VALUES ({$user['id']}, '$vehicle_no', '$model')"
    );

    $success = true;
    header("refresh:3;url=dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        h2 { text-align: center; color: #333; margin-bottom: 30px; }
        form { display: flex; flex-direction: column; }
        input { padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        input:focus { outline: none; border-color: #667eea; box-shadow: 0 0 5px rgba(102,126,234,0.3); }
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
    </style>
</head>
<body>
<div class="container">
    <?php if ($success): ?>
        <div class="success-container">
            <div class="success-tick">✓</div>
            <div class="success-message">Vehicle Added Successfully!</div>
            <div class="redirect-text">Redirecting to dashboard in 3 seconds...</div>
        </div>
    <?php else: ?>
        <h2>🚗 Register New Vehicle</h2>
        <form method="post">
            <input name="vehicle_no" placeholder="Vehicle Number (e.g., MH01AB1234)" required>
            <input name="model" placeholder="Vehicle Model (e.g., Honda City)" required>
            <button name="add">Add Vehicle</button>
        </form>
        <div class="back-link">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>

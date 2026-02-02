<?php
include("../config/db.php");
$success_message = "";
if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    mysqli_query($conn,
    "INSERT INTO users(name,email,password)
     VALUES('$name','$email','$password')");
    $success_message = "✓ Registered Successfully! Redirecting to login...";
    header("refresh:2;url=login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { max-width: 400px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        h2 { text-align: center; color: #333; margin-bottom: 30px; }
        form { display: flex; flex-direction: column; }
        input { padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        input:focus { outline: none; border-color: #667eea; box-shadow: 0 0 5px rgba(102,126,234,0.3); }
        button { padding: 12px; background: #667eea; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #764ba2; }
        .success { color: #27ae60; text-align: center; margin-bottom: 15px; font-weight: bold; }
        .login-link { text-align: center; margin-top: 20px; }
        .login-link a { color: #667eea; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h2>🚗 Register Account</h2>
    <?php if ($success_message) echo "<div class='success'>$success_message</div>"; ?>
    <form method="post">
        <input name="name" placeholder="Full Name" required>
        <input name="email" placeholder="Email Address" required type="email">
        <input name="password" type="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>
    <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>
</body>
</html>

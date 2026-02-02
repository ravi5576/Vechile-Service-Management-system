<?php
session_start();
include("../config/db.php");
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $q = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($q)) {
        $row = mysqli_fetch_assoc($q);
        $_SESSION['user'] = $row['email'];
        $_SESSION['name'] = $row['name'];
        header("location:dashboard.php");
    } else {
        echo "Invalid Login";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Vehicle Service</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        /*
            Background image: download an appropriate image from the provided istock link
            and place it in your project at: images/fleet.jpg
            Then the CSS below will use that file. If you store it elsewhere, update the URL.
        */
        body {
            background: linear-gradient(rgba(0,0,0,0.32), rgba(0,0,0,0.32)), url('../images/inventory.jpg') center/cover no-repeat;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
        }
        .login-container {
            background: rgba(255,255,255,0.12);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.45);
            width: 100%;
            max-width: 400px;
            border: 1px solid rgba(255,255,255,0.08);
            color: #111;
            backdrop-filter: blur(10px);
        }
        .logo-section { text-align: center; margin-bottom: 30px; }
        .logo-section h1 { color: #667eea; font-size: 32px; margin-bottom: 10px; }
        .logo-section p { color: #7f8c8d; font-size: 14px; }
        form { display: flex; flex-direction: column; }
        .form-group { margin-bottom: 20px; }
        label { display: block; color: #333; font-weight: 600; margin-bottom: 8px; }
        input { width: 100%; padding: 12px 15px; border: 2px solid #ddd; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        input:focus { outline: none; border-color: #667eea; box-shadow: 0 0 8px rgba(102,126,234,0.3); }
        button { padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        button:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(102,126,234,0.3); }
        .error-message { background: #ffe6e6; color: #c0392b; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #c0392b; display: none; }
        .signup-link { text-align: center; margin-top: 20px; color: #7f8c8d; }
        .signup-link a { color: #667eea; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .signup-link a:hover { text-decoration: underline; }
        .divider { text-align: center; color: #bbb; margin: 20px 0; }
    </style>
</head>
<body>
<div class="login-container">
    <div class="logo-section">
        <h1>🚗 Vehicle Service</h1>
        <p>Professional Vehicle Maintenance & Service</p>
    </div>
    
    <?php if (isset($_POST['login']) && !isset($_SESSION['user'])): ?>
        <div class="error-message" style="display: block;">❌ Invalid Email or Password. Please try again.</div>
    <?php endif; ?>
    
    <form method="post">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>
        
        <div class="form-group">
            <label>Contact Method</label>
            <div style="display: flex; gap: 20px; margin-top: 10px;">
                <label style="display: flex; align-items: center; font-weight: normal; margin-bottom: 0;">
                    <input type="radio" name="contact_method" value="sms" style="width: auto; margin-right: 8px;"> SMS
                </label>
                <label style="display: flex; align-items: center; font-weight: normal; margin-bottom: 0;">
                    <input type="radio" name="contact_method" value="whatsapp" style="width: auto; margin-right: 8px;"> WhatsApp
                </label>
            </div>
        </div>
        
        <button type="submit" name="login">🔓 Login</button>
    </form>
    
    <div class="divider">or</div>
    
    <div class="signup-link">
        Don't have an account? <a href="register.php">Sign up here →</a>
    </div>
</div>
</body>
</html>

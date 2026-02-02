<?php
session_start();
include("../config/db.php");
if (isset($_POST['login'])) {
    $q = mysqli_query($conn,
    "SELECT * FROM admin WHERE username='$_POST[user]' AND password='$_POST[pass]'");
    if (mysqli_num_rows($q)) {
        $_SESSION['admin'] = $_POST['user'];
        header("location:dashboard.php");
    }
}
?>
<form method="post">
<input name="user" placeholder="Admin Username">
<input name="pass" placeholder="Password">
<button name="login">Login</button>
</form>

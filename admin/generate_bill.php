<?php
include("../config/db.php");
if (isset($_POST['bill'])) {
    mysqli_query($conn,
    "UPDATE services SET cost=$_POST[cost], status='Completed'
     WHERE id=$_POST[id]");
    echo "Bill Generated";
}
?>
<form method="post">
Service ID: <input name="id">
Cost: <input name="cost">
<button name="bill">Generate Bill</button>
</form>

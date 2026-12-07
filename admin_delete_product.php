<?php
session_start();

if(!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true){
    header("location: admin_login.php");
    exit;
}

$con = mysqli_connect("localhost", "root", "", "Products_details");

if(isset($_GET["id"])){
    $id = intval($_GET["id"]);
    mysqli_query($con, "DELETE FROM image WHERE id = $id");
}

header("location: admin_dashboard.php");
exit;
?>

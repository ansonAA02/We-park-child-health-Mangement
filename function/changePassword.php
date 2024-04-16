<?php
include 'conn.php';
session_start();

$confirm_password=$_POST["confirm_password"];
$email = $_SESSION['email'];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    extract($_POST);

    $sql = "UPDATE `user` SET `password`='$confirm_password' WHERE `email`='$email'";
    mysqli_query($conn, $sql);

    echo "<script>alert('Update Successfully! Please Login Again');window.location.href='../login.php';</script>";
    
    mysqli_close($conn);
}

?>

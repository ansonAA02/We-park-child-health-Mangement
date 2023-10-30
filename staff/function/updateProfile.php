<?php
include 'conn.php';
session_start();

$confirm_password=$_POST["confirm_password"];
$phone =$_POST["phone"];
$email = $_SESSION['email'];
$type = $_SESSION['type'];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    extract($_POST);

    $sql = "UPDATE `user` SET `password`='$confirm_password' WHERE `email`='$email'";
    mysqli_query($conn, $sql);

    $firstName =$_POST["firstName"];
    $lastName =$_POST["lastName"];
    $sql = "UPDATE `staff` SET `firstName`='$firstName',`lastName`='$lastName',`phone`='$phone' WHERE `email`='$email'";
    mysqli_query($conn, $sql);

    echo "<script>alert('Update Successfully');window.location.href='../profile.php';</script>";
    
    mysqli_close($conn);
}

?>

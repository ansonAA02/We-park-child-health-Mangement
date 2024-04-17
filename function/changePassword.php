<?php
include 'conn.php';
session_start();

$email = $_SESSION['email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $confirm_password = $_POST["confirm_password"];
    extract($_POST);


    $sql = "UPDATE `user` SET `password` = ? WHERE `email` = ?";
    $stmt = mysqli_prepare($conn, $sql);
    $stmt->bind_param("ss", $hash_password, $email);
    $password = $confirm_password; 
    $hash_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt->execute();
    
    echo "<script>alert('Update Successfully! Please Login Again');window.location.href='../login.php';</script>";

    mysqli_close($conn);
}

?>
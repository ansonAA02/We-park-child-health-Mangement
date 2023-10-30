<?php
include 'conn.php';
session_start();


$phone =$_POST["phone"];
$email = $_SESSION['email'];
$type = $_SESSION['type'];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    extract($_POST);

    if($type=="public_user"){
        $firstName =$_POST["firstName"];
        $lastName =$_POST["lastName"];
        $_SESSION['name'] = $_POST["firstName"];
        $sql = "UPDATE `public_user` SET `first_name`='$firstName',`last_name`='$lastName',`phone`='$phone' WHERE `email`='$email'";
        mysqli_query($conn, $sql);       
    }else{
        $name = $_POST["organization"]; 
        $_SESSION['name'] = $_POST["organization"]; 
        $sql = "UPDATE `organization` SET `name`='$name',`phone`='$phone' WHERE `email`='$email'";
        mysqli_query($conn, $sql);     
    }

    echo "<script>alert('Update Successfully');window.location.href='../profile.php';</script>";
    
    mysqli_close($conn);
}

?>

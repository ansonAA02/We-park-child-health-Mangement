<?php 
session_start();
require_once("conn.php");

if(isset($_POST['add_email'])){    
    extract($_POST);

    $sql = "SELECT MAX(staffID) FROM `staff` ";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $staffID = $rc["MAX(staffID)"];
    $get_numbers = str_replace("s", "", $staffID);
    $id_increase = $get_numbers + 1;
    $get_string = str_pad($id_increase, 9, 0, STR_PAD_LEFT);
    $staffID = "s" . $get_string;

    $sql = "INSERT INTO staff (staffID,email,firstName,lastName,phone,age,gender,isActivated, isDeleted) VALUES ('$staffID','$add_email','$add_firstName','$add_lastName','$add_phone','$add_age','$add_gender', 'F', 'F')";
    mysqli_query($conn, $sql);

    $sql2 = "INSERT INTO user (email,password,type,iconPath) VALUES ('$add_email','$add_email','staff', NULL)";
    mysqli_query($conn, $sql2);

    echo "<script>alert('Added Staff Successfully');history.back();</script>";
}
?>
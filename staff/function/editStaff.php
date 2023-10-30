<?php
session_start();
require_once("conn.php");

if(isset($_POST['edit_staffFirstName'])){    
    extract($_POST);

    if($edit_staffGender=="Male"){
        $gender = "Male";
    }else{
        $gender = "Female";
    }

    $sql = "UPDATE `staff` SET `firstName`='$edit_staffFirstName', 
    `lastName`='$edit_staffLastName', `phone` = '$edit_staffPhone', `gender` = '$gender' WHERE `staffID` = '$staffID'";

    mysqli_query($conn, $sql);

    echo "<script>alert('Modify Successfully');history.back();</script>";
}
?>
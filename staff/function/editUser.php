<?php
session_start();
require_once("conn.php");

if(isset($_POST['edit_userFirstName'])){    
    extract($_POST);

    if($edit_userGender=="Male"){
        $gender = "Male";
    }else{
        $gender = "Female";
    }
    
    $sql = "UPDATE `public_user` SET `first_name`='$edit_userFirstName', 
    `last_name`='$edit_userLastName', `phone` = '$edit_userPhone', `gender` = '$gender' WHERE `email` = '$edit_Email'";

    mysqli_query($conn, $sql);

    echo "<script>alert('Modify Successfully');history.back();</script>";
}
?>
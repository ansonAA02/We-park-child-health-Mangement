<?php
session_start();
require_once("conn.php");

if(isset($_POST['edit_orgName'])){    
    extract($_POST);
    $sql = "UPDATE `organization` SET `name`='$edit_orgName' , `phone`='$edit_orgPhone', 
    `childrenNum`='$edit_childNum' WHERE `email` = '$edit_Email'";

    mysqli_query($conn, $sql);

    echo "<script>alert('Modify Successfully');history.back();</script>";
}
?>
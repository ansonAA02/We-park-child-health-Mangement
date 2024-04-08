<?php 
session_start();
require_once("conn.php");

if(isset($_POST['addwatch'])){    
    extract($_POST);

    $sql = "SELECT MAX(watchID) FROM `watch` ";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $watchID = $rc["MAX(watchID)"];
    $get_numbers = str_replace("w", "", $watchID);
    $id_increase = $get_numbers + 1;
    $get_string = str_pad($id_increase, 9, 0, STR_PAD_LEFT);
    $watchID = "w" . $get_string;

    $sql = "INSERT INTO watch (watchID,watchName,status,modelNumber,serialNumber,MacAddress) VALUES 
    ('$watchID','$Watch_Name','inactive','$Model_Number','$Serial_Number','$MacAddress')";
    mysqli_query($conn, $sql);

    

    echo "<script>alert('Added Watch Successfully');history.back();</script>";
}
?>
<?php
include 'conn.php';
session_start();
if($_SERVER["REQUEST_METHOD"] == "POST"){
    extract($_POST);

    $sql = "SELECT MAX(eventId) FROM events";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $eventId = $rc["MAX(eventId)"];
    $get_numbers = str_replace("E", "", $eventId);
    $id_increase = $get_numbers + 1;
    $get_string = str_pad($id_increase, 9, 0, STR_PAD_LEFT);
    $eventId = "E" . $get_string;
    if($endTime>$startTime){
        $sql = "INSERT INTO `events`(`title`, `start`, `end`, `eventId`, `backgroundColor`, `participiants`, `price`, `maxParticipiants`) VALUES ('$startTime-$endTime','$date-$startTime','$date-$endTime','$eventId','#76b5c5','$participiants','$price','$participiants')";
        mysqli_query($conn, $sql);
        echo "<script>alert('Update Successfully');history.back();</script>";
    }else{
        echo "<script>alert('Please enter the correct date and time');history.back();</script>";
    }
    //mysqli_query($conn, $sql);
    //echo "<script>alert('Update Successfully');history.back();</script>";
    //mysqli_close($conn);
}
?>

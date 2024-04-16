<?php
session_start();
require_once("conn.php");
$id = $_GET['eventId'];
$sth = mysqli_query($conn, "SELECT title,start,end,events.eventId,backgroundColor,participiants,price,maxParticipiants,isCancel,SUM( `booking`.`number`) AS sum FROM `events`,booking WHERE events.eventId='$id' AND events.eventId = booking.eventId AND booking.`isDeleted`='F';");
//SELECT title,start,end,events.eventId,backgroundColor,participiants,price,maxParticipiants,isCancel,SUM( `booking`.`number`) FROM `events`,booking WHERE events.eventId='$id' AND events.eventId = booking.eventId;
while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}



print json_encode($rows);
?>
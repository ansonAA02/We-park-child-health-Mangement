<?php
session_start();
require_once("conn.php");
$id = $_GET['eventId'];
$sth = mysqli_query($conn, "SELECT SUM( `booking`.`number`) AS sum FROM `events`,booking WHERE events.eventId='$id' AND events.eventId = booking.eventId AND booking.`isDeleted`='F';");
while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}

print json_encode($rows);
?>
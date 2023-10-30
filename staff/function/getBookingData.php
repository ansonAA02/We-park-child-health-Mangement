<?php
session_start();
require_once("conn.php");
$id = $_GET['bookingId'];
$sth = mysqli_query($conn, "SELECT * FROM `booking`, `events` WHERE bookingId='$id' AND booking.eventId=events.eventId");

while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}

print json_encode($rows);
?>
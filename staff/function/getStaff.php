<?php
session_start();
require_once("conn.php");
$id = $_GET['staffID'];
$sth = mysqli_query($conn, "SELECT * FROM `staff` WHERE staffID='$id'");

while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}

print json_encode($rows);
?>
<?php
session_start();
require_once("conn.php");
$email = $_GET['email'];
$sth = mysqli_query($conn, "SELECT * FROM `organization` WHERE email='$email'");

while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}

print json_encode($rows);
?>
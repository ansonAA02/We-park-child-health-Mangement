<?php
session_start();
require_once("conn.php");
$id = $_GET['newsId'];
$sth = mysqli_query($conn, "SELECT * FROM `news` WHERE id='$id' ");

while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}

print json_encode($rows);
?>
<?php
session_start();
require_once("conn.php");
$sth = mysqli_query($conn, "SELECT * FROM `events` WHERE isCancel!='T'");

while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}

print json_encode($rows);

<?php
session_start();
require_once("conn.php");
$sth = mysqli_query($conn, "SELECT * FROM `events` WHERE isCancel!='T'");

while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}


$result = array();
//check if an booking has been made and no deleted
$sql = "SELECT * FROM booking WHERE email='" . $_SESSION['email'] . "' and IsDeleted = 'F' ";
$rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
while ($rc = mysqli_fetch_assoc($rs)) {
    foreach ($rows as &$value) {
        if ($value['eventId'] == $rc['eventId']) {
            $value['backgroundColor'] = "red";
        }
    }
}

//check is the booking is full
$sql = "SELECT * FROM `events` WHERE `participiants`=0;";
$rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
while ($rc = mysqli_fetch_assoc($rs)) {
    foreach ($rows as &$value) {
        if ($value['eventId'] == $rc['eventId']) {
            $value['backgroundColor'] = "red";
        }
    }
}

//check is the booking date is past

$sql = "SELECT * FROM `events` WHERE `start` <= NOW();";
$rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
while ($rc = mysqli_fetch_assoc($rs)) {
    foreach ($rows as &$value) {
        if ($value['eventId'] == $rc['eventId']) {
            $value['backgroundColor'] = "red";
        }
    }
}


print json_encode($rows);
?>

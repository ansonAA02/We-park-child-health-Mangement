<?php
require_once("conn.php");
date_default_timezone_set("Asia/Hong_Kong");
$deletionTime= date("Y_m_d_H_i");
$sql = "UPDATE `booking` SET `IsDeleted`='T', deleterUserId='$_GET[email]',deletionTime='$deletionTime' WHERE bookingId='$_GET[bookingId]'";
mysqli_query($conn, $sql);
echo '<script language="javascript">alert("Booking delete successfully");window.location.replace("../bookingRecord.php")</script>';
?>
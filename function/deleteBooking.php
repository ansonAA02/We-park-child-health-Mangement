<?php
require_once("conn.php");
session_start();
date_default_timezone_set("Asia/Hong_Kong");
$deletionTime= date("Y_m_d_H_i");
$sql = "UPDATE `booking` SET `IsDeleted`='T', deleterUserId='$_GET[email]',deletionTime='$deletionTime' WHERE bookingId='$_GET[bookingId]'";
mysqli_query($conn, $sql);

    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
        echo '<script language="javascript">alert("預約刪除成功");window.location.replace("../bookingRecord.php")</script>';
    }else{
        echo '<script language="javascript">alert("Booking delete successfully");window.location.replace("../bookingRecord.php")</script>';
    }

?>
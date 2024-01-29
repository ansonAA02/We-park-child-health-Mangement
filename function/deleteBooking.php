<?php
require_once("conn.php");
session_start();
date_default_timezone_set("Asia/Hong_Kong");
$deletionTime = date("Y_m_d_H_i");
$sqlBookingNumber = "SELECT `number` FROM booking WHERE bookingId = '{$_GET['bookingId']}'";
$result = mysqli_query($conn, $sqlBookingNumber);

$bookingNumber = mysqli_fetch_assoc($result)['number'];
//echo $bookingNumber;
// Rest of your code to use the $bookingNumber

$sql = "UPDATE `booking` SET `IsDeleted`='T' ,`bookingStatus`='Cancelled',deleterUserId='$_GET[email]',deletionTime='$deletionTime' WHERE bookingId='$_GET[bookingId]'";
mysqli_query($conn, $sql);
$sql = "UPDATE `events` 
        INNER JOIN booking 
        ON `events`.`bookingId` = `booking`.`bookingId` 
        SET `events`.`participants` = `events`.`participants` - {$bookingNumber}
        WHERE `booking`.`bookingId` = '{$_GET['bookingId']}'";
mysqli_query($conn, $sql);

if (isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
    echo '<script language="javascript">alert("預約刪除成功");window.location.replace("../bookingRecord.php")</script>';
} else {
    echo '<script language="javascript">alert("Booking delete successfully");window.location.replace("../bookingRecord.php")</script>';
}

?>
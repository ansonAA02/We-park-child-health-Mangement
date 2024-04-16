<?php
require_once("./conn.php");

$bookingId = $_GET['bookingId'];
echo $bookingId;
$sql = "UPDATE booking SET `isShowFeedback` = 'T' WHERE `booking`.`bookingId` = '$bookingId'";
$result = mysqli_query($conn, $sql);
if (!$result) {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);

?>
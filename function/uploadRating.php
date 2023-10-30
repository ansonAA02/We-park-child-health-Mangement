<?php
session_start();
require_once("conn.php");

if(isset($_SESSION['email'])){
	$email=$_SESSION['email'];
}else{
	$email="";
}
extract($_POST);

date_default_timezone_set("Asia/Hong_Kong");
$time=date("ymdHi");
$sql = "UPDATE `booking` SET `freeback`='$feedback',rating='$rate', lastModificationUserId='$email', lastModificationTime='$time' WHERE bookingId='$bookingId'";
//echo '<script language="javascript">alert("'.$sql.'");window.location.replace("../rating.php")</script>';
mysqli_query($conn, $sql);
echo '<script language="javascript">alert("Rating successfully");window.location.replace("../rating.php")</script>';
?>
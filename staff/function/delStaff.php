<?php
session_start();
require_once("conn.php");
$id = $_GET['staffID'];

$sth = mysqli_query($conn, "UPDATE `staff` SET IsDeleted = 'T' WHERE staffID='$id'");

echo "<script>alert('Delete Successfully');history.back();</script>";
?>
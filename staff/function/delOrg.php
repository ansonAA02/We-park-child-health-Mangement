<?php
session_start();
require_once("conn.php");
$email = $_GET['email'];

$sth = mysqli_query($conn, "UPDATE `organization` SET IsDeleted = 'T' WHERE email='$email'");

echo "<script>alert('Delete Successfully');history.back();</script>";
?>
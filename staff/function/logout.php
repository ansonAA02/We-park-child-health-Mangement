<?php
	session_destroy();
	session_start();
	$_SESSION['email'] = '';
	$message = "Logout successfully";
	echo "<script type='text/javascript'>alert('$message');window.location.replace('index.php');</script>";
	header('Location:../../index.php')
?>


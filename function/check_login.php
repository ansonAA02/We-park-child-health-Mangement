<?php
    session_start();	
	require_once("conn.php");

	if(isset($_SESSION['email'])){
		$email=$_SESSION['email'];
	}else{
		$email="";
	}
	
		$sql = "SELECT * FROM user WHERE email='$email'";
		$rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
		$rc = mysqli_fetch_assoc($rs);	
		/*$sql2 = "SELECT * FROM staff WHERE email='$email'";
		$rs2 = mysqli_query($conn, $sql2) or die(mysqli_error($conn));
		$rc2 = mysqli_fetch_assoc($rs2);*/
		//session_write_close();
	
		/*$Name = $rc['First_Name'];
		echo "<script type='text/javascript'>alert('$Name');</script>";*/
	
		if(isset($rc["type"]) && $rc["type"]=="staff"){
			echo "<script type='text/javascript'>
			alert('Please login as correct account');
			window.location.replace('./staff/report.php');
			</script>";
		}
		
		if(mysqli_num_rows($rs) == 0 && $_SERVER['SCRIPT_NAME']!="/FYP-WePark/index.php" && $_SERVER['SCRIPT_NAME']!="/FYP-WePark/article.php"){
			echo "<script type='text/javascript'>
			alert('Please login');
			window.location.replace('login.php');
			</script>";
		}

		

?>
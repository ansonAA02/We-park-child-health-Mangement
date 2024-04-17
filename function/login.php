<?php
session_start();
require_once("conn.php");
function function_alert($message)
{
    // Display the alert box
    echo "<script>alert('$message');
 window.location.href='../login.php';
</script>";
    return false;
}
//echo "<script type='text/javascript'>alert('$email');</script>";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    extract($_POST);
    $sql = "SELECT * FROM user WHERE email = '$email'";// AND password = '$pwd'";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    if (password_verify($pwd, $rc["password"])) {
        /*echo "<script type='text/javascript'>
        window.location.replace('Login.php?email=$email');
        </script>";	*/
        $message = "Login successfully";
        $_SESSION['email'] = $email;
        $_SESSION['type'] = $rc["type"];
        if ($rc["type"] == "public_user") {
            $sql = "SELECT * FROM `public_user` where email='$email';";
            $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
            $rc = mysqli_fetch_assoc($rs);
            $_SESSION['name'] = $rc['first_name'];
        } else if ($rc["type"] == "organization") {
            $sql = "SELECT * FROM `organization` where email='$email';";
            $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
            $rc = mysqli_fetch_assoc($rs);
            $_SESSION['name'] = $rc['name'];
        } else if ($rc["type"] == "staff") {
            $sql = "SELECT * FROM `staff` where email='$email';";
            $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
            $rc = mysqli_fetch_assoc($rs);
            $_SESSION['name'] = $rc['firstName'];
        }

        if ($_SESSION['type'] == "staff") {
            echo "<script type='text/javascript'>alert('$message');window.location.replace('../staff/report.php');</script>";
        } else {
            echo "<script type='text/javascript'>alert('$message');window.location.replace('../index.php');</script>";
        }
        //header("Location:dashboard.php");
    } else {		//$pwd == $rc['password']){	
        function_alert("Invalid Email or Password! Please Login Again");
    }


}
?>
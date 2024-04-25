<?php
include 'conn.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['form'])) {

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require_once("../../assets/vendor/tcpdf/tcpdf.php");

$Watch_Name = $_POST['Watch_Name'];
$Model_Number = $_POST['Model_Number'];
$Serial_Number = $_POST['Serial_Number'];
$MacAddress = $_POST['MacAddress'];

$id = $_POST['watchId'];


$sql = "UPDATE watch
        SET
            watchName = '$Watch_Name',
            modelNumber = '$Model_Number',
            serialNumber = '$Serial_Number',
           MacAddress = '$MacAddress',
            status='in activate'
        WHERE watchID = '$id'";
    mysqli_query($conn, $sql);
}

header("Location: ../watchManagement.php");
?>
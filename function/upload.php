<?php    
session_start();
$target_dir = "../uploads/";
require_once("conn.php");
if(isset($_SESSION['email'])){
  $email=$_SESSION['email'];
}else{
  $email="";
}

$bookingId = $_POST["bookingId"];
//check directory file exists or not if not create it
if (!file_exists('../uploads/'.$email.'/')) {
  mkdir('../uploads/'.$email.'/', 0777, true);
}
//change directory name
$target_dir = '../uploads/'.$email.'/';

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
//rename("test.txt", "test" . $date->format('Y-m-d H:i:sP') . ".txt");
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));


// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
  if($check !== false) {
    echo '<script language="javascript">alert("File is an image - ' . $check["mime"] . '.");window.location.replace("../bookingRecord.php")</script>';
    $uploadOk = 1;
  } else {
    echo '<script language="javascript">alert("File is not an image.");window.location.replace("../bookingRecord.php")</script>';
    $uploadOk = 0;
  }
}

// Check if file already exists
if (file_exists($target_file)) {
  echo '<script language="javascript">alert("Sorry, file already exists.");window.location.replace("../bookingRecord.php")</script>';
  $uploadOk = 0;
}

// Check file size
if ($_FILES["fileToUpload"]["size"] > 50000000) {
  echo '<script language="javascript">alert("Sorry, your file is too large.");window.location.replace("../bookingRecord.php")</script>';
  $uploadOk = 0;
}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {//&& $imageFileType != "mp4"
  echo '<script language="javascript">alert("Sorry, only JPG, JPEG, PNG & GIF files are allowed.");window.location.replace("../bookingRecord.php")</script>';
  $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
  echo '<script language="javascript">alert("Sorry, your file was not uploaded.");window.location.replace("../bookingRecord.php")</script>';
// if everything is ok, try to upload file
} else {
  $temp = explode(".", $_FILES["fileToUpload"]["name"]);
  date_default_timezone_set("Asia/Hong_Kong");
  $newfilename = date("Y_m_d_H_i") .'.' . end($temp);
  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_dir . $newfilename)) {
    $dataID=date("ymdHi");
    $sql = "UPDATE `booking` SET `IsPaid`='T',bookingStatus='Waiting Approve', receiptPath='uploads/$email/$newfilename' WHERE bookingId='$bookingId'";
    mysqli_query($conn, $sql);

    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
      echo '<script language="javascript">alert("Upload successfully");window.location.replace("../bookingRecord.php")</script>';
    }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
      echo '<script language="javascript">alert("上傳成功");window.location.replace("../bookingRecord.php")</script>';
    }
    //echo '<script language="javascript">alert("Upload successfully");window.location.replace("../bookingRecord.php")</script>';
  } else {

    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
      echo '<script language="javascript">alert("failed to upload");window.location.replace("../bookingRecord.php")</script>';
    }else{
      echo '<script language="javascript">alert("上傳失敗");window.location.replace("../bookingRecord.php")</script>';
    }
    //echo '<script language="javascript">alert("failed to upload");window.location.replace("../bookingRecord.php")</script>';
  }
}


?>
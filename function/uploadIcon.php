<?php    
session_start();
$target_dir = "../uploads/";
require_once("conn.php");
if(isset($_SESSION['email'])){
  $email=$_SESSION['email'];
}else{
  $email="";
}
//check directory file exists or not if not create it
if (!file_exists('../uploads/'.$email.'/')) {
  mkdir('../uploads/'.$email.'/', 0777, true);
}
//change directory name
$target_dir = '../uploads/'.$email.'/';

$target_file = $target_dir . basename($_FILES["iconFile"]["name"]);
$uploadOk = 1;
//rename("test.txt", "test" . $date->format('Y-m-d H:i:sP') . ".txt");
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["iconFile"]["tmp_name"]);
  if($check !== false) {
    echo '<script language="javascript">alert("File is an image - ' . $check["mime"] . '.");history.back();</script>';
    $uploadOk = 1;
  } else {
    echo '<script language="javascript">alert("File is not an image.");history.back();</script>';
    $uploadOk = 0;
  }
}

// Check if file already exists
if (file_exists($target_file)) {
  echo '<script language="javascript">alert("Sorry, file already exists.");history.back();</script>';
  $uploadOk = 0;
}

// Check file size
if ($_FILES["iconFile"]["size"] > 50000000) {
  echo '<script language="javascript">alert("Sorry, your file is too large.");history.back();</script>';
  $uploadOk = 0;
}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {//&& $imageFileType != "mp4"
  echo '<script language="javascript">alert("Sorry, only JPG, JPEG, PNG & GIF files are allowed.");history.back();</script>';
  $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
  echo '<script language="javascript">alert("Sorry, your file was not uploaded.");history.back();</script>';
// if everything is ok, try to upload file
} else {
  $temp = explode(".", $_FILES["iconFile"]["name"]);
  $newfilename = 'icon.' . end($temp);
  if (move_uploaded_file($_FILES["iconFile"]["tmp_name"], $target_dir . $newfilename)) {    
    $sql = "UPDATE `user` SET `iconPath`='uploads/$email/$newfilename' WHERE email = '$email'";
    mysqli_query($conn, $sql);
    echo '<script language="javascript">alert("Upload successfully");history.back();</script>';
  } else {
    echo '<script language="javascript">alert("failed to upload");history.back();</script>';
  }
}


?>
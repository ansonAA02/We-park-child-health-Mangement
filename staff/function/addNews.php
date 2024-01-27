<?php
   
session_start();
include 'conn.php';

$newsTitle = $_POST['newsTitle'];
$content = $_POST['content'];
$newsDisplayOrderInadd = $_POST['newsDisplayOrderInadd'];

$newsTitleChinese = $_POST['newsTitleChinese'];
$contentChinese = $_POST['contentChinese'];
$englishNewsid=0;

if(is_uploaded_file($_FILES["fileToAdd"]['tmp_name'])){
//check directory file exists or not if not create it
if (!file_exists('../uploads/newsImg/')) {
  mkdir('../uploads/newsImg/', 0777, true);
}
//change directory name
$target_dir = '../uploads/newsImg/';

$target_file = $target_dir . basename($_FILES["fileToAdd"]["name"]);
$uploadOk = 1;
//rename("test.txt", "test" . $date->format('Y-m-d H:i:sP') . ".txt");
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));


// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["fileToAdd"]["tmp_name"]);
  if($check !== false) {
    echo '<script language="javascript">alert("File is an image - ' . $check["mime"] . '.");//window.location.replace("../news.php")</script>';
    $uploadOk = 1;
  } else {
    echo '<script language="javascript">alert("File is not an image.");//window.location.replace("../news.php")</script>';
    $uploadOk = 0;
  }
}

// Check if file already exists
if (file_exists($target_file)) {
  echo '<script language="javascript">alert("Sorry, file already exists.");//window.location.replace("../news.php")</script>';
  $uploadOk = 0;
}

// Check file size
if ($_FILES["fileToAdd"]["size"] > 50000000) {
  echo '<script language="javascript">alert("Sorry, your file is too large.");//window.location.replace("../news.php")</script>';
  $uploadOk = 0;
}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {//&& $imageFileType != "mp4"
  echo '<script language="javascript">alert("Sorry, only JPG, JPEG, PNG & GIF files are allowed.");//window.location.replace("../news.php")</script>';
  $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
  echo '<script language="javascript">alert("Sorry, your file was not uploaded.");//window.location.replace("../news.php")</script>';
// if everything is ok, try to upload file
} else {
  $temp = explode(".", $_FILES["fileToAdd"]["name"]);
  date_default_timezone_set("Asia/Hong_Kong");
  $newfilename = date("Y_m_d_H_i") .'.' . end($temp);
  if (move_uploaded_file($_FILES["fileToAdd"]["tmp_name"], $target_dir . $newfilename)) {
    $dataID=date("ymdHi");
    /*$sql = "UPDATE `booking` SET `IsPaid`='T',bookingStatus='Waiting Approve', receiptPath='uploads/$email/$newfilename' WHERE bookingId='$bookingId'";
    mysqli_query($conn, $sql);*/
    //update the display position
    $sql = "UPDATE news
        SET display_order = display_order + 1
        WHERE display_order IN (1, 2, 3)";
    mysqli_query($conn, $sql);

    $sql = "UPDATE news_traditional_chinese
        SET display_order = display_order + 1
        WHERE display_order IN (1, 2, 3)";
    mysqli_query($conn, $sql);


    $sql = "INSERT INTO news (title,content,imgPath,display_order) VALUES ('$newsTitle','$content','uploads/newsImg/$newfilename','$newsDisplayOrderInadd')";
    mysqli_query($conn, $sql);
    $englishNewsid = mysqli_insert_id($conn);

    $sql = "INSERT INTO news_traditional_chinese (title,content,imgPath,news_english_id,display_order) VALUES ('$newsTitleChinese','$contentChinese','uploads/newsImg/$newfilename','$englishNewsid','$newsDisplayOrderInadd')";
    mysqli_query($conn, $sql);
  
    header('Location:../news.php');
    //echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
    mysqli_close($conn);
  } else {
    echo '<script language="javascript">alert("failed to upload");window.location.replace("../news.php")</script>';
  }

}
}else{
  if($_SERVER["REQUEST_METHOD"] == "POST"){

    $sql = "UPDATE news
    SET display_order = display_order + 1
    WHERE display_order IN (1, 2, 3)";
    mysqli_query($conn, $sql);

    $sql = "UPDATE news_traditional_chinese
        SET display_order = display_order + 1
        WHERE display_order IN (1, 2, 3)";
    mysqli_query($conn, $sql);

    $sql = "INSERT INTO news (title,content,imgPath,display_order) VALUES ('$newsTitle','$content','uploads/newsImg/default.jpg','$newsDisplayOrderInadd')";
    mysqli_query($conn, $sql);
    $englishNewsid = mysqli_insert_id($conn);

    $sql = "INSERT INTO news_traditional_chinese (title,content,imgPath,news_english_id,display_order) VALUES ('$newsTitleChinese','$contentChinese','uploads/newsImg/default.jpg','$englishNewsid','$newsDisplayOrderInadd')";
    mysqli_query($conn, $sql);
    header('Location:../news.php');
    //echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
    mysqli_close($conn);
}
}
/*
include 'conn.php';

$newsTitle = $_POST['newsTitle'];
$content = $_POST['content'];


if($_SERVER["REQUEST_METHOD"] == "POST"){

    $sql = "INSERT INTO news (title,content) VALUES ('$newsTitle','$content')";
    mysqli_query($conn, $sql);

    echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
    mysqli_close($conn);
}
*/

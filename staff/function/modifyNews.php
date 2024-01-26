<?php
   
session_start();
include 'conn.php';

$newsTitle = $_POST['newsTitle'];
$content = $_POST['content'];
$id = $_POST['newsId'];

$displayOrder = (int)$_POST['newsDisplayOrderId'];
$originalDisplayOrder =(int)$_POST['origialDisplayID'];

var_dump($displayOrder, $originalDisplayOrder);

//traditional chinese
$newsTitle_Traditional_chinese=$_POST['newsTitleChinese'];
$content_Traditional_chinese = $_POST['contentChinese'];
$id_Traditional_chinese = $_POST['newsIdTraditionalChinese'];

if(is_uploaded_file($_FILES["fileToUpload"]['tmp_name'])){

//check directory file exists or not if not create it
if (!file_exists('../uploads/newsImg/')) {
  mkdir('../uploads/newsImg/', 0777, true);
}
//change directory name
$target_dir = '../uploads/newsImg/';

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
//rename("test.txt", "test" . $date->format('Y-m-d H:i:sP') . ".txt");
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));


// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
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
if ($_FILES["fileToUpload"]["size"] > 50000000) {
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
  $temp = explode(".", $_FILES["fileToUpload"]["name"]);
  date_default_timezone_set("Asia/Hong_Kong");
  //$newfilename = date("Y_m_d_H_i") .'.' . end($temp);  
  $newfilename = $id . '.' . end($temp);
  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_dir . $newfilename)) {
    $dataID=date("ymdHi");

    if($displayOrder!=4){
      //swap position
      $sql = "UPDATE `news` SET `display_order`=$originalDisplayOrder WHERE display_order = $displayOrder";
      mysqli_query($conn, $sql);

      $sql = "UPDATE `news_traditional_chinese` SET `display_order`=$originalDisplayOrder WHERE display_order = $displayOrder";
      mysqli_query($conn, $sql);
    }
    /*$sql = "UPDATE `booking` SET `IsPaid`='T',bookingStatus='Waiting Approve', receiptPath='uploads/$email/$newfilename' WHERE bookingId='$bookingId'";
    mysqli_query($conn, $sql);*/
    $sql = "UPDATE `news` SET `title`='$newsTitle', `content`='$content', `imgPath`='uploads/newsImg/$newfilename', `display_order`='$displayOrder', WHERE id='$id'";
    //$sql = "UPDATE news (title,content,imgPath) VALUES ('$newsTitle','$content','uploads/newsImg/$newfilename')";
    mysqli_query($conn, $sql);

   

    //Chinese
    $sql = "UPDATE `news_traditional_chinese` SET `title`='$newsTitle_Traditional_chinese',`display_order`='$displayOrder', `content`='$content_Traditional_chinese', `imgPath`='uploads/newsImg/$newfilename' WHERE id='$id_Traditional_chinese'";
    mysqli_query($conn, $sql);
    header('Location:../news.php');
    //echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
    mysqli_close($conn);
  } else {
    echo '<script language="javascript">alert("failed to upload");//window.location.replace("../news.php")</script>';
  }

}

}else{
  if($_SERVER["REQUEST_METHOD"] == "POST"){

    if($displayOrder!=4){
      //swap position
      $sql = "UPDATE `news` SET `display_order`=$originalDisplayOrder WHERE display_order = $displayOrder";
      mysqli_query($conn, $sql);

      $sql = "UPDATE `news_traditional_chinese` SET `display_order`=$originalDisplayOrder WHERE display_order = $displayOrder";
      mysqli_query($conn, $sql);
    }

    $sql = "UPDATE `news` SET `title`='$newsTitle',`display_order`=$displayOrder, `content`='$content' WHERE id='$id'";
    mysqli_query($conn, $sql);  

    $sql = "UPDATE `news_traditional_chinese` SET `title`='$newsTitle_Traditional_chinese',`display_order`=$displayOrder, `content`='$content_Traditional_chinese' WHERE id='$id_Traditional_chinese'";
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

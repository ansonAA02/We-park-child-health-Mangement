<?php
include 'conn.php';

$newsId = $_GET['newsId'];


if($_SERVER["REQUEST_METHOD"] == "GET"){

    $sql = "DELETE FROM `news` WHERE `id`=$newsId";
    mysqli_query($conn, $sql);

    $sql = "DELETE FROM `news_traditional_chinese` WHERE `news_english_id`=$newsId";
    mysqli_query($conn, $sql);

   // echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
    mysqli_close($conn);
    header('Location:../news.php');

}

?>
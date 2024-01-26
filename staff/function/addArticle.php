<?php
include 'conn.php';

$articleTitle = $_POST['articleTitle'];
$link = $_POST['link'];

$articleTitleChinese = $_POST['articleTitleChinese'];
$englishArticle_id=0;

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $sql = "INSERT INTO article (title,link) VALUES ('$articleTitle','$link')";
    mysqli_query($conn, $sql);
    $englishArticle_id = mysqli_insert_id($conn);
    
    $sql = "INSERT INTO article_traditional_chinese (title,link,article_english_id) VALUES ('$articleTitleChinese','$link','$englishArticle_id')";
    mysqli_query($conn, $sql);
    header('Location:../news.php');
    //echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
    mysqli_close($conn);
}

?>
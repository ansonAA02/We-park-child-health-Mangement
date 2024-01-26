<?php

session_start();
require_once("conn.php");
if(isset($_GET['articleId'])){  
    $id = $_GET['articleId'];
    $sth = mysqli_query($conn, "SELECT * FROM `article` WHERE id='$id' ");

    while ($r = mysqli_fetch_assoc($sth)) {
        $rows[] = $r;

        $articleEnglishId = $r['id'];
        $news_chinese_result = mysqli_query($conn, "SELECT * FROM `article_traditional_chinese` WHERE article_english_id='$articleEnglishId'");

        while ($tradChineseRow = mysqli_fetch_assoc($news_chinese_result)) {
            $rows[] = $tradChineseRow;
        }
    }
    
    print json_encode($rows);
}else {//if(isset($_POST['articleId'])){  
    extract($_POST);
    /*$sth = mysqli_query($conn, "UPDATE `article` SET `title`='$articleTitle',`link`='$link' WHERE `id`='$articleId'");    
    echo '<script language="javascript">alert("Update Successfully!");window.location.replace("../news.php")</script>';
    */
    $sql = "UPDATE `article` SET `title`='$articleTitle',`link`='$link' WHERE `id`='$articleId'";
    mysqli_query($conn, $sql);

    $sql = "UPDATE `article_traditional_chinese` SET `title`='$articleTitleChinese',`link`='$link' WHERE `id`='$articleId_Tradition_Chinese'";
    mysqli_query($conn, $sql);
    header('Location:../news.php');
    //echo "<script>alert('Edit article successfully');window.location.href='../news.php';</script>";
}

?>
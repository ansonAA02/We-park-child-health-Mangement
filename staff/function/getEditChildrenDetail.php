<?php

session_start();
require_once("conn.php");
if(isset($_GET['childrenId'])){  
    $id = $_GET['childrenId'];
    $sth = mysqli_query($conn, "SELECT * FROM `watchchildren` WHERE watchChildrenID='$id' ");

    while ($r = mysqli_fetch_assoc($sth)) {
        $rows[] = $r;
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
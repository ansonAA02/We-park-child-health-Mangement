<?php

session_start();
require_once("conn.php");
if(isset($_GET['articleId'])){  
    $id = $_GET['articleId'];
    $sth = mysqli_query($conn, "SELECT * FROM `article` WHERE id='$id' ");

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
    echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
}

?>
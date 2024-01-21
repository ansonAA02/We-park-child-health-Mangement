<?php
session_start();
require_once("conn.php");
$id = $_GET['newsId'];
$sth = mysqli_query($conn, "SELECT * FROM `news` WHERE id='$id' ");

while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;

    $newsEnglishId = $r['id'];
    $news_chinese_result = mysqli_query($conn, "SELECT * FROM `news_traditional_chinese` WHERE news_english_id='$newsEnglishId'");

    while ($tradChineseRow = mysqli_fetch_assoc($news_chinese_result)) {
        $rows[] = $tradChineseRow;
    }
}

print json_encode($rows);
?>
<?php
include 'conn.php';

$articleId = $_GET['articleId'];


if($_SERVER["REQUEST_METHOD"] == "GET"){

    $sql = "DELETE FROM `article` WHERE `id`=$articleId";
    mysqli_query($conn, $sql);

   // echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
    mysqli_close($conn);
}

?>
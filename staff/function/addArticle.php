<?php
include 'conn.php';

$articleTitle = $_POST['articleTitle'];
$link = $_POST['link'];


if($_SERVER["REQUEST_METHOD"] == "POST"){

    $sql = "INSERT INTO article (title,link) VALUES ('$articleTitle','$link')";
    mysqli_query($conn, $sql);

    echo "<script>alert('Create Successfully');window.location.href='../news.php';</script>";
    mysqli_close($conn);
}

?>
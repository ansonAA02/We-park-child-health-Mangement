<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    require_once("./conn.php");
    $fromDate= $_GET["fromDate"];
    $toDate = $_GET["toDate"];
    $sql = "SELECT COUNT(`email`) as `count` FROM `public_user` WHERE DATE_FORMAT(`public_user`.creationTime,'%Y-%m') BETWEEN '$fromDate' AND '$toDate';";
    $count= mysqli_fetch_assoc(mysqli_query($conn, $sql))['count'];
    echo $count;
}


?>
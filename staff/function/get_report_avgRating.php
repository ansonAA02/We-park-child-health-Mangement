<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    require_once("./conn.php");
    $fromDate= $_GET["fromDate"];
    $toDate = $_GET["toDate"];
    $sql = "SELECT AVG(`rating`) as `rating` FROM `booking` 
    JOIN `events` ON `booking`.`eventId` = `events`.`eventId`
    WHERE `booking`.`rating` IS NOT NULL AND DATE_FORMAT(`events`.`start`,'%Y-%m')  BETWEEN '$fromDate' AND '$toDate';";
    $count= mysqli_fetch_assoc(mysqli_query($conn, $sql))['rating'];
    echo $count;
}


?>
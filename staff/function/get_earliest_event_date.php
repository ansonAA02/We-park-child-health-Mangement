<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    require_once("conn.php");
    $sql = "SELECT MIN(`start`) as `minDate`
    FROM `booking`
    JOIN events ON `events`.`eventId` = booking.`eventId`;";
    $result = mysqli_query($conn, $sql);
    $minDate = mysqli_fetch_assoc($result)["minDate"];

    echo json_encode(["minDate" => $minDate]);


}

?>
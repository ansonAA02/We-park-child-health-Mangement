<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    include "./conn.php";
    $bookingId = $_GET["bookingId"];

    $sql = "SELECT `participiants` FROM `events`
            LEFT JOIN `booking` ON `booking`.`eventId` = `events`.`eventId`
            WHERE `booking`.`bookingId` = '$bookingId';";

    $result = mysqli_query($conn, $sql);
    if (!$result) {
        echo "Query Error: " . mysqli_error($conn);
        exit;
    }
    $rc = mysqli_fetch_assoc($result);
    echo $rc["participiants"];
    $conn->close();
    exit();
}

?>
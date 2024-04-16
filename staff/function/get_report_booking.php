<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once("./conn.php");
    $labels = explode(",", $_POST["labels"]);
    $data = [];
    foreach ($labels as $label) {
        $sql = "SELECT COUNT(`bookingid`) as count FROM booking 
        JOIN `events` ON `booking`.`eventId` = `events`.`eventId`
        WHERE `events`.`start` LIKE '$label%';";
        $result = mysqli_query($conn, $sql);
        $count = mysqli_fetch_assoc($result)['count'];
        $data[] =  $count;
    }
    echo json_encode($data);
}

?>
<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    require_once("./conn.php");
    $fromDate = $_GET["fromDate"];
    $toDate  = $_GET["toDate"];
    $data = [];
    for ($weekday=0;$weekday<7;$weekday++) {
        $sql = "SELECT COUNT(`bookingid`) as count FROM booking 
        JOIN `events` ON `booking`.`eventId` = `events`.`eventId`
        WHERE DATE_FORMAT(`events`.`start`,'%Y-%m')  BETWEEN '$fromDate' AND '$toDate'
        AND WEEKDAY(`events`.`start`)=$weekday;";
        
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $count = mysqli_fetch_assoc($result)['count'];
            $data[] = (string)$count;
        } else {
            echo "SQL Error: " . mysqli_error($conn);
        }

    }
    echo json_encode($data);
}

?>
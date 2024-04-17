<?php
/*
For watch assignment, obtain the watch, and booking_children from database
and see which is the smallest, and assign it.
*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "./conn.php";
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $sql = "SELECT watchId FROM watch";
    $result = mysqli_query($conn, $sql);
    $watchIds = [];
    $childrenIds = [];
    $bookingIds = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $watchId = $row['watchId'];
            $watchIds[] = $watchId;
        }
    } else {
        echo "Error executing the query: " . mysqli_error($connection);
    }
    $sqlBookingChildren = "SELECT `booking_children`.`bookingId`, `booking_children`.`childrenId` 
    FROM `booking_children`
    INNER JOIN `booking` ON `booking`.`bookingId` = `booking_children`.`bookingId`
    INNER JOIN `events` ON `events`.`eventId` = `booking`.`eventId`
    WHERE `events`.`eventId` = ? AND (`booking`.`bookingStatus` != 
    'Rejected' OR `booking`.`bookingStatus` != 'Waiting Approve' )";
    echo $sqlBookingChildren;
    //hard code = E000000083
    $eventId = $_POST["eventId"];
    $stmt = $conn->prepare($sqlBookingChildren);
    $stmt->bind_param("s", $eventId);
    $stmt->execute();
    $resultBookingChildren = $stmt->get_result();

    if ($resultBookingChildren) {
        while ($row = mysqli_fetch_assoc($resultBookingChildren)) {
            $childId = $row['childrenId'];
            $childrenIds[] = $childId;
            echo $childId;
            $bookingId = $row["bookingId"];
            $bookingIds[] = $bookingId;
        }
        print_r($watchIds);
        echo "<br /><br />";

    } else {
        echo "Error executing the query: " . mysqli_error($conn);
    }
    $loop_length = 0;
    if (sizeof($childrenIds) > sizeof($watchIds)) {
        $loop_length = sizeof($watchIds);
    } else {
        $loop_length = sizeof($childrenIds);
    }
    for ($i = 0; $i < $loop_length; $i++) {

        $assignWatchSql = "UPDATE booking_children SET `watchId` =  '" . $watchIds[$i] . "' WHERE `booking_children`.`bookingId` = '" . $bookingIds[$i] . "' AND " . "`childrenId` = '" . $childrenIds[$i] . "'";
        print ($assignWatchSql . "<br />");
        $result = $conn->query($assignWatchSql);
        if ($result === false) {
            echo "Query failed: " . $conn->error;
        } else {
            echo "Query executed successfully. Affected rows: " . $conn->affected_rows;
        }
    }
    print_r($childrenIds);
    $conn->close();
}
?>
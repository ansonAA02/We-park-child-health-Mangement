<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include "./conn.php";
    $bookingId = $_POST["bookingId"];
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $sql = "SELECT watchId FROM watch WHERE `watch`.`status` = 'activate";
    $result = mysqli_query($conn, $sql);
    $watchIds = [];
    $childrenIds = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $watchId = $row['watchId'];
            $watchIds[] = $watchId;
        }
    } else {
        // echo "Error executing the query: " . mysqli_error($connection);
    }
    $sqlBookingChildren = "SELECT `booking_children`.`childrenId`  FROM `booking_children`
    WHERE `booking_children`.`bookingId` = ?";
    //echo $sqlBookingChildren;
    //hard code = E000000083
    $stmt = $conn->prepare($sqlBookingChildren);
    $stmt->bind_param("s", $bookingId);
    $stmt->execute();
    $resultBookingChildren = $stmt->get_result();

    if ($resultBookingChildren) {
        while ($row = mysqli_fetch_assoc($resultBookingChildren)) {
            $childId = $row['childrenId'];
            $childrenIds[] = $childId;
            //  echo $childId;
        }
        //print_r($watchIds);
        //echo "<br />";

    } else {
        //echo "Error executing the query: " . mysqli_error($conn);
    }
    $loop_length = 0;
    if (sizeof($childrenIds) > sizeof($watchIds)) {
        $loop_length = sizeof($watchIds);
    } else {
        $loop_length = sizeof($childrenIds);
    }

    for ($i = 0; $i < $loop_length; $i++) {

        $assignWatchSql = "UPDATE booking_children SET `watchId` =  '" . $watchIds[$i] . "' WHERE `booking_children`.`bookingId` = '" . $bookingId . "' AND " . "`childrenId` = '" . $childrenIds[$i] . "'";
        // print ($assignWatchSql . "<br />");
        $result = $conn->query($assignWatchSql);
        if ($result === false) {
            //echo "Query failed: " . $conn->error;
        } else {
            //echo "Query executed successfully. Affected rows: " . $conn->affected_rows;
        }

        $changeWatchStatusSQL = "UPDATE watch SET `status` =  'in use'  WHERE `watchID` = '" . $watchIds[$i] . "'";

        $result = $conn->query($changeWatchStatusSQL);
        if ($result === false) {
            //echo "Query failed: " . $conn->error;
        } else {
            //echo "Query executed successfully. Affected rows: " . $conn->affected_rows;
        }

        $updateWatchChildrenSQL = "INSERT INTO watchChildren (childrenID, watchId ) VALUES('{$childrenIds[$i]}','{$watchIds[$i]}')";

        $result = $conn->query($updateWatchChildrenSQL);
        if ($result === false) {
            //echo "Query failed: " . $conn->error;
        } else {
            //echo "Query executed successfully. Affected rows: " . $conn->affected_rows;
        }
    }
    $sqlUpdateBookingStatus = "UPDATE booking SET `booking`.`bookingStatus` = 'Checked In' WHERE `booking`.`bookingId` = ?";
    $stmt = $conn->prepare($sqlUpdateBookingStatus);
    $stmt->bind_param("s", $bookingId);

    if ($stmt->execute()) {
        echo "<script>Alert('Checked In')</script>";
    } else {
        echo "<script>Alert('Fail Check In')</script>";
    }
    $conn->close();
    header("Location:../bookingRecord.php");
}

?>
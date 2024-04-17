<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include "./conn.php";
    $childrenToBeAdded = json_decode($_POST['childrenToBeAdded'], true);
    $idToBeDeleted = json_decode($_POST["idToBeDeleted"], true);
    $bookingId = $_POST["bookingId"];

    $childrenToBeAddedNo = count($childrenToBeAdded);
    $idToBeDeletedNo = count($idToBeDeleted);
    $differenceForBooking = $childrenToBeAddedNo - $idToBeDeletedNo; # eg -2 -1 +1 +2
    $differenceForEvent = $childrenToBeAddedNo - $idToBeDeletedNo; # eg -2 -1 +1 +2

    if ($differenceForBooking !== 0) {
        if ($differenceForEvent > 0) {
            $differenceForEvent = "-" . $differenceForEvent;
        } else {
            $differenceForEvent = "+" . abs($differenceForEvent);
        }
        $sql_update_events = "UPDATE events INNER JOIN `booking` ON `booking`.`eventId` = `events`.`eventId` SET `events`.`participiants` = `events`.`participiants` $differenceForEvent  WHERE `booking`.`bookingId`='$bookingId';";
        echo $sql_update_events;
        $result = mysqli_query($conn, $sql_update_events);
        if (!$result) {
            $error_message = mysqli_error($conn);
            echo "SQL Error: " . $error_message;
        }
        if ($differenceForBooking > 0) {
            $differenceForBooking = "+" . $differenceForBooking;
        }
        $sql_update_booking = "UPDATE booking  SET `booking`.`number` = `booking`.`number` $differenceForBooking  WHERE `booking`.`bookingId`='$bookingId';";
        $result = mysqli_query($conn, $sql_update_booking);
        if (!$result) {
            $error_message = mysqli_error($conn);
            echo "SQL Error: " . $error_message;
        }

    }
    echo $bookingId;
    print_r(($childrenToBeAdded));

    foreach ($childrenToBeAdded as $childToBeAdded) {
        $sql_fetch_email = "SELECT `email` FROM `booking` WHERE `bookingId` = '$bookingId';";
        $result = mysqli_query($conn, $sql_fetch_email);
        $email = mysqli_fetch_assoc($result)["email"];
        $sql_children = "INSERT INTO `children` (`id`, `email`, `firstName`, `lastName`, `age`, `gender`, `specialNeed`, `contact_phone`) VALUES (?, ?, ?, ?, ?, ?, ?, ?);";
        $stmt_children = $conn->prepare($sql_children);
        $stmt_children->bind_param(
            "ssssssss",
            $childToBeAdded["id"],
            $email,
            $childToBeAdded["firstName"],
            $childToBeAdded["lastName"],
            $childToBeAdded["age"],
            $childToBeAdded["gender"],
            $childToBeAdded["specialNeed"],
            $childToBeAdded["contact_phone"]
        );
        if ($stmt_children->execute()) {
        } else {
            echo "Error Message: " . $stmt_children->error;
        }
        $sql_bookingChildren = "INSERT INTO `booking_children`(`bookingId`,`childrenId`) VALUES(?,?);";
        $stmt_bookingChildren = $conn->prepare($sql_bookingChildren);
        $stmt_bookingChildren->bind_param("ss", $bookingId, $childToBeAdded["id"]);
        if ($stmt_bookingChildren->execute()) {
        } else {
            echo "Error Message: " . $stmt_bookingChildren->error;
        }
    }
    foreach ($idToBeDeleted as $id) {
        $sql_delete = "UPDATE `booking_children` SET `booking_children`.`isDeleted` = TRUE  WHERE `booking_children`.`bookingId` = '$bookingId'
        AND `booking_children`.`childrenId`='$id';";
        if (!$conn->query($sql_delete)) {
            echo "SQL Error: " . $conn->error;

        }
    }

}

?>
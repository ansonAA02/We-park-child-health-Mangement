<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include "./conn.php";
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $bookingId = $_POST["bookingId"];
    $sqlUpdateWatchStatus = "UPDATE watch
        JOIN booking_children ON booking_children.watchId = watch.watchId
        SET `watch`.`status` = 'activate'
        WHERE bookingId = ? AND `watch`.`status` = 'in use'";
    $stmt = $conn->prepare($sqlUpdateWatchStatus);

    $stmt->bind_param("s", $bookingId);
    $stmt->execute();

    $sqlUpdateBookingStatus = "UPDATE booking
        SET `booking`.`bookingStatus` = 'Completed'
        WHERE `booking`.`bookingId` = ? ";
    $stmt = $conn->prepare($sqlUpdateBookingStatus);

    $stmt->bind_param("s", $bookingId);
    $stmt->execute();

    $sqlDeleteChildren = "DELETE watchchildren FROM `watchchildren`
        JOIN `booking_children` ON `booking_children`.`childrenId` = `watchchildren`.`childrenId`
        WHERE `booking_children`.`bookingId` = ?";
    $stmt = $conn->prepare($sqlDeleteChildren);

    // Check if the statement was prepared successfully
    if ($stmt !== false) {
        // Bind the parameter
        $stmt->bind_param("s", $bookingId);

        // Execute the statement
        $stmt->execute();


        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing the statement: " . $conn->error;
    }

    // Close the database connection
    $conn->close();
    header("location:../bookingRecord.php");
}

?>
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST" || $_SERVER["REQUEST_METHOD"] === "GET") {
    include "./conn.php";
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $bookingId = $_GET["bookingId"];
    $sqlUpdateWatchStatus = "UPDATE watch
        JOIN booking_children ON booking_children.watchId = watch.watchId
        SET watch.isOccupied = false
        WHERE bookingId = ? AND isOccupied = true";
    $stmt = $conn->prepare($sqlUpdateWatchStatus);

    $stmt->bind_param("s", $bookingId);
    if ($stmt->execute()) {
        echo "Update watch Status successful.";
    } else {
        echo "Error executing the statement: " . mysqli_error($conn);
    }

    $sqlUpdateBookingStatus = "UPDATE booking
        SET `booking`.`bookingStatus` = 'Completed'
        WHERE `booking`.`bookingId` = ? ";
    $stmt = $conn->prepare($sqlUpdateBookingStatus);

    $stmt->bind_param("s", $bookingId);
    if ($stmt->execute()) {
        echo "Update Booking Status successful.";
    } else {
        echo "Error executing the statement: " . mysqli_error($conn);
    }

    $sqlDeleteChildren = "DELETE watchchildren FROM `watchchildren`
        JOIN `booking_children` ON `booking_children`.`childrenId` = `watchchildren`.`childrenId`
        WHERE `booking_children`.`bookingId` = ?";
    $stmt = $conn->prepare($sqlDeleteChildren);

    // Check if the statement was prepared successfully
    if ($stmt !== false) {
        // Bind the parameter
        $stmt->bind_param("s", $bookingId);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Delete Children successful.";
        } else {
            echo "Error executing the statement: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing the statement: " . $conn->error;
    }

    // Close the database connection
    $conn->close();
}

?>
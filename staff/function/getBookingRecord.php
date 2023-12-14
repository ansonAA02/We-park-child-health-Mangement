<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    include "./conn.php";
    session_start();
    $keyword = "%" . $_POST["keyword"] . "%";
    $page_no = $_POST["page"];
    $row_each_page = $_POST["row_each_page"];
    $order_by = $_POST["order_by"];
    $order_sequence = $_POST["order_sequence"];
    $offset = ($page_no - 1) * $row_each_page;

    $sql = "SELECT p.number, p.bookingId, p.email, p.bookingStatus, p.freeback, p.rating, p.receiptPath, events.start, 
    events.end, c1.phone AS phone1, c2.phone AS phone2 FROM events JOIN booking AS p ON events.eventId = p.eventId 
    LEFT JOIN organization AS c1 ON p.email = c1.email LEFT JOIN public_user AS c2 ON p.email = c2.email 
    WHERE events.isCancel = 'F' AND 
    (   
        p.bookingId LIKE ? OR
         p.number LIKE ? OR p.email LIKE ? OR events.start LIKE ? OR events.end LIKE ? OR c1.phone LIKE ? 
         ) ORDER BY $order_by  $order_sequence LIMIT ?, ?;";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        // Handle prepare() error
        echo "Error: " . $conn->error;
        // Or use $conn->errno and $conn->error to get the error code and message
    } else {
        // Proceed with binding parameters and executing the statement
        // ...
    }

    if ($stmt) {
        $stmt->bind_param("sssssssi", $keyword, $keyword, $keyword, $keyword, $keyword, $keyword, $offset, $row_each_page);

        $stmt->execute();

        $result = $stmt->get_result();

        // Fetch the results row by row
        $data = array();
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();
    } else {
        // Handle prepare() failure
        echo "Error: " . $conn->error;
    }
    $sql = "SELECT COUNT(p.bookingId) AS `count`
    FROM events
    JOIN booking AS p ON events.eventId = p.eventId
    LEFT JOIN organization AS c1 ON p.email = c1.email
    LEFT JOIN public_user AS c2 ON p.email = c2.email
    WHERE events.isCancel = 'F' AND (
          p.bookingId LIKE ? OR
          p.number LIKE ? OR
          p.email LIKE ? OR
          events.start LIKE ? OR
          events.end LIKE ? OR
          c1.phone LIKE ?
    )";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $keyword, $keyword, $keyword, $keyword, $keyword, $keyword);
    if (!$stmt) {
        echo $stmt->error;
    } else {
        $stmt->execute();
        $result = $stmt->get_result();
        $rc = $result->fetch_assoc();
        $data[] = ["total_number" => $rc['count']];
        $stmt->close();
    }
    echo (json_encode($data));

    $conn->close();

    //   echo $results;
    /*
        $countSQL = "SELECT COUNT(`bookingId`) AS total_count FROM `booking`
        JOIN 
        AND (`booking`.`bookingId` LIKE ?
        OR `booking`.`number` LIKE ?
        OR `status` LIKE ?);";
        //OR `delivery_personnel` LIKE ?);";

        $countStmt = $conn->prepare($countSQL);
        /*if ($countStmt === false) {
            die("Prepare statement failed: " . $conn->error);
        }
        $countStmt->bind_param("ssss", $delivery_personnel, $keyword, $keyword, $keyword);
        $countStmt->execute();
        $countResult = $countStmt->get_result();
        $totalCount = $countResult->fetch_assoc()['total_count'];
        $countStmt->close();


        $sql = "SELECT `id`, `datetime`, `order`.`username`, `order`.`address`, `order`.`status`, `contact`,`order`.`delivery_personnel`
        FROM `order`
        INNER JOIN `users` ON `users`.`username` = `order`.`username`
        WHERE `order`.`delivery_personnel` = ?
        AND (`id` LIKE ? OR `order`.`username` LIKE ? OR `order`.`status` LIKE ? OR `delivery_personnel` LIKE ? OR `order`.`address` LIKE ?)
        ORDER BY  $order_by $order_sequence
        LIMIT ? offset ?;";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("ssssssii", $delivery_personnel, $keyword, $keyword, $keyword, $keyword, $keyword, $row_each_page, $offset);
        $stmt->execute();


        $result = $stmt->get_result();
        $data = [];
        if ($conn->error) {
            echo "Failed to prepare the statement: " . $conn->error;
        }
        while ($rc = mysqli_fetch_assoc($result)) {
            $data[] = $rc;
        }
        $data[] = ["total" => $totalCount];
        echo json_encode($data);

        $stmt->close();
        mysqli_close($conn);
        exit();
    */
}
?>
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
    events.end, c1.phone AS phone1, c2.phone AS phone2 ,p.isPaid FROM events JOIN booking AS p ON events.eventId = p.eventId 
    LEFT JOIN organization AS c1 ON p.email = c1.email 
    LEFT JOIN public_user AS c2 ON p.email = c2.email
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


}
?>
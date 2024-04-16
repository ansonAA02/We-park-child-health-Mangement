<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once("conn.php");
    $keyword = "%" . $_POST["keyword"] . "%";
    $page_no = $_POST["page"];
    $row_each_page = $_POST["row_each_page"];
    $order_by = $_POST["order_by"];
    $order_sequence = $_POST["order_sequence"];
    $offset = ($page_no - 1) * $row_each_page;

    $sql = "SELECT *
        FROM booking
        LEFT JOIN events ON booking.eventId = events.eventId
        LEFT JOIN user ON user.email = booking.email
        WHERE booking.freeback IS NOT NULL AND
        (
            booking.`bookingId` LIKE ? OR
            booking.freeback LIKE ?
        )
        ORDER BY isShowFeedback DESC, $order_by $order_sequence
        LIMIT ?, ?;";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sssi", $keyword, $keyword, $offset, $row_each_page);

    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while ($rc = mysqli_fetch_assoc($result)) {
        switch ($rc["type"]) {
            case "public_user":
                $sqlUsername = "SELECT `first_name`, `last_name` FROM `public_user` WHERE `public_user`.`email` = '{$rc['email']}';";
                $rs = mysqli_query($conn, $sqlUsername);
                $rcUsername = mysqli_fetch_assoc($rs);
                $rc['username'] = $rcUsername["first_name"] . " " . $rcUsername["last_name"];
                break;
            case "organization":
                $sqlUsername = "SELECT `name` FROM `organization` WHERE `organization`.`email` = '{$rc['email']}';";
                $rs = mysqli_query($conn, $sqlUsername);
                $rcUsername = mysqli_fetch_assoc($rs);
                $rc["username"] = $rcUsername["name"];
                break;
        }
        // echo ($rc["username"]);
        $data[] = $rc;
    }
    $stmt->close();
    $sql = "SELECT COUNT(bookingId) as count
    FROM booking
    LEFT JOIN events ON booking.eventId = events.eventId
    LEFT JOIN user ON user.email = booking.email
    WHERE booking.freeback IS NOT NULL AND
    (
        booking.`bookingId` LIKE ? OR
        booking.freeback LIKE ?
    )
    ORDER BY isShowFeedback DESC, $order_by $order_sequence";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ss", $keyword, $keyword);
    $stmt->execute();
    $result = $stmt->get_result();
    $rc = $result->fetch_assoc();
    $data[] = ["total_number" => $rc['count']];
    $stmt->close();
    $conn->close();
    //print_r($data);
    echo json_encode($data);
}

?>
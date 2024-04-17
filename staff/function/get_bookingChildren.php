<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    require_once ("./conn.php");
    $bookingId = $_GET["bookingId"];
    $sql = "SELECT `id`, `firstName`, `lastName`, `age`, `gender`, `specialNeed`,`watchId` FROM children 
    INNER JOIN `booking_children` ON `booking_children`.childrenId = `children`.id
    WHERE `booking_children`.bookingId= ? AND
    `booking_children`.`isDeleted`=false;";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $bookingId);

    if (!$stmt->execute()) {
        echo "Error executing statement: " . $stmt->error;
    } else {
        $result = $stmt->get_result();
        $childrenData = [];
        while ($row = $result->fetch_assoc()) {
            $childrenData[] = $row;
        }
        echo json_encode($childrenData);
    }
}
?>
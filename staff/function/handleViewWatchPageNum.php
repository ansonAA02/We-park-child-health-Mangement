<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keyword = $_POST['keyword'];
  
    $sql = "SELECT * FROM watch WHERE 
        watchID LIKE '%" . $keyword . "%' OR
        watchName LIKE '%" . $keyword . "%' OR
        status LIKE '%" . $keyword . "%' OR
        modelNumber LIKE '%" . $keyword . "%' OR
        serialNumber LIKE '%" . $keyword . "%' OR
        MacAddress LIKE '%" . $keyword . "%'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = array();

        while ($row = $result->fetch_assoc()) {
            $data[] = $row; // 將每一行添加到陣列中
        }
        // 在返回 JSON 之前確保編碼為 UTF-8
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(array("message" => "0 results"), JSON_UNESCAPED_UNICODE);
    }
}
?>

<?php
include 'conn.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 执行查询
    $sql = "SELECT *
            FROM watchchildren
            INNER JOIN watch ON watchchildren.watchID = watch.watchID
            INNER JOIN children ON watchchildren.childrenID = children.id
            WHERE children.email = '$_SESSION[email]'
            ORDER BY heartBeatAccidentTime ASC";



    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = array();

        while ($row = $result->fetch_assoc()) {
            $data[] = $row; // 將每一行添加到陣列中
        }
        // 在返回 JSON 之前確保編碼為 UTF-8
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
} else {
    http_response_code(405);
    echo json_encode(["error" => "只接受 POST 请求"], JSON_UNESCAPED_UNICODE);
}


?>

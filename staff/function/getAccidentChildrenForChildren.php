<?php
include 'conn.php';

// 确保只响应POST请求
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 获取前端发送的关键词
    $keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';

    // 使用参数化查询以增加安全性
    $sql = "SELECT *
            FROM watchchildren
            INNER JOIN watch ON watchchildren.watchID = watch.watchID
            INNER JOIN children ON watchchildren.childrenID = children.id
            WHERE accidentMessage IS NOT NULL AND
                  (children.firstName LIKE ? OR
                   children.lastName LIKE ? OR
                   watch.watchName LIKE ? OR
                   children.contact_phone LIKE ? OR
                   watchchildren.accidentMessage LIKE ?)
            ORDER BY heartBeatAccidentTime ASC";

    // 准备SQL语句
    $stmt = $conn->prepare($sql);
    $likeKeyword = '%' . $keyword . '%';
    $stmt->bind_param("sssss", $likeKeyword, $likeKeyword, $likeKeyword, $likeKeyword, $likeKeyword);

    // 执行查询
    $stmt->execute();
    $result = $stmt->get_result();

    // 处理查询结果
    if ($result->num_rows > 0) {
        $data = array();
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([]); // 如果没有结果，返回空数组
    }

    // 关闭statement
    $stmt->close();
} else {
    http_response_code(405);
    echo json_encode(["error" => "只接受 POST 请求"], JSON_UNESCAPED_UNICODE);
}
?>
<?php
require 'conn.php'; // 数据库连接

if (isset($_POST['watchId'])) {
    $watchId = $_POST['watchId'];

    // 删除SQL语句
    $sql = "DELETE FROM watch WHERE watchID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $watchId);

    if ($stmt->execute()) {
        echo 'success'; // 如果删除成功，发送成功消息
    } else {
        echo 'error'; // 如果删除失败，发送错误消息
    }
    $stmt->close();
    $conn->close();
}
?>

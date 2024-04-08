<?php
include 'conn.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $orderByColumn = isset($_SESSION['WatchFormSorting'][0]) ? $_SESSION['WatchFormSorting'][0] : ''; // 檢查並獲取排序的欄位名稱
    $orderByDirection = isset($_SESSION['WatchFormSorting'][1]) ? $_SESSION['WatchFormSorting'][1] : '';
    
    $keyword = $_POST['keyword'];
    $pageNum = $_POST['pageNum'];
    
    $low = $pageNum * 10;
    
    $high = 10;
    $sql = "SELECT * FROM watch WHERE 
    watchID LIKE '%" . $keyword . "%' OR
    watchName LIKE '%" . $keyword . "%' OR
    status LIKE '%" . $keyword . "%' OR
    modelNumber LIKE '%" . $keyword . "%' OR
    serialNumber LIKE '%" . $keyword . "%' OR
    MacAddress LIKE '%" . $keyword . "%'
        ORDER BY $orderByColumn $orderByDirection
        LIMIT $low, $high";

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
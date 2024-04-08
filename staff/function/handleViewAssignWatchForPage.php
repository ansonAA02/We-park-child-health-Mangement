<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keyword = $_POST['keyword'];
    
    $sql = "SELECT 
                    WatchChildren.*, 
                    Watch.watchName, 
                    Children.firstName, 
                    Children.lastName,
                    watch.watchID
                FROM 
                    WatchChildren
                JOIN 
                    Watch ON WatchChildren.watchID = Watch.watchID
                JOIN 
                    Children ON WatchChildren.childrenID = Children.id
                WHERE 
                    WatchChildren.watchID LIKE '%$keyword%' OR
                    WatchChildren.childrenID LIKE '%$keyword%' OR
                    WatchChildren.matchWithChildrenTime LIKE '%$keyword%' OR
                    WatchChildren.lowestHeartBeat LIKE '%$keyword%' OR
                    WatchChildren.highestHeartBeat LIKE '%$keyword%' OR
                    WatchChildren.locationName LIKE '%$keyword%' OR
                    Watch.watchName LIKE '%$keyword%' OR
                    Children.firstName LIKE '%$keyword%' OR
                    Children.lastName LIKE '%$keyword%'";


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

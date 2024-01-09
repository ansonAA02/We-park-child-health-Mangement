<?php
include 'conn.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keyword = $_POST['keyword'];
    $pageNum = $_POST['pageNum'];
    $orderByColumn = isset($_SESSION['ApllicationFormSorting'][0]) ? $_SESSION['ApllicationFormSorting'][0] : ''; // 檢查並獲取排序的欄位名稱
    $orderByDirection = isset($_SESSION['ApllicationFormSorting'][1]) ? $_SESSION['ApllicationFormSorting'][1] : ''; // 檢查並獲取排序的方向
    if ($pageNum == 0) {
        $low = $pageNum * 10;
    } else {
        $low = $pageNum * 10 - 1;
    }
    $high = ($pageNum) + 1 * 10 - 1;
    $sql = "SELECT * FROM training_application  
    WHERE
    school_mail LIKE '%" . $_SESSION['email'] . "%' AND
    (
        training_application_id LIKE '%" . $keyword . "%' OR
        training_type LIKE '%" . $keyword . "%' OR
        school_name LIKE '%" . $keyword . "%' OR
        contact_person LIKE '%" . $keyword . "%' OR
        contact_phone LIKE '%" . $keyword . "%' OR
        belong_grade LIKE '%" . $keyword . "%' OR
        venue LIKE '%" . $keyword . "%' OR
        number_of_people LIKE '%" . $keyword . "%' OR
        training_date LIKE '%" . $keyword . "%' OR
        training_start_time LIKE '%" . $keyword . "%' OR
        training_end_time LIKE '%" . $keyword . "%' OR
        training_programs LIKE '%" . $keyword . "%' OR
        application_datetime LIKE '%" . $keyword . "%' OR
        application_status LIKE '%" . $keyword . "%'
    )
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
<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keyword = $_POST['keyword'];
    $sql1 = "SELECT COUNT(training_application_id) as c FROM training_application";
    $result1 = mysqli_query($conn, $sql1);
    $data = mysqli_fetch_assoc($result1);
    $count = $data['c'];
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;


    $num = 8;

    $total = ceil($count / $num);
    if ($page <= 1) {
        $page = 1;
    }
    if ($page >= $total) {
        $page = $total;
    }
    $offset = ($page - 1) * $num;
    $offset = $offset < 0 ? 0 : $offset;
   

    $sql = "SELECT * FROM training_application  LIMIT $offset, $num WHERE 
        training_application_id LIKE '%" . $keyword . "%' OR
        training_type LIKE '%" . $keyword . "%' OR
        school_name LIKE '%" . $keyword . "%' OR
        school_mail LIKE '%" . $keyword . "%' OR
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
        application_status LIKE '%" . $keyword . "%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {


        while ($row = $result->fetch_assoc()) {
            $data[] = $row; // 将每一行添加到数组中
        }
    } else {
        echo "0 results";
    }

    echo json_encode($data);
}

?>
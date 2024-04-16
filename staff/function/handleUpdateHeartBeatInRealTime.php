<?php
include 'conn.php';
if(isset($_POST['macAdd']) && isset($_POST['heartBeat'])) {
    date_default_timezone_set('Asia/Hong_Kong');

    $macAddress = $_POST['macAdd'];
    $heartBeat = $_POST['heartBeat'];

    $findIDSql = "SELECT watchID FROM watch WHERE MacAddress = '$macAddress'";

    $result = mysqli_query($conn, $findIDSql);

    if($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $watchID = $row['watchID'];

        $sql = "UPDATE watchChildren SET heartBeat = '$heartBeat' WHERE watchID = '$watchID'";
        
        if(mysqli_query($conn, $sql)) {
            echo "HeartBeat updated successfully";
        } else {
            echo "Error updating HeartBeat: " . mysqli_error($conn);
        }

    } else {
        echo "No matching watch found";
    }
} else {
    http_response_code(400);
    echo "No data";
}
?>

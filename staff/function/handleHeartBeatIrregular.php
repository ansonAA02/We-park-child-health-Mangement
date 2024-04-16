<?php
include 'conn.php';
if(isset($_POST['watchChildrenId']) && isset($_POST['message'])) {
    date_default_timezone_set('Asia/Hong_Kong');

    $watchChildrenId = $_POST['watchChildrenId'];
    $message = $_POST['message'];
    $heartBeat = $_POST["heartBeat"];
    $heartBeatAccidentTime = date("Y-m-d H:i:s");
    $sql = "UPDATE watchChildren 
    SET heartBeatAccidentTime = '$heartBeatAccidentTime', 
    accidentMessage = '$message'
    WHERE watchChildrenId = '$watchChildrenId'";
    mysqli_query($conn, $sql);


} else {
   
    http_response_code(400);
    echo "No data";
}
?>

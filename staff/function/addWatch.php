<?php 
session_start();
require_once("conn.php");

if(isset($_POST['addwatch'])){    
    extract($_POST);

    // 获取当前最大的 watchID
    $sql = "SELECT MAX(watchID) AS maxWatchID FROM `watch`";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);

    // 提取数字部分并递增
    $maxIdNum = intval(substr($rc["maxWatchID"], 1)) + 1;
    $newWatchID = 'W' . str_pad($maxIdNum, 3, '0', STR_PAD_LEFT);

    // 使用预处理语句插入新记录
    $stmt = $conn->prepare("INSERT INTO watch (watchID, watchName, status, modelNumber, serialNumber, MacAddress) VALUES (?, ?, 'activate', ?, ?, ?)");
    $stmt->bind_param("sssss", $newWatchID, $Watch_Name, $Model_Number, $Serial_Number, $MacAddress);
    
    if($stmt->execute()){
        echo "<script>alert('Added Watch Successfully');history.back();</script>";
    } else {
        echo "<script>alert('Failed to add watch');history.back();</script>";
    }

    $stmt->close();
}
?>
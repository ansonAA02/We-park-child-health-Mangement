<?php
// 假设您已经有了连接数据库的代码 $conn
include 'conn.php';

$pythonScriptPath = 'scan_devices.py';
$output = shell_exec("python.exe $pythonScriptPath");
$devices = json_decode($output, true);

// 准备查询以检查 MAC 地址是否存在
$stmt = $conn->prepare("SELECT COUNT(*) FROM watch WHERE MacAddress = ?");

$filteredDevices = [];

foreach ($devices as $device) {
    // 检查设备名是否以"HUAWEI"开头
    if (strpos($device['name'], "HUAWEI") === 0) {
        // 检查数据库中是否存在 MAC 地址
        $stmt->bind_param("s", $device['mac']);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();

        if ($count == 0) {
            // 如果 MAC 地址在数据库中不存在，则添加到筛选后的设备列表
            $filteredDevices[] = $device;
        }
    }
}

// 关闭预处理语句
$stmt->close();

// 返回筛选后的设备列表
echo json_encode($filteredDevices);
?>

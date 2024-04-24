<?php

$sql = "SELECT `watch`.`watchID`,`MacAddress`,`locationName` FROM watchchildren 
LEFT JOIN watch ON watchChildren.watchId  = watch.watchId;";
include "./conn.php";
$result = mysqli_query($conn, $sql);
$data = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}
echo json_encode($data);
?>
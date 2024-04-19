<?php
include 'conn.php';
if (isset($_POST['checkOutWatchID'])) {
    $watchChildrenID = $_POST['checkOutWatchID'];
    echo $watchChildrenID;
    $sql = "SELECT watchID FROM watchchildren WHERE watchChildrenID = '$watchChildrenID'";
    $result = mysqli_query($conn, $sql);
    $sql = "SELECT watchID FROM watchchildren WHERE watchChildrenID = '$watchChildrenID'";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        $watchID = $row['watchID'];
        echo $watchID;
        $sql = "UPDATE watch SET `status` = 'activate' WHERE watchID = '$watchID'";
        mysqli_query($conn, $sql);
    }


    $sql = "DELETE FROM watchchildren WHERE watchChildrenID = '$watchChildrenID' ";
    $result = mysqli_query($conn, $sql);



}
header("Location: ../watchWithChildren.php");

?>
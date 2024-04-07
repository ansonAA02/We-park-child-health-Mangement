<?php
include 'conn.php';
if (isset($_POST['checkOutWatchID'])) {
    $watchChildrenID = $_POST['checkOutWatchID'];
    echo $watchChildrenID;

    $sql="DELETE FROM watchchildren WHERE watchChildrenID = '$watchChildrenID' ";
    $result = mysqli_query($conn, $sql);

}
header("Location: ../watchWithChildren.php");

?>
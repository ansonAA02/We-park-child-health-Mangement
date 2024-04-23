<?php
include 'conn.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $childID = $_POST['massignChild'];
    $watchID = $_POST['massignWatch'];
    $LowestHeartBeat = $_POST['massignLowestHeartBeat'];
    $HighHeartBeat = $_POST['massignHighHeartBeat'];

    $watchChildrenID = $_POST['mwcHide'];
    echo $watchChildrenID ." ".$childID . "  " . $watchID . "  " . $LowestHeartBeat . "  " . $HighHeartBeat;


    $sql = "SELECT watchID FROM watchchildren WHERE watchChildrenID = '$watchChildrenID'";
    $result = mysqli_query($conn, $sql);
 
    if ($row = mysqli_fetch_assoc($result)) {
        $watchIDForRelease = $row['watchID'];
        echo $watchIDForRelease;
        $sql = "UPDATE watch SET `status` = 'activate' WHERE watchID = '$watchIDForRelease'";
        mysqli_query($conn, $sql);
    }

    $sql = "UPDATE watchchildren SET 
            childrenID = '$childID',
            watchID = '$watchID',
            lowestHeartBeat = '$LowestHeartBeat',
            highestHeartBeat = '$HighHeartBeat'
            WHERE watchChildrenID = '$watchChildrenID'";

    mysqli_query($conn, $sql);

    $sql = "UPDATE watch SET `status` = 'in use' WHERE watchID = '$watchID'";
    mysqli_query($conn, $sql);
}
 header("Location: ../watchWithChildren.php");
<?php
include 'conn.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $childID = $_POST['massignChild'];
    $watchID = $_POST['massignWatch'];
    $LowestHeartBeat = $_POST['massignLowestHeartBeat'];
    $HighHeartBeat = $_POST['massignHighHeartBeat'];
    echo $childID . "  " . $watchID . "  " . $LowestHeartBeat . "  " . $HighHeartBeat;

    $watchChildrenID = $_POST['mwcHide'];

    $sql = "UPDATE watchchildren SET 
            childrenID = '$childID',
            watchID = '$watchID',
            lowestHeartBeat = '$LowestHeartBeat',
            highestHeartBeat = '$HighHeartBeat'
            WHERE watchChildrenID = '$watchChildrenID'";

    mysqli_query($conn, $sql);
}
//header("Location: ../watchWithChildren.php");
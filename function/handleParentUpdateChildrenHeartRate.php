<?php
include 'conn.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
 
    $LowestHeartBeat = $_POST['massignLowestHeartBeat'];
    $HighHeartBeat = $_POST['massignHighHeartBeat'];
    $watchChildrenID = $_POST['mwcHide'];

    echo $LowestHeartBeat . "  " . $HighHeartBeat." ".$watchChildrenID;


    

    $sql = "UPDATE watchchildren SET 
            lowestHeartBeat = '$LowestHeartBeat',
            highestHeartBeat = '$HighHeartBeat'
            WHERE watchChildrenID = '$watchChildrenID'";

    mysqli_query($conn, $sql);

}
header("Location: ../watchWithMyChildren.php");
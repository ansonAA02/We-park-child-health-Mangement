<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $childID = $_POST['assignChild'];
    $watchID = $_POST['assignWatch'];
    $LowestHeartBeat = $_POST['assignLowestHeartBeat'];
    $HighHeartBeat = $_POST['assignHighHeartBeat'];
    echo $childID . "  " . $watchID . "  " . $LowestHeartBeat . "  " . $HighHeartBeat;

    $sql = "INSERT INTO watchchildren (childrenID, watchID, matchWithChildrenTime,heartBeat, lowestHeartBeat, highestHeartBeat, locationName,heartBeatAccidentTime,locationAccidentTime,accidentMessage) VALUES ('$childID','$watchID',null,70,'$LowestHeartBeat','$HighHeartBeat','Waiting room',null,null,null)";
    mysqli_query($conn, $sql);
    $sql = "UPDATE watch SET `status` = 'in use' WHERE watchID = '$watchID'";
    if (mysqli_query($conn, $sql)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "Record updated successfully";
        } else {
            echo "No records were updated";
        }
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
header("Location: ../watchWithChildren.php");
/*
$id="";
while (true){
    $randomString="";
    for ($i = 0; $i < 6; $i++) {
        $randomString .= rand(0, 9);
    }
    $id = $first_name.$last_name.$randomString;

    $sql = "SELECT COUNT(*) as count FROM children WHERE id = '$id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    if($row['count']==0){
        break;
    }
}
//$id = $first_name.$last_name.$phone;

//echo "<script>alert('$id')</script>";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $sql = "INSERT INTO children (id, email, firstName, lastName, age, gender, specialNeed, IsDeleted, contact_phone) VALUES ('$id','$email','$first_name','$last_name','$age','$gender','$specialNeed','F','$phone')";
    mysqli_query($conn, $sql);
    //echo "<script>alert('Create Successfully');window.location.href='../profile.php';</script>";
    mysqli_close($conn);
}
header("Location: ../watchWithChildren.php");*/
?>
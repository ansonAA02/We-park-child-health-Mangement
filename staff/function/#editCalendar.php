
<?php
include 'conn.php';


//if(isset($_GET['eventId'])){
    extract($_GET);

    $sql = "UPDATE `events` SET `title`='$edit_startTime-$edit_endTime', `start`='$edit_date-$edit_startTime',`end`='$edit_date-$edit_endTime',`price`='$edit_price',`maxParticipiants`='$edit_participiants' WHERE eventId='$eventId'";
    mysqli_query($conn, $sql);
    header('Location:eheck_verification_code.php');
    //echo "<script>alert('Update Successfully');history.back();</script>";
    //echo "<script>history.back();</script>";

    //mysqli_close($conn);
//}
/*
$sth = mysqli_query($conn, "SELECT * FROM `events` WHERE eventId='$eventId' ");

while ($r = mysqli_fetch_assoc($sth)) {
    $rows[] = $r;
}
print json_encode($rows);*/
?>

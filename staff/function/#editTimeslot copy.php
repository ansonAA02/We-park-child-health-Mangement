
<?php
include 'conn.php';
session_start();

if(isset($_POST['status'])){    

    extract($_POST);
    $sql = "UPDATE `booking` SET `bookingStatus`='$status' WHERE bookingId='$bookingId'";
    mysqli_query($conn, $sql);
    echo "<script>alert('Update Successfully');history.back()</script>";
}

if(isset($_GET['eventId'])) {
    extract($_GET);

    $sql = "UPDATE `events` SET `isCancel`='T' WHERE eventId='$eventId'";
    mysqli_query($conn, $sql);

    echo "<script>alert('Update Successfully');location.replace('../booking.php');</script>";

}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    extract($_POST);
    
    echo "<script>console.log('$edit_startTime $edit_endTime');</script>";
    if($edit_endTime>$edit_startTime){

        $sql = "UPDATE `events` SET `title`='$edit_startTime-$edit_endTime', `start`='$edit_date-$edit_startTime',`end`='$edit_date-$edit_endTime',`price`='$edit_price',`maxParticipiants`='$edit_participiants' WHERE eventId='$eventId'";
        mysqli_query($conn, $sql);
        echo "<script>history.back();</script>";
    }else{        
        echo "<script>console.log('fail');alert('Update fail');history.back();</script>";
    }
    //echo "<script>alert('Update Successfully');history.back();</script>";

    //mysqli_close($conn);
}
?>

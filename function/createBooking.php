<?php
session_start();
include 'conn.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    extract($_POST);

    //get the variable
    $eventId = $_POST['eventId'];
    $type = $_SESSION['type'];
    $email = $_SESSION['email'];
    //echo "<script>alert('$eventId');</script>";

    //generate booking id
    $sql = "SELECT MAX(bookingID) FROM `booking` ";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $bookingId = $rc["MAX(bookingID)"];
    $get_numbers = str_replace("b", "", $bookingId);
    $id_increase = $get_numbers + 1;
    $get_string = str_pad($id_increase, 9, 0, STR_PAD_LEFT);
    $bookingId = "b" . $get_string;

    if ($type == "organization") {
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $contact_phone = $_POST['contact_phone'];


      //  print_r($firstName);
       // print_r($lastName);
       // print_r($age);
       // print_r($contact_phone);
        $count = count($firstName) ;
        //echo "<script>alert('$eventId');</script>";

        //count the booking number
        $number = 0;
        for ($i = 0; $i < $count; $i++) {
            if ($firstName[$i] != "undefined") {
                $number++;
                //echo "<script>alert('$firstName[$i]');</script>";
            } else {
                break;
            }
        }
        //echo "<script>alert('$number');</script>"; 

        //check the booking number is more than the database
        $sql = "SELECT participiants FROM `events` WHERE `eventId`='" . $eventId . "'";
        $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $rc = mysqli_fetch_assoc($rs);
        if ($rc['participiants'] >= $number - 1) {
            $sql = "INSERT INTO booking(bookingId, email, eventId,  IsPaid, IsDeleted, number) VALUES ('$bookingId','$email','$eventId','F','F',$number-1)";
            mysqli_query($conn, $sql);
            for ($i = 1; $i < $number; $i++) {
                //echo "<script>alert('$test[$i]');</script>";
                //generate children id
                $childrenId = $lastName[$i] . $firstName[$i] . $contact_phone[$i];
                //echo "<script>alert('$childrenId');</script>";

                $sql = "SELECT `id` FROM `children` WHERE `id`='" . $childrenId . "'";
                $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                $rc = mysqli_fetch_assoc($rs);
                if (mysqli_num_rows($rs) <= 0) { //not create
                    //echo "<script>alert('not create');</script>";
                    $sql = "INSERT INTO children(id, email, firstName, lastName, age, gender, IsDeleted, contact_phone) VALUES ('$childrenId','$email','$firstName[$i]','$lastName[$i]','$age[$i]','$gender[$i]','F','$contact_phone[$i]')";
                    mysqli_query($conn, $sql);
                }

                $sql = "INSERT INTO booking_children(bookingId,childrenId) VALUES ('$bookingId','$childrenId')";
                mysqli_query($conn, $sql);
            }
            $sql = "UPDATE `events` SET `participiants` = `participiants` - ($number-1) WHERE `eventId`='" . $eventId . "'";
            mysqli_query($conn, $sql);
        } else {
            echo "<script>alert('The booking on this time slot is full , please select another time slot');window.location.href='../booking.php';</script>";
        }

    } else if ($type == "public_user") {

        $childrenId = $_POST['children'];
        $count = count($childrenId);

        //echo "<script>alert('$count');</script>";
        $sql = "SELECT participiants FROM `events` WHERE `eventId`='" . $eventId . "'";
        $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $rc = mysqli_fetch_assoc($rs);
        if ($rc['participiants'] >= count($childrenId)) {
            $sql = "INSERT INTO booking(bookingId, email, eventId,  IsPaid, IsDeleted, number) VALUES ('$bookingId','$email','$eventId','F','F',$count)";
            mysqli_query($conn, $sql);

            for ($i = 0; $i < count($childrenId); $i++) {
                $sql = "INSERT INTO booking_children(bookingId,childrenId) VALUES ('$bookingId','$childrenId[$i]')";
                mysqli_query($conn, $sql);
<<<<<<< HEAD
            }else{
                //echo "<script>alert('The booking on this time slot is full ,please select another time slot');window.location.href='../booking.php';</script>";
=======
>>>>>>> 0ad74b3770e57cad87a10dde2f0b6aae7304537e
            }
            $sql = "UPDATE `events` SET `participiants` = `participiants`- $count WHERE `eventId`='" . $eventId . "'";
            mysqli_query($conn, $sql);
        } else {
            echo "<script>alert('The booking on this time slot is full ,please select another time slot');window.location.href='../booking.php';</script>";
        }
    }
    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
<<<<<<< HEAD
        //echo "<script>alert(\"The booking is successfully! Please check your booking record and upload the receipt\");window.location.href='../booking.php';</script>";
    }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
        //echo "<script>alert(\"預約成功！ 請檢查您的預約記錄並上傳收據\");window.location.href='../booking.php';</script>";
=======
          echo "<script>alert(\"The booking is successfully! Please check your booking record and upload the receipt\");window.location.href='../booking.php';</script>";
    } else if (isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
          echo "<script>alert(\"預約成功！ 請檢查您的預約記錄並上傳收據\");window.location.href='../booking.php';</script>";
>>>>>>> 0ad74b3770e57cad87a10dde2f0b6aae7304537e
    }


    mysqli_close($conn);
}

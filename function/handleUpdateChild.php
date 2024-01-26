<?php
include 'conn.php';
session_start();




//$id = $first_name.$last_name.$phone;

//echo "<script>alert('$id')</script>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["childrenID"];
    $first_name =$_POST["first_name"];
    $last_name =$_POST["last_name"];
    $age =$_POST["age"];
    $gender =$_POST["gender"];
    $specialNeed=$_POST["specialNeed"];

echo "8".$gender."8";
    $sql = "UPDATE children SET
            firstName = '$first_name',
            lastName = '$last_name',
            age = '$age',
            gender = '$gender',
            specialNeed = '$specialNeed'
            WHERE id = '$id'";

    mysqli_query($conn, $sql);
    mysqli_close($conn);
    header("Location: ../profile.php");

}
?>
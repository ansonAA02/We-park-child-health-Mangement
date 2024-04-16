<?php
include 'conn.php';
session_start();

$email = $_SESSION['email'];
$sql = "SELECT * FROM `public_user` where email='$email';";
$rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
$rc = mysqli_fetch_assoc($rs);
$phone = $rc['phone'];

$first_name =$_POST["first_name"];
$last_name =$_POST["last_name"];
$age =$_POST["age"];
$gender =$_POST["gender"];
$specialNeed=$_POST["specialNeed"];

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

header("Location: ../profile.php");
?>
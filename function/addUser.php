<?php
include 'conn.php';

$email = $_POST['email'];
$password = $_POST['pw'];
$phone = $_POST['phone'];
$type = $_POST['role'];
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

if ($type == "public_user") {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $gender = $_POST['gender'];
} else {
    $organization = $_POST['organization_name'];
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sql = "INSERT INTO user (email,password,type) VALUES ('$email','$hashedPassword','$type')";
    if (!mysqli_query($conn, $sql)) {
        echo $conn->error;
    }

    if ($type == "public_user") {
        $sql = "INSERT INTO public_user (email, first_name, last_name, phone, gender, IsDeleted) VALUES ('$email','$firstName','$lastName','$phone','$gender','F')";
        mysqli_query($conn, $sql);
    } else {
        $sql = "INSERT INTO organization (email, name, phone, IsDeleted) VALUES ('$email','$organization','$phone','F')";
        mysqli_query($conn, $sql);
    }

    echo "<script>alert('Create Successfully');";
    echo "window.location.href='../login.php';</script>";
    mysqli_close($conn);
}

?>
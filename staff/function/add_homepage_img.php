<?php
include './conn.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = "testphp";
    $description = "desciption";
    $buttonLink = "buttonLink";
    $buttonText = "buttonText";
    $img_path = "assets/img/play1.jpg";

    $stmt = $conn->prepare("INSERT INTO homepage (title, `description`, `buttonLink`,`buttonText`,`img_path`) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $description, $buttonLink, $buttonText, $img_path);
    $stmt->execute();

    $stmt->close();
    $conn->close();
}


?>
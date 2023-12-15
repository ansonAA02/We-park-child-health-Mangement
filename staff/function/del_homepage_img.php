<?php
include './conn.php';
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $sequence = "5";

    $stmt = $conn->prepare("DELETE FROM homepage_img WHERE `sequence`= ?;");
    $stmt->bind_param("s", $sequence);
    $stmt->execute();

    $stmt->close();
    $conn->close();
}


?>
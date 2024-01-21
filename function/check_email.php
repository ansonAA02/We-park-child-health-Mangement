<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $inputEmail = $_GET["email"];
    require_once("./conn.php");
    $sql = "SELECT * FROM `user` WHERE `user`.email =?;";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $inputEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    
    if (mysqli_num_rows($result) > 0) {
        $isUsed = true;
        $message = "This email has been used.";
    } else {
        $isUsed = false;
        $message = "This email can be used";
    }
    
    echo json_encode(array("isUsed" => $isUsed, "message" => $message));
}

?>
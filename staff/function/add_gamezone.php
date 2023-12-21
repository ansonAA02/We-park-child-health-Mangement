<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $target_dir = "../../assets/img/";
    $target_file = $target_dir . basename($_FILES["fileToAdd"]["tmp_name"]);
    $uploadOk = 1;
    $imageFileType = "." . explode(".", $_FILES['fileToAdd']['name'])[1];
    $newFileName = "gamezoneImg" . time();
    $destinationFile = $target_dir . $newFileName . $imageFileType;
    $filePath = '../../function/game_zone.json';
    $jsonData = file_get_contents($filePath);
    $gamezones = json_decode($jsonData, true);
    $positions = array_column($gamezones, 'position');
    $highestPosition = max($positions);
    $newPosition = $highestPosition + 1;
    print_r($gamezones);
    echo $newPosition;
    $title = $_POST["title"];
    $description = $_POST["description"];
    $img_path = "assets/img/" . $newFileName . $imageFileType;
    $gamezones[] = ["position" => $newPosition, "title" => $title, "description" => $description, "img_path" => $img_path];
    file_put_contents($filePath, json_encode($gamezones));
    chmod($target_dir, 0755);
    if (is_writable($target_dir)) {
        echo "Target directory is  writable.";
    } else {
        echo "Target directory is not writable.";
    }
    if (is_uploaded_file($_FILES["fileToAdd"]["tmp_name"])) {
        if (move_uploaded_file($_FILES["fileToAdd"]["tmp_name"], $destinationFile)) {
            echo "success";
        } else {
            echo "Failed to move the file.";
        }
    }
}


?>
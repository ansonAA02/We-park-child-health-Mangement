<?php
include './conn.php';
$target_dir = "../../assets/img/";
$uploadOk = 1;


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $homepage_img_infos = json_decode($_POST['homepage_img_infos'], true);
    $added_img_sequences = json_decode($_POST["added_img_sequence"]);

    print_r($homepage_img_infos);
    //print_r($_FILES);

    if ($added_img_sequences !== null) {


        foreach ($added_img_sequences as $added_img_sequence) {
            $key = array_search($added_img_sequence, array_column($homepage_img_infos, 'sequence'));
            //echo $key;
            //print_r($_FILES[$added_img_sequence]);
            //print_r($homepage_img_infos[$key]);
            //print_r($_FILES);
            $imageFileType = "." . explode(".", $_FILES[$added_img_sequence]["name"])[1];

            //$imageData = str_replace('data:image/png;base64,', '', $base64Data);
            //$decodedData = base64_decode($imageData);
            $newFileName = "homepageImg" . time() . $added_img_sequence;
            print($newFileName);
            $destinationFile = $target_dir . $newFileName . $imageFileType;

            $homepage_img_infos[$key]["img_path"] = "assets/img/" . $newFileName . $imageFileType;
            /* if (file_put_contents($target_dir . $filename, $decodedData)) {
                 echo "success";
             } else {
                 echo "Failed to move the file.";
             }*/
            chmod($target_dir, 0755);
            if (is_writable($target_dir)) {
                echo "Target directory is  writable.";
            } else {
                echo "Target directory is not writable.";
            }
            if (move_uploaded_file($_FILES[$added_img_sequence]['tmp_name'], $destinationFile)) {
                echo "success";
            } else {
                echo "Failed to move the file.";
            }
        }

        if (file_put_contents("../../function/homepage_img.json", json_encode($homepage_img_infos,JSON_UNESCAPED_UNICODE))) {
            echo "success";
        } else {
            echo "Failed to move the file.";
        }
    }
}
/*
    $imageFileType = "." . explode(".", $_FILES['fileToAdd']['name'])[1];
    $sql = "SELECT MAX(`id`) as maxId FROM `homepage_img`;";
    $newFileName = "homepageImg" .time();
    $destinationFile = $target_dir . $newFileName . $imageFileType;


    echo $newFileName;
    echo $target_dir . $newFileName . $imageFileType . "\n";
    echo $_POST["title"] . "\n";
    echo $_POST["buttonText"] . "\n";
    echo $_POST["buttonLink"] . "\n";
    echo $_POST["description"] . "\n";


    $title = $_POST["title"];
    $description = $_POST["description"];
    $buttonLink = $_POST["buttonLink"];
    $buttonText = $_POST["buttonText"];
    $img_path = "assets/img/" . $newFileName.$imageFileType;
    $sql = "SELECT MAX(`sequence`) as maxSequence FROM `homepage_img`;";
    $newSequence = mysqli_fetch_assoc(mysqli_query($conn, $sql))["maxSequence"] + 1;
    $stmt = $conn->prepare("INSERT INTO `homepage_img` (`sequence`, `title`, `description`, `buttonLink`, `buttonText`, `img_path`) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $newSequence, $title, $description, $buttonLink, $buttonText, $img_path);
    if ($stmt->execute()) {
        // The query executed successfully
    } else {
        // There was an error executing the query
        $errorMessage = mysqli_error($conn);
        // Handle or display the error message
        echo "MySQLi Error: " . $errorMessage;
    }
    $stmt->close();
    $conn->close();
    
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
    */



?>
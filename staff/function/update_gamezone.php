<?php
include './conn.php';
$target_dir = "../../assets/img/";
$uploadOk = 1;


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $gamezones = json_decode($_POST['gamezones'], true);
    $added_img_sequences = json_decode($_POST["added_img_sequence"]);

    print_r($gamezones);
    //print_r($_FILES);

    if ($added_img_sequences !== null) {


        foreach ($added_img_sequences as $added_img_sequence) {
            $key = array_search($added_img_sequence, array_column($gamezones, 'sequence'));
            //echo $key;
            //print_r($_FILES[$added_img_sequence]);
            //print_r($homepage_img_infos[$key]);
            //print_r($_FILES);
            $imageFileType = "." . explode(".", $_FILES[$added_img_sequence]["name"])[1];

            //$imageData = str_replace('data:image/png;base64,', '', $base64Data);
            //$decodedData = base64_decode($imageData);
            $newFileName = "gamezoneImg" . time() . $added_img_sequence;
            print($newFileName);
            $destinationFile = $target_dir . $newFileName . $imageFileType;

            $gamezones[$key]["img_path"] = "assets/img/" . $newFileName . $imageFileType;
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

        if (file_put_contents("../../function/game_zone.json", json_encode($gamezones, JSON_UNESCAPED_UNICODE))) {
            echo "success";
        } else {
            echo "Failed to move the file.";
        }
    }
}
?>
<?php
session_start();
if (isset($_POST['language'])) {
    $selectedLanguage = $_POST['language'];
    $_SESSION['Language'] = $selectedLanguage;

    $response = 'Received and stored Language: ' . $selectedLanguage;

    echo $response." ".$_POST["fileName"];
    header("Location: ../".$_POST["fileName"]);
} else {
    echo 'No data sent.';
}
?>
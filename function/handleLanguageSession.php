<?php
session_start();
if (isset($_POST['language'])) {
    $selectedLanguage = $_POST['language'];
    $_SESSION['Language'] = $selectedLanguage;
    $response = 'Received and stored Language: ' . $selectedLanguage;

    echo $response;
} else {
    echo 'No data sent.';
}
?>
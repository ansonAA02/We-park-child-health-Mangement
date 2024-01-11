<?php
if (isset($_POST["emailContent"])) {
    $encodedText = nl2br(htmlspecialchars($_POST["emailContent"]));
    echo "<pre>".$encodedText."</pre>";

    // Specify the path to your text file
    $filePath = "VerifyEmailContent.txt";

    // Open the file in write mode (create if not exists)
    $file = fopen($filePath, "w");

    // Write the content to the file
    fwrite($file, $_POST["emailContent"]);

    // Close the file
    fclose($file);

    header("Location: ../viewAlltheForm.php");
}
?>

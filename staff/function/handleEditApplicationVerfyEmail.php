<?php
if (isset($_POST["emailContent"])) {
    // Preserve line breaks for display
    $encodedTextForDisplay = nl2br(htmlspecialchars($_POST["emailContent"]));

    // Save without additional line break conversion and without escaping spaces
    $encodedTextForSaving = htmlspecialchars($_POST["emailContent"], ENT_QUOTES, 'UTF-8', false);

    // Specify the path to your text file
    $filePath = "VerifyEmailContent.txt";

    // Clear the file content if the file exists
    if (file_exists($filePath)) {
        file_put_contents($filePath, "");
    }

    // Open the file in append mode (create if not exists)
    $file = fopen($filePath, "a");

    // Write the content to the file
    fwrite($file, $encodedTextForSaving);

    // Close the file
    fclose($file);

    header("Location: ../viewAlltheForm.php");
}
?>

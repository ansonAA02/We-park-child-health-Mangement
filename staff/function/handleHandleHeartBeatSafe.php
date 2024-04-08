<?php

include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['watchChildrenIDForHandle'])) {
        $watchChildrenID = $_POST['watchChildrenIDForHandle'];

      
        $sql = "UPDATE watchChildren 
        SET accidentMessage = NULL
        WHERE watchChildrenId = '$watchChildrenID'";
        mysqli_query($conn, $sql);
    
    }
   
} else {
    echo "This page only accepts POST requests";
}

header("Location: ../watchWithChildren.php");

?>

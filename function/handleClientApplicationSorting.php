<?php
include 'conn.php';
session_start(); 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['columnData'])) {
        $columnData = $_POST['columnData'];
        if ($_SESSION['ApllicationFormSorting'][0] == $columnData) {
            if ($_SESSION['ApllicationFormSorting'][1] == "ASC") {
                $_SESSION['ApllicationFormSorting'][1] = "DESC";
            } else {
                $_SESSION['ApllicationFormSorting'][1] = "ASC";
            }
        } else {
            $_SESSION['ApllicationFormSorting'][0] = $columnData;
            $_SESSION['ApllicationFormSorting'][1] = "ASC";
        }

    }

    echo '<script>';
    echo 'console.log("'.  $_SESSION['ApllicationFormSorting'][0]."  ".$_SESSION['ApllicationFormSorting'][1].'");';
    echo '</script>';
}
?>
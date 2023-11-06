<?php
include 'conn.php';



if (isset($_POST['form'])) {

    $school_name = $_POST['school_name'];
    $school_mail = $_POST['school_mail'];
    $contact_person = $_POST['contact_person'];
    $contact_phone = strval($_POST['contact_phone']);
    $venue = $_POST['venue'];
    $training_date = $_POST['training_date'];
    $start_time = strval($_POST['start_time']);
    $end_time = strval($_POST['end_time']);
    $grade = isset($_POST['grade']) ? $_POST['grade'] : null;
    $number_of_people = $_POST['no_of_people'];
    $selected_programs = json_encode($_POST['programs'], JSON_UNESCAPED_UNICODE);
    $status = $_POST['status'];
    $id = $_POST['applicationId'];
/*
    echo "school_name: " . $school_name . "<br>";
    echo "school_mail: " . $school_mail . "<br>";
    echo "contact_person: " . $contact_person . "<br>";
    echo "contact_phone: " . $contact_phone . "<br>";
    echo "venue: " . $venue . "<br>";
    echo "training_date: " . $training_date . "<br>";
    echo "start_time: " . $start_time . "<br>";
    echo "end_time: " . $end_time . "<br>";
    echo "grade: " . $grade . "<br>";
    echo "number_of_people: " . $number_of_people . "<br>";
    echo "selected_programs: " . $selected_programs . "<br>";
    echo "status: " . $status . "<br>";
    echo "id: " . $id . "<br>";
*/
    $sql = "UPDATE training_application
        SET
            school_name = '$school_name',
            school_mail = '$school_mail',
            contact_person = '$contact_person',
            contact_phone = '$contact_phone',
            venue = '$venue',
            training_date = '$training_date',
            training_start_time = '$start_time',
            training_end_time = '$end_time',
            belong_grade = '$grade',
            number_of_people = '$number_of_people',
            training_programs = '$selected_programs',
            application_status = '$status'
        WHERE training_application_id = '$id'";
    mysqli_query($conn, $sql);
}

header("Location: ../viewAlltheForm.php");
?>
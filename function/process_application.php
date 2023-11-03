<?php
include './conn.php';
// Assuming you have established a database connection
print_r($_POST);
echo "\n";
if ($_POST['form'] === "parent_application") {
    $type = "p";
} else if ($_POST['form'] === "teacher_application") {
    $type = "t";
} else {
    $type = "c";
}
$maxIdQuery = "SELECT MAX(training_application_id) AS max_id FROM training_application";
$maxIdResult = mysqli_query($conn, $maxIdQuery);

$result = $maxIdResult->fetch_assoc();
$maxId = $result['max_id'];

// Retrieve the form data
$newID = str_pad($maxId + 1, 10, '0', STR_PAD_LEFT);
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
$status = "submitted";
echo $selected_programs;

// Create a prepared statement
/*
$sql = "INSERT INTO training_application (training_application_id, training_type, school_name, 
school_mail, contact_person, contact_phone, belong_grade, `venue`, number_of_people, 
training_date, training_start_time, training_end_time, training_programs,application_status)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?);";


$stmt = $conn->prepare($sql);
// Bind the parameters
try {
    $stmt->bind_param(
        "ssssssssisssss",
        $newID,
        $type,
        $school_name,
        $school_mail,
        $contact_person,
        $contact_phone,
        $grade,
        $venue,
        $number_of_people,
        $training_date,
        $start_time,
        $end_time,
        $selected_programs,
        $status
    );
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}


// Execute the prepared statement
if ($stmt->execute()) {
    // Insertion successful
    header("Location:../application_confirm_page.html?id=" . $newID);
} else {
    // Insertion failed
    echo "Error: " . $stmt->error;
}

// Close the prepared statement
$stmt->close();
*/
?>
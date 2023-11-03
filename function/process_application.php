<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    date_default_timezone_set('Asia/Hong_Kong');
    include './conn.php';
    require_once("tcpdf/tcpdf.php");
    // Assuming you have established a database connection
    print_r($_POST);
    echo "\n";
    if ($_POST['form'] === "parent_application") {
        $type = "p";
        $typeInChinese = "p";
    } else if ($_POST['form'] === "teacher_application") {
        $type = "t";
        $typeInChinese = "t";
    } else {
        $type = "c";
        $typeInChinese = "c";
    }
    $maxIdQuery = "SELECT MAX(training_application_id) AS max_id FROM training_application";
    $maxIdResult = mysqli_query($conn, $maxIdQuery);

    $result = $maxIdResult->fetch_assoc();
    $maxId = $result['max_id'];

    // Retrieve the form data
    $newID = str_pad($maxId + 1, 10, '0', STR_PAD_LEFT);
    $school_name = trim($_POST['school_name']);
    $school_mail = trim($_POST['school_mail']);
    $contact_person = trim($_POST['contact_person']);

    $contact_phone = trim(strval($_POST['contact_phone']));
    $venue = trim($_POST['venue']);
    $training_date = trim($_POST['training_date']);
    $start_time = trim(strval($_POST['start_time']));
    $end_time = trim(strval($_POST['end_time']));
    $grade = isset($_POST['grade']) ? $_POST['grade'] : null;
    $number_of_people = trim($_POST['no_of_people']);
    $selected_programs = json_encode($_POST['programs'], JSON_UNESCAPED_UNICODE);
    $status = "submitted";
    $currentDateTime = date('Y-m-d H:i:s');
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

    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $logo = './logo.svg';

    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->AddPage();
    $pdf->Rect(
        0,
        0,
        $pdf->getPageWidth(),
        $pdf->getPageHeight(),
        'DF',
        "",
        array(248, 249, 250)
    );


    $font = 'kozminproregular';

    $pdf->SetFont($font, 'B', 13);
    $pdf->Cell(0, 15, '香港專業教育學院 (沙田)', false, true, 'L', 0, '', false, 'M', 'M');
    $pdf->ImageSVG('../VTC.svg', $x = 165, $y = 5, $w = 40, $h = 20);


    $pdf->SetFont($font, '', 11);

    $pdf->Cell(0, 5, '幼兒、長者及社會服務系 幼兒教育中心 新界沙田源禾路 009 室', false, true, 'L', 0, '', false, 'M', 'M');

    $html = ' <div>
<img src="logo.svg" style="width:12px;height:12px;">
<span style="vertical-align: middle;">WePark</span>
</div>';


    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->ln(5);
    $pdf->SetFont($font, '', 9);
    $pdf->Cell(50, 5, '電話: 2256 7479', false, false, 'L', 0, '', false, 'M', 'M');
    $pdf->Cell(0, 5, '電郵: CECTL@vtc.edu.hk', false, true, '', 0, '', false, 'M', 'M');
    //$pdf->Cell(0, 5, '傳真:  22567460', false, true, 'R', 0, '', false, 'M', 'M');

    $pdf->Line(10, 35, 200, 35);
    $pdf->ln(8);

    $pdf->Cell(0, 8, '申請日期時間: '.$currentDateTime, false, true, 'R', 0, '', false, 'M', 'M');
    $pdf->Cell(0, 5, '申請編號: '.$newID, false, true, 'R', 0, '', false, 'M', 'M');

    $pdf->ln(5);
    $pdf->SetFont($font, 'B', 24);

    $pdf->Cell(0, 24, '申請摘要', false, true, 'C', 0, '', false, 'M', 'M');



    // table setting
    $pdf->SetFont($font, '', 11);
    $pdf->setCellPadding(5, 0, 0, true);
    $headerColor = array(211, 211, 211);

    function longInput($pdf, $title, $data)
    {

        $pdf->SetFillColor(211, 211, 211);
        $pdf->Cell(40, 10, $title, true, false, 'C', true);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Cell(150, 10, $data, true, false, '', true);
    }
    function shortInput($pdf, $title, $data)
    {
        $pdf->SetFillColor(211, 211, 211);
        $pdf->Cell(40, 10, $title, true, false, 'C', true);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Cell(55, 10, $data, true, false, 'L', true);
    }


    longInput($pdf, "申請類型: ", "本地社區及海外遊戲交流申請");
    $pdf->Ln();

    longInput($pdf, "學校/團體名稱: ", $school_name);
    $pdf->Ln();

    longInput($pdf, "學校/團體電郵: ", $school_mail);
    $pdf->Ln();

    shortInput($pdf, "聯絡人: ", $contact_person);
    shortInput($pdf, "聯絡電話: ", $contact_phone);
    $pdf->Ln();

    shortInput($pdf, "日期: (日/月/年): ", $training_date);
    shortInput($pdf, "時段: ", $start_time . " 至 " . $end_time);
    $pdf->Ln();

    shortInput($pdf, "人數: ", $number_of_people);
    shortInput($pdf, "家長所屬級別: ", "幼兒班");
    $pdf->Ln();


    longInput($pdf, "欲參與培訓項目: ", "本地學校互訪/ 到訪國內學校/ 到訪海外學校/ 實時網上海外或國內遊戲專家交流");

    $pdf->Ln();


    $pdf->Output($newID.'.pdf', 'I');


}
?>
<?php
//This script is used to handle the form submitted by users.
//家長培訓form, 教師培訓form, and 國內海外交流application
// insert into database
// generate a pdf and send a confirmation email attach with the pdf to user 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    /*include 'conn.php';
    $emialCOntentsql = "SELECT * FROM email_content WHERE email_id=1";
    $result = $conn->query($emialCOntentsql);
    $emailVerifyContent = $result->fetch_assoc();*/

    require '../PHPMailer-master/src/Exception.php';
    require '../PHPMailer-master/src/PHPMailer.php';
    require '../PHPMailer-master/src/SMTP.php';
    require_once("../assets/vendor/tcpdf/tcpdf.php");
    session_start();
    date_default_timezone_set('Asia/Hong_Kong');

    function mail_setting()
    {
        $mail = new PHPMailer(true);
        $mail->IsSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->isHTML(true);
        $mail->SMTPAuth = true;
        $mail->Username = 'program114105.4915m.test@gmail.com';
        $mail->Password = 'albqpowclifuhfam';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = '465';
        $mail->setFrom('program114105.4915m.test@gmail.com');
<<<<<<< HEAD
        $mail->FromName = 'WePark';
=======
>>>>>>> 6089b00bbf879c280871721598fa0461a1b7fd7c
        $mail->CharSet = "GB2312"; //utf-8;
        $mail->headers = "Content-type: text/plain; charset=utf-8\r\n";
        return $mail;
    }
    //send verification code to the user
    $verified = false;
    if (isset($_POST["set_verification_code"]) && $_POST["set_verification_code"] === "true") {
        try {
            $code = str_pad(mt_rand(1, 999999), 6, 0, STR_PAD_LEFT);
            $school_mail = trim($_POST['school_mail']);
            $_SESSION['code'] = $code;

            $mail = mail_setting();

            $subject = "We Park通知: 申請驗證碼 ";
            $mail->Subject = "=?UTF-8?B?" . base64_encode($subject) . "?=";
            $mail->addAddress($school_mail, "applicant");

            $fileContent = file_get_contents("../staff/function/VerifyEmailContent.txt");
            $body = "<pre>" . htmlspecialchars_decode(htmlspecialchars($fileContent)) . "<b>" . $code . "</b>" . "</pre>";

            /*if ($fileContent === false) {
                // 处理文件读取错误
                   echo "<script>console.log('无法读取文件内容')";
            } else {
                $body = "<pre>" . htmlspecialchars($fileContent) . "<b>" . $code . "</b>" . "</pre>";
                echo "<script>console.log('" . htmlspecialchars($body) . "');</script>";
                // 其余的代码
            }*/

            $mail->Body = $body;
            $mail->send();
            echo 'Email sent successfully!';
            // sleep(1800);
            //unset($_SESSION['code']);
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
    //check the verfication code
    if (isset($_POST['verifying']) && $_POST['verifying'] === "true") {
        if (isset($_POST['code']) && $_SESSION['code'] === trim($_POST['code'])) {
            echo "OK";
            $verified = true;
            $loading = false;
        } else {
            echo "驗證碼不正確";
        }
    }
    // Assuming you have established a database connection
    //print_r($_POST);
    //echo "\n";

    // if the code is same, then add into database.
    if ($verified && isset($loading) && $loading === false) {
        $loading = true;
        include './conn.php';
        if ($_POST['form'] === "parent_application") {
            $type = "p";
            $typeInChinese = "家長遊戲培訓";
        } else if ($_POST['form'] === "teacher_application") {
            $type = "t";
            $typeInChinese = "教師遊戲培訓";
        } else {
            $type = "c";
            $typeInChinese = "本地社區及海外遊戲交流";
        }
        $maxIdQuery = "SELECT MAX(training_application_id) AS max_id FROM training_application";
        $maxIdResult = mysqli_query($conn, $maxIdQuery);

        $rc = $maxIdResult->fetch_assoc();

        if ($rc["max_id"] !== null) {
            $maxId = substr($rc['max_id'], 1);
            $newID = str_pad($maxId + 1, 10, '0', STR_PAD_LEFT);
            // Retrieve the form data
            $newID = str_pad($maxId + 1, 10, '0', STR_PAD_LEFT);
        } else {
            $newID = "0000000001";
        }
        $target_dir = "http://" . $_SERVER['HTTP_HOST'] . "/wepark/DEV_AAQkADlkZTQ5Mj";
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


        /*print_r($selected_programs);
        echo $currentDateTime;
        echo $newID;*/
        // Create a prepared statement

        $sql = "INSERT INTO training_application (training_application_id, training_type, school_name, 
school_mail, contact_person, contact_phone, belong_grade, `venue`, number_of_people, 
training_date, training_start_time, training_end_time, training_programs,application_status,application_datetime)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?);";


        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo 'Error preparing statement: ' . $conn->error;
        } else {
            // Bind the parameters
            try {
                $stmt->bind_param(
                    "ssssssssissssss",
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
                    $status,
                    $currentDateTime
                );
            } catch (Exception $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }

        // Execute the prepared statement
        $stmt->execute();

        // Close the prepared statement
        $stmt->close();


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
        $pdf->ImageSVG('../assets/img/VTC.svg', $x = 165, $y = 5, $w = 40, $h = 20);


        $pdf->SetFont($font, '', 11);

        $pdf->Cell(0, 5, '幼兒、長者及社會服務系 幼兒教育中心 新界沙田源禾路 009 室', false, true, 'L', 0, '', false, 'M', 'M');

        $html = ' <div>
    <img src="../assets/img/logo.svg" style="width:12px;height:12px;">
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

        $pdf->Cell(0, 8, '申請日期時間: ' . $currentDateTime, false, true, 'R', 0, '', false, 'M', 'M');
        $pdf->Cell(0, 5, '申請編號: ' . $newID, false, true, 'R', 0, '', false, 'M', 'M');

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


        longInput($pdf, "申請類型: ", $typeInChinese);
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
        shortInput($pdf, "所屬級別: ", isset($_POST["grade"]) ? $_POST["grade"] : "N/A");
        $pdf->Ln();

        $programs = implode("/", $_POST["programs"]);


        longInput($pdf, "欲參與培訓項目: ", $programs);

        $pdf->Ln();


        $body = "
    <!DOCTYPE html>

<head>
    <!--<!—[if gte mso 9]>
        <xml>
            <o:OfficeDocumentSettings>
                <o:AllowPNG />
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
        <![endif]—>-->
    <title>Christmas Email template</title>
    <meta charset='utf-8'>
    <meta http–equiv='Content-Type' content='text/html; charset=utf-8'>
    <meta http–equiv='X-UA-Compatible' content='IE=edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0 '>
    <meta name='format-detection' content='telephone=no'>
    <!—>
        <link href='https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800' rel='stylesheet'>
        <![endif]—>
            <style type='text/css'>
                body {
                    margin: 0 !important;
                    padding: 0 !important;
                    -webkit-text-size-adjust: 100% !important;
                    -ms-text-size-adjust: 100% !important;
                    -webkit-font-smoothing: antialiased !important;
                }

                img {
                    border: 0 !important;
                    outline: none !important;
                }

                p {
                    Margin: 0px !important;
                    Padding: 0px !important;
                }

                table {
                    border-collapse: collapse;
                }

                td,
                a,
                span {
                    border-collapse: collapse;
                }

                .ExternalClass * {
                    line-height: 100%;
                }

                .em_defaultlink a {
                    color: inherit !important;
                    text-decoration: none !important;
                }

                span.MsoHyperlink {
                    color: inherit;
                }

                span.MsoHyperlinkFollowed {
                    color: inherit;
                }

                @media only screen and (min-width:481px) and (max-width:699px) {
                    .em_main_table {
                        width: 100% !important;
                    }

                    .em_wrapper {
                        width: 100% !important;
                    }

                    .em_hide {
                        display: none !important;
                    }

                    .em_img {
                        width: 100% !important;
                        height: auto !important;
                    }

                    .em_h20 {
                        height: 20px !important;
                    }

                    .em_padd {
                        padding: 20px 10px !important;
                    }
                }

                @media screen and (max-width: 480px) {
                    .em_main_table {
                        width: 100% !important;
                    }

                    .em_wrapper {
                        width: 100% !important;
                    }

                    .em_hide {
                        display: none !important;
                    }

                    .em_img {
                        width: 100% !important;
                        height: auto !important;
                    }

                    .em_h20 {
                        height: 20px !important;
                    }

                    .em_padd {
                        padding: 20px 10px !important;
                    }

                    .em_text1 {
                        font-size: 16px !important;
                        line-height: 24px !important;
                    }

                    u+.em_body .em_full_wrap {
                        width: 100% !important;
                        width: 100vw !important;
                    }
                }
            </style>
</head>

<body class='em_body' style='margin:0px; padding:0px;' bgcolor='#efefef'>
    <table class='em_full_wrap' valign='top' width='100%' cellspacing='0' cellpadding='0' border='0' bgcolor='#efefef'
        align='center'>
        <tbody>
            <tr>
                <td valign='top' align='center'>
                    <table class='em_main_table' style='width:700px;' width='700' cellspacing='0' cellpadding='0'
                        border='0' align='center'>
                        <!—Header section—>
                            <tbody>
                                <tr>
                                    <td style='padding:15px;' class='em_padd' valign='top' bgcolor='#f6f7f8'
                                        align='center'>
                                        <table width='100%' cellspacing='0' cellpadding='0' border='0' align='center'>
                                            <tbody>
                                                <tr>
                                                    <td style='font-family:Open Sans, Arial, sans-serif;
                                                        font-size:12px; line-height:15px; color:#0d1121;' valign='top'
                                                        align='center'>

                                                        <body>
                                                            <img src='$target_dir/assets/img/logo.svg' alt=''
                                                                height='40' width='40'>
                                                            <span style='font-family:Open Sans, Arial, sans-serif;
                                                        font-size:40px; color:#0d1121;' valign='top'
                                                                align='center'>WePark</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                <!--
                                                    <td style='font-family:Open Sans, Arial, sans-serif;
                                                        font-size:12px; line-height:15px; color:#0d1121;' valign='top'
                                                        align='center'>Notification Email | <a
                                                            href='" . $_SERVER['HTTP_HOST'] . "/FYP-WePark/'
                                                            target='_blank'
                                                            style='color:#0d1121; text-decoration:underline;'>View
                                                            Online</a></td>
                                                            -->
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td valign='top' align='center'>
                                        <table width='100%' cellspacing='0' cellpadding='0' border='0' align='center'>
                                                    <tbody>
                                                        <tr>
                                                            <td valign='top' align='center'><img class='em_img'
                                                                    alt='Children playing img' style='display:block;
                                                                    font-family:Arial, sans-serif; font-size:30px;
                                                                    line-height:34px; color:#000000; max-width:700px;'
                                                                    src='" . $target_dir . "/assets/img/play2.jpg' width='700' border='0'
                                                                    height='345'></td>
                                                                    
                                                        </tr>
                                                    </tbody>
                                                </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style='padding:35px 70px 30px;' class='em_padd' valign='top' bgcolor='#0d1121'
                                        align='center'>
                                        <table width='100%' cellspacing='0' cellpadding='0' border='0' align='center'>
                                            <tbody>
                                                <tr>
                                                    <td style='font-family:Open Sans, Arial,
                                                                        sans-serif; font-size:16px; line-height:30px;
                                                                        color:#ffffff;' valign='top' align='center'>
                                                        
                                                        </td>
                                                </tr>
                                                <tr>
                                                    <td style='font-size:0px; line-height:0px;
                                                                        height:15px;' height='15'>&nbsp;</td>

                                                </tr>
                                                <tr>
                                                    <td style='font-family:Open Sans, Arial,
                                                                        sans-serif; font-size:18px; line-height:22px;
                                                                        color:#fbeb59; letter-spacing:2px;
                                                                        padding-bottom:12px;' valign='top'
                                                        align='center'>
                                                        
                                                        在此通知閣下已成功申請 - 你的申請編號為$newID<br />
                                                        附件為申請摘要 <!--###
                                                                        This is paragraph 2 of font size
                                                                        18px and #fbeb59 font color with a line spacing
                                                                        of 15px--></td>
                                                </tr>
                                                <tr>
                                                    <td class='em_h20' style='font-size:0px;
                                                                        line-height:0px; height:25px;' height='25'>
                                                        &nbsp;</td>

                                                </tr>
                                                <!--
                                                                <tr>
                                                                    <td style='font-family:Open Sans, Arial,
                                                                        sans-serif; font-size:18px; line-height:22px;
                                                                        color:#fbeb59; text-transform:uppercase;
                                                                        letter-spacing:2px; padding-bottom:12px;'
                                                                        valign='top' align='center'> This is paragraph 3
                                                                        of font size 18px and #fbeb59 font color with a
                                                                        line spacing of 25px and Uppercase</td>
                                                                </tr>-->
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

<!--
                                <tr>
                                    <td style='padding:38px 30px;' class='em_padd' valign='top' bgcolor='#f6f7f8'
                                        align='center'>
                                        <table width='100%' cellspacing='0' cellpadding='0' border='0' align='center'>
                                            <tbody>
                                                <tr>
                                                    <td style='padding-bottom:16px;' valign='top' align='center'>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style='font-family:Open Sans, Arial,
                                                                                sans-serif; font-size:11px;
                                                                                line-height:18px; color:#999999;'
                                                        valign='top' align='center'><a href='#' target='_blank' style='color:#999999;
                                                                                    text-decoration:underline;'>PRIVACY
                                                            STATEMENT</a> | <a href='#' target='_blank' style='color:#999999;
                                                                                    text-decoration:underline;'>TERMS
                                                            OF
                                                            SERVICE</a> | <a href='#' target='_blank'
                                                            style='color:#999999;
                                                                                    text-decoration:underline;'>RETURNS</a><br>
                                                        &#169 2017 Companyname. All Rights
                                                        Reserved.<br>
                                                        If you do not wish to receive any
                                                        further emails from us, please <a href='#' target='_blank'
                                                            style='text-decoration:none;
                                                                                    color:#999999;'>unsubscribe</a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td class='em_hide'
                                        style='line-height:1px;min-width:700px;background-color:#ffffff;'>
                                        <img alt='' src='images/spacer.gif' style='max-height:1px; min-height:1px;
                                                                    display:block; width:700px; min-width:700px;'
                                            width='700' border='0' height='1'>
                                    </td>
                                </tr>
                            </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
    <div class='em_hide' style='white-space: nowrap; display: none; font-size:0px; line-height:0px;'>&nbsp; &nbsp;
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</div>
</body>

</html>

    ";

        try {
            //$mail->addAddress($_SESSION['email']);
            /*
            $mail->AddCC('210126119@stu.vtc.edu.hk', 'user 1');
            $mail->AddCC('iamgodwys@gmail.com', 'user 2');*/

            // $mail->AddBCC("220076736@stu.vtc.edu.hk", "user1");
            //$mail->AddBCC("xyz@gmail.com","user2");
            $pdfContent = $pdf->Output("$newID", "S");


            $mail = mail_setting();
            $subject = "We Park通知: $typeInChinese 已遞交申請-申請編號: $newID ";
            $mail->addAddress($school_mail, "applicant");
            $mail->Body = $body;
            $mail->Subject = "=?UTF-8?B?" . base64_encode($subject) . "?=";
            $mail->Body = $body;
            $mail->addStringAttachment($pdfContent, "WePark-Application-$newID.pdf", 'base64', 'application/pdf');
            $mail->send();
            unset($_SESSION['code']);

       //     session_destroy();

            header("Location:../application_confirm_page.html");
        } catch (Exception $e) {
            echo $e;
        }
    }
}
?>
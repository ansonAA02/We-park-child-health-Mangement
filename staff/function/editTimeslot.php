<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
include 'conn.php';
session_start();
if (isset($_POST['status'])) {
    extract($_POST);
   // print_r($_POST);
    //Approve booking 
    $body = "Here to inform you that your booked activity has been change to '$status'!";

    if ($status == "Approved") {
        $genQRcode = "T";
        $body = $body . "
        <br/>Please bring the following QR code and have the staff scan it on the day of the event.
        <br/> <img src='https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=http://$_SERVER[HTTP_HOST]/FYP-WePark/staff/function/getBooking.php?bookingId=$bookingId'> ";
    } else if ($status == "Rejected") {
        $genQRcode = "F";
        $body = "Here to inform you that your booking has been rejected, please upload a correct receipt!";
    } else {
        $genQRcode = "F";
    }
    //echo "<script>alert('{$status}')</script>";
    $sql = "UPDATE `booking` SET `bookingStatus`='$status',`isPaid`='$paymentStatus', genQRcode='$genQRcode' WHERE bookingId='$bookingId' ";
    mysqli_query($conn, $sql);
    /*
    if($status=="Approve"){
        //do something
    }else if($status=="Reject"){
        //do something
    }else if($status=="Planning"){
        //do something
    }else if($status=="Waiting Approve"){
        //do something
    }else if($status=="Completed"){
        //do something
    }
    */
    //Get the affected user email
    $sql = "SELECT * FROM `booking` WHERE bookingId='$bookingId'";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    while ($rc = mysqli_fetch_assoc($rs)) {
        sendEmail($rc['email'], "About your booking status", $body);
    }
    echo "<script>alert('Update Successfully');history.back()</script>";
}
if (isset($_GET['edit_startTime'])) {
    extract($_GET);
    //Change time slot using move time slot (ajax)
    //Get pre date from events table
    $sql = "SELECT * FROM `events` WHERE eventId='$eventId'";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    while ($rc = mysqli_fetch_assoc($rs)) {
        $pre_Date = date_format(date_create($rc['start']), "Y/m/d");
        $pre_start = date_format(date_create($rc['start']), "H:i");
        $pre_end = date_format(date_create($rc['end']), "H:i");
    }
    //Update events table
    $sql = "UPDATE `events` SET `title`='$edit_startTime-$edit_endTime', `start`='$edit_date-$edit_startTime',`end`='$edit_date-$edit_endTime',`price`='$edit_price',`maxParticipiants`='$edit_participiants' WHERE eventId='$eventId'";
    mysqli_query($conn, $sql);

    //Get the affected user email
    $sql = "SELECT * FROM `booking` WHERE eventId='$eventId'";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    while ($rc = mysqli_fetch_assoc($rs)) {
        sendEmail($rc['email'], 'Event update', ($pre_Date == $edit_date ? "" : 'Date change from ' . $pre_Date . ' to ' . date_format(date_create($edit_date), "Y/m/d") . "<br/>") . ($pre_start != $edit_startTime || $pre_end != $edit_endTime ? "The time slot would be change as follows:<br/>" . $pre_start . "-" . $pre_end . " to " . $edit_startTime . " - " . $edit_endTime : ""));
    }

} else if (isset($_GET['eventId'])) {
    extract($_GET);
    //Cancel event
    //get event info from database data
    $sql = "SELECT * FROM `events` WHERE eventId='$eventId'";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    while ($rc = mysqli_fetch_assoc($rs)) {
        $Date = date_format(date_create($rc['start']), "Y/m/d");
        $start = date_format(date_create($rc['start']), "H:i");
        $end = date_format(date_create($rc['end']), "H:i");
    }

    //Get the affected user email
    $sql = "SELECT * FROM `booking` WHERE eventId='$eventId'";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    while ($rc = mysqli_fetch_assoc($rs)) {
        $body = "Here to inform you that the following activity your booked has been canceled!<br/>Date: " . $Date . "<br/>Time slot: " . $start . " to " . $end . "<br/><br/>Please contact us for any refund requests. Don't hesitate to let us know if there is anything else we can assist you with.";
        sendEmail($rc['email'], '<h2>Cancel events</h2><br/><br/>', $body);
    }

    //Cancel the selected event
    $sql = "UPDATE `events` SET `isCancel`='T' WHERE eventId='$eventId'";
    mysqli_query($conn, $sql);
    echo "<script>alert('Update Successfully');location.replace('../booking.php');</script>";

}
if (isset($_POST["edit_endTime"]) && isset($_POST["edit_startTime"])) {
    //if($_SERVER["REQUEST_METHOD"] == "POST"){
    extract($_POST);
    //echo "<script>console.log('$edit_startTime $edit_endTime');</script>";
    if ($edit_endTime > $edit_startTime) {

        //get event info from database data
        $sql = "SELECT * FROM `events` WHERE eventId='$eventId'";
        $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        while ($rc = mysqli_fetch_assoc($rs)) {
            $pre_start = date_format(date_create($rc['start']), "H:i");
            $pre_end = date_format(date_create($rc['end']), "H:i");
            $pre_participiants = $rc['maxParticipiants'];
            $pre_price = $rc['price'];
        }

        //Get the affected user email
        $sql = "SELECT * FROM `booking` WHERE eventId='$eventId'";
        $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));

        while ($rc = mysqli_fetch_assoc($rs)) {
            sendEmail($rc['email'], '<h1>Event update</h1><br/><br/>', ($pre_start == $edit_startTime ? '' : '<br/>The start time will be changed from ' . $pre_start . ' to ' . $edit_startTime) .
                ($pre_end == $edit_endTime ? '' : '<br/>The end time will be changed from ' . $pre_end . ' to ' . $edit_endTime) .
                ($pre_participiants == $edit_participiants ? '' : '<br/>The max participiants will be changed from ' . $pre_participiants . ' to ' . $edit_participiants) .
                ($pre_price == $edit_price ? '' : '<br/>The price will be changed from ' . $pre_price . ' to ' . $edit_price . '<br/><br/>'));
        }
        //Change time slot using modal
        $sql = "UPDATE `events` SET `title`='$edit_startTime-$edit_endTime', `start`='$edit_date-$edit_startTime',`end`='$edit_date-$edit_endTime',`price`='$edit_price',`maxParticipiants`='$edit_participiants' WHERE eventId='$eventId'";
        mysqli_query($conn, $sql);

        echo "<script>console.log('good');history.back();</script>";
    } else {
        echo "<script>console.log('fail');alert('Update fail');history.back();</script>";
    }

    //echo "<script>alert('Update Successfully');history.back();</script>";

    //mysqli_close($conn);
}

function sendEmail($userEmail, $title, $bodytxt)
{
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
    <meta http–equiv='Content-Type' content='text/html; charset=utf-8'>
    <meta http–equiv='X-UA-Compatible' content='IE=edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0 '>
    <meta name='format-detection' content='telephone=no'>
        <!—>
            <link href='https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800' rel='stylesheet'>
            <!—<![endif]—>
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
                                                        <!--<img src='https://" . $_SERVER['SERVER_NAME'] . "/FYP-REDO/assets/img/logo.svg' alt='' height='40' width='40'>-->
                                                        <!--<img src='https://lh3.googleusercontent.com/8it4KLTycUuq4DZX7maqLpTaldEgyyMsrLHCspnpUCkL0xSgBhQq4FU6APw3-7cwXDxcPqZADr5QahLYv8nz15LibkuRmUTbxFDMpedIJAS_B3cV_Ej21mbLrWDj-yiFl70KkFc-HD1wC2uNtcbvfrUhCA3RVs4aySbPR60dDcdAZVyPMQwJgIpO7lu792_BlA_PLqMa6J13f4x3fdNbvXhQ5m0jD7MkCNG8dmUvRpO8Pa3iAD3Oj57Uq22CvwqjHNplloS4Z4DxU_50XFGcyPLaNJB_Mgyf9NyWCxcP6xlT56BvHzi77J4kp6Y6EoJzUfNch8ii2_hpZ6iOnO_FUmhUi8l9CRWA0iIkEDi3AOUmIWrU7p1Liqny1kpqEJJUc6uqCrBMhpBsVroE8dF-p6lTF4hThosNccjJOpj63uLJNCzseyKglpgtF3HcxpMbn5v9rWymtWGTKkKgGdqoDOBQvMI2UwYbSV6Ti6FP1lWKW18wmK_tt4rgxsalHlpW1Xf5LGpaZqbhCNzoOtRFQGp5JBCC99SNCzRVNMA8aBy4aMOPpIHO-Vy5zATmerkcx4jWF4h-Tfif7kNOeSUTILkssLQwnjZq1Z7TBkqafQorFduSS6I9DdXf4yMEpOxhp5dtafVBSc6UXPOqi_2Xw8PqoJHzuqgL4r4aJsDzjYnFaD0rhU0K-mNtlEH9MO5jZqIoWoz3Fj1iYDwvGPMRgZRH5T-MO3K0DY_eCZDfrgNsV3iYkJjMMrSTB7hzXm7rp94QsovEnnhfMJeM7cVbusqcUZLiv1bRPDd9HAN3mVmOK8IzsXWsRtQfh8RhPXDRXAEfptsN9g_mNJwztM6TyryEWNpJECdbuzC5u2YS2JtUUQ27WkE2MNnxaBQJvQ4c_LDpWfIzfHqdqx1H798jmGq_Af4m94ERteDdUbqVK2xQxJoWEaMUsP43mGeeYd3k3bMrL_U2Lf2eBbLaOWaL6ZmJa0wyAsJ9Z6NoRVRUi_RvSwLEyGKYb5XV_wxKhE3Jpdisv2AcrCYDgLYpo-Nsy9WPQrr4_3plc383Dqj9RBexM39dvXV6ceDOrg=s24-no?authuser=4' height='40' width='40'>-->

			                                            <span style='font-family:Open Sans, Arial, sans-serif;
                                                        font-size:40px; color:#0d1121;' valign='top'
                                                        align='center'>WePark</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style='font-family:Open Sans, Arial, sans-serif;
                                                        font-size:12px; line-height:15px; color:#0d1121;' valign='top'
                                                        align='center'>Notification Email | <a href='https://" . $_SERVER['SERVER_NAME'] . "/FYP-REDO/' target='_blank'
                                                            style='color:#0d1121; text-decoration:underline;'>View
                                                            Online</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                        <tr>
                                            <td valign='top' align='center'>
                                                <table width='100%' cellspacing='0' cellpadding='0' border='0'
                                                    align='center'><!--
                                                    <tbody>
                                                        <tr>
                                                            <td valign='top' align='center'><img class='em_img'
                                                                    alt='merry Christmas' style='display:block;
                                                                    font-family:Arial, sans-serif; font-size:30px;
                                                                    line-height:34px; color:#000000; max-width:700px;'
                                                                    src='https://" . $_SERVER['SERVER_NAME'] . "/FYP-REDO/assets/img/play2.jpg' width='700' border='0'
                                                                    height='345'></td>
                                                        </tr>
                                                    </tbody>
                                                </table>-->
                                            </td>
                                        </tr>
                                        
                                                <tr>
                                                    <td style='padding:35px 70px 30px;' class='em_padd' valign='top'
                                                        bgcolor='#0d1121' align='center'>
                                                        <table width='100%' cellspacing='0' cellpadding='0' border='0'
                                                            align='center'>
                                                            <tbody>
                                                                <tr>
                                                                    <td style='font-family:Open Sans, Arial,
                                                                        sans-serif; font-size:16px; line-height:30px;
                                                                        color:#ffffff;' valign='top' align='center'>
                                                                        <!--Here to inform you that the time slot for your booked activity has changed --><br/>" . $title . "</td>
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
                                                                        " . $bodytxt . "</td>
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
                                                            <td style='padding:38px 30px;' class='em_padd' valign='top'
                                                                bgcolor='#f6f7f8' align='center'>
                                                                <table width='100%' cellspacing='0' cellpadding='0'
                                                                    border='0' align='center'>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style='padding-bottom:16px;'
                                                                                valign='top' align='center'>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style='font-family:Open Sans, Arial,
                                                                                sans-serif; font-size:11px;
                                                                                line-height:18px; color:#999999;'
                                                                                valign='top' align='center'><a href='#'
                                                                                    target='_blank' style='color:#999999;
                                                                                    text-decoration:underline;'>PRIVACY
                                                                                    STATEMENT</a> | <a href='#'
                                                                                    target='_blank' style='color:#999999;
                                                                                    text-decoration:underline;'>TERMS
                                                                                    OF
                                                                                    SERVICE</a> | <a href='#'
                                                                                    target='_blank'
                                                                                    style='color:#999999;
                                                                                    text-decoration:underline;'>RETURNS</a><br>
                                                                                    &#169 2017 Companyname. All Rights
                                                                                Reserved.<br>
                                                                                If you do not wish to receive any
                                                                                further emails from us, please <a
                                                                                    href='#' target='_blank' style='text-decoration:none;
                                                                                    color:#999999;'>unsubscribe</a>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>-->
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

</html>";

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'program114105.4915m.test@gmail.com';
    $mail->Password = 'albqpowclifuhfam';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = '465';

    $mail->setFrom('program114105.4915m.test@gmail.com');
    $mail->FromName = 'WePark';

    $mail->AddCC($userEmail);

    $mail->isHTML(true);

    $mail->Subject = "Notification email";
    $mail->Body = $body;
    $mail->send();
}
?>
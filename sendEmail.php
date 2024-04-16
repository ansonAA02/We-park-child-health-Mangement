
    <!-- Send Verification Code -->

    <?php

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer-master/src/Exception.php';
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php'; 


    include 'function/conn.php';
    session_start();

    if (isset($_POST["email"])) {
        $_SESSION['email'] = $_POST["email"];
    }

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
                                                        <img src='https://".$_SERVER['SERVER_NAME']."/FYP-WePark/assets/img/logo.svg' alt='' height='40' width='40'>
			                                            <span style='font-family:Open Sans, Arial, sans-serif;
                                                        font-size:40px; color:#0d1121;' valign='top'
                                                        align='center'>WePark</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style='font-family:Open Sans, Arial, sans-serif;
                                                        font-size:12px; line-height:15px; color:#0d1121;' valign='top'
                                                        align='center'>Notification Email | <a href='https://".$_SERVER['SERVER_NAME']."/FYP-WePark/' target='_blank'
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
                                                                    src='https://".$_SERVER['SERVER_NAME']."/FYP-WePark/assets/img/play2.jpg' width='700' border='0'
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
                                                                        Here to inform you that the time slot for your booked activity has changed</td>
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
                                                                        https://".$_SERVER['SERVER_NAME']."/FYP-WePark/assets/img/play2.jpg  ###
                                                                        This is paragraph 2 of font size
                                                                        18px and #fbeb59 font color with a line spacing
                                                                        of 15px</td>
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

</html>
    ";

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'program114105.4915m.test@gmail.com';
    $mail->Password = 'albqpowclifuhfam';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = '465';

    $mail->setFrom('program114105.4915m.test@gmail.com');

    //$mail->addAddress($_SESSION['email']);
    /*
    $mail->AddCC('210126119@stu.vtc.edu.hk', 'user 1');
    $mail->AddCC('iamgodwys@gmail.com', 'user 2');*/
    $mail->AddCC('s2002612@gmail.com');

    $mail->isHTML(true);

    $mail->Subject = "Notification email";
    $mail->Body = $body;

    $mail->send();

    
    function function_alert($message)
    {
        // Display the alert box
        echo "<script>alert('$message');
         window.location.href='forget_password.php';
        </script>";
        return false;
    }
    //history.go(-1);
    //header('Location: /FYP-REDO/staff/booking.php');
    ?>
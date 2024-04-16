
<body>
    <!-- Navbar -->

    <nav class="navbar navbar-light mb-5 border-bottom">
        <a href="forget_password.php" class="btn" style=" color:black;" role="button" aria-pressed="true"><i class="bi bi-arrow-left"></i></a>
        <a class="navbar-brand mx-auto" href="index.php">
            <img src="assets/img/logo.svg" width="30" height="30" class="d-inline-block align-top" alt="">
            IVE airline
        </a>
    </nav>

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

    
    $img = file_get_contents("2.jpeg");
    $imgdata = base64_encode($img);
    $mailBody = 

    $body = "
    <!DOCTYPE html
    PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
<html xmlns='https://www.w3.org/1999/xhtml' xmlns:v='urn:schemas-microsoft-com:vml'
    xmlns:o='urn:schemas-microsoft-com:office:office'>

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
    <!—[if !mso]>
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
                                                        <img src='https://".$_SERVER['SERVER_NAME']."/public_html/logo.svg' height='40' width='40'>
                                                        <img src='https://lh3.googleusercontent.com/8it4KLTycUuq4DZX7maqLpTaldEgyyMsrLHCspnpUCkL0xSgBhQq4FU6APw3-7cwXDxcPqZADr5QahLYv8nz15LibkuRmUTbxFDMpedIJAS_B3cV_Ej21mbLrWDj-yiFl70KkFc-HD1wC2uNtcbvfrUhCA3RVs4aySbPR60dDcdAZVyPMQwJgIpO7lu792_BlA_PLqMa6J13f4x3fdNbvXhQ5m0jD7MkCNG8dmUvRpO8Pa3iAD3Oj57Uq22CvwqjHNplloS4Z4DxU_50XFGcyPLaNJB_Mgyf9NyWCxcP6xlT56BvHzi77J4kp6Y6EoJzUfNch8ii2_hpZ6iOnO_FUmhUi8l9CRWA0iIkEDi3AOUmIWrU7p1Liqny1kpqEJJUc6uqCrBMhpBsVroE8dF-p6lTF4hThosNccjJOpj63uLJNCzseyKglpgtF3HcxpMbn5v9rWymtWGTKkKgGdqoDOBQvMI2UwYbSV6Ti6FP1lWKW18wmK_tt4rgxsalHlpW1Xf5LGpaZqbhCNzoOtRFQGp5JBCC99SNCzRVNMA8aBy4aMOPpIHO-Vy5zATmerkcx4jWF4h-Tfif7kNOeSUTILkssLQwnjZq1Z7TBkqafQorFduSS6I9DdXf4yMEpOxhp5dtafVBSc6UXPOqi_2Xw8PqoJHzuqgL4r4aJsDzjYnFaD0rhU0K-mNtlEH9MO5jZqIoWoz3Fj1iYDwvGPMRgZRH5T-MO3K0DY_eCZDfrgNsV3iYkJjMMrSTB7hzXm7rp94QsovEnnhfMJeM7cVbusqcUZLiv1bRPDd9HAN3mVmOK8IzsXWsRtQfh8RhPXDRXAEfptsN9g_mNJwztM6TyryEWNpJECdbuzC5u2YS2JtUUQ27WkE2MNnxaBQJvQ4c_LDpWfIzfHqdqx1H798jmGq_Af4m94ERteDdUbqVK2xQxJoWEaMUsP43mGeeYd3k3bMrL_U2Lf2eBbLaOWaL6ZmJa0wyAsJ9Z6NoRVRUi_RvSwLEyGKYb5XV_wxKhE3Jpdisv2AcrCYDgLYpo-Nsy9WPQrr4_3plc383Dqj9RBexM39dvXV6ceDOrg=s24-no?authuser=4' height='40' width='40'>

                                                        <img src='https://lh3.googleusercontent.com/1nKmWC-mqKw815QOL1N1A8OyT64ACCFiSYOTI93eT8B8CkjHBOMsY_HXUAQWzfkCDax_nKcf9O27RUnCkneqBSqgTQb7NWkV9ep170QYds4MYzMbPtsGbI-yS-qKOSPBPzKJDmuzZ3Y5c3ednkuUGW8OdAPVLWsRNfDa0MB0zCsr0nUhs66JEr4MwaZWIJEc4e6ditvZtrGxTmUCVnEvmHANT0b280s6ii-w0ArUOwE_ee808er_KHtydO4yCtUnK2X999J9MELg81PJcqS3dY63AjItOfHDHU_5_wKDpB2cjPUVL1JU44zgyIF0nYXZFD3awEKfV02F_MpHnJcn60Z0AFS0cQ88dMAV6H40EK4FCQjiYOO55hzaOeq2zBXUEIzNAEj8Q1e9I4fYD9qRwzsZIg1BV1q2rzgg7iYRLLquGnugCAhbu20q3F7ZgW08H0UcI8O-YLZJzMOz_ZnJcZ9drbzJ9kuZAly-3VM5-pb3NdEl2PVbLA79M2KaeyQczG0u9tzdnNoH6Qu0vCgMMUDmEpcjMTLT9acSd9tzL8y6qQyossPqFUlPJR6aiELVo5yEB3ORRvnYektUMFJKy0dt0AkHJa5jZd5_Ro06kZyY8wOFG-_Wji5gdxKdFU_EpLTOg_CuJh66p8V3h9TOPU95hZfkC7zdSgrOsqbsoclKcD1O6C8ICv2QZpKN18n9vXo4NFZhzVelyCz1TwrytenJnQOlj4a3pUvBfotmg6Qv1e3Sa_Ui5dUFYmlSNnBmk-C25WhkREwUQv_yQq6QyOUA7KsT7de2Q1xqSkC5314W2eT7McpDqOp9oATRyIlfXBouLfdq_f10l6Ps3SdzfAyL5Du6ws7AZKOcajr-GuZRFow0OPi20H-vZj7CnZoaC5HKCqk6U1T1buN1l1LCUPbqGHGwgiuSM0iT845x8fu1pHAvE7JCNGVUMgZjizIHd7Be6MsS5n-XSJBE8s4BjO1D6uIkLsDzbJ0pfGoiEzX8PzU4SX8iioDt9S71bXrmfksgEf1a0Chc44htcyxMEaJ9w6BDkV2CKA1EJNfWPYjgSeUHzLnS0Zw3LxxP=w549-h975-no?authuser=0' height='40' width='40'>
                                                        <img src='https://i.imgur.com/RDz0KBs.png'> 
                                                        <img src='https://i.imgur.com/RDz0KBs.png'>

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
                                <!— //Header section–>
                                    <!—Banner section—>
                                        <tr>
                                            <td valign='top' align='center'>
                                                <table width='100%' cellspacing='0' cellpadding='0' border='0'
                                                    align='center'>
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
                                                </table>
                                            </td>
                                        </tr>
                                        <!— //Banner section–>
                                            <!—Content Text Section—>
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
                                                                    <!——this is space of 15px to separate two paragraphs
                                                                        ——>
                                                                </tr>
                                                                <tr>
                                                                    <td style='font-family:Open Sans, Arial,
                                                                        sans-serif; font-size:18px; line-height:22px;
                                                                        color:#fbeb59; letter-spacing:2px;
                                                                        padding-bottom:12px;' valign='top'
                                                                        align='center'>
                                                                        https://".$_SERVER['SERVER_NAME']."/public_html/logo.svg  ###
                                                                        This is paragraph 2 of font size
                                                                        18px and #fbeb59 font color with a line spacing
                                                                        of 15px</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class='em_h20' style='font-size:0px;
                                                                        line-height:0px; height:25px;' height='25'>
                                                                        &nbsp;</td>
                                                                    <!——this is space of 25px to separate two paragraphs
                                                                        ——>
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
                                                <!— //Content Text Section–>
                                                    <!—Footer Section—>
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
    $mail->addAddress('jieyangjun@gmail.com');

    $mail->isHTML(true);

    $mail->Subject = "the verification code";
    $mail->Body = "<img src='https://chart.googleapis.com/chart?cht=qr&chl=Hello+World&chs=160x160&chld=L|0' />";

    $mail->send();

    function function_alert($message)
    {
        // Display the alert box
        echo "<script>alert('$message');
         window.location.href='forget_password.php';
        </script>";
        return false;
    }


    ?>
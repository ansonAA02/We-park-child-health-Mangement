<?php
include 'conn.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'PHPMailer-master/src/Exception.php';
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php';
    $school_mail = $_POST['parentEmail'];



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
        $mail->setFrom('program114105.4915m.test@gmail.com', 'We Park');
        $mail->CharSet = "GB2312"; //utf-8;
        $mail->headers = "Content-type: text/plain; charset=utf-8\r\n";
        return $mail;
    }



    $body = $_POST['emailMessage'];

    try {
        //$mail->addAddress($_SESSION['email']);
        /*
        $mail->AddCC('210126119@stu.vtc.edu.hk', 'user 1');
        $mail->AddCC('iamgodwys@gmail.com', 'user 2');*/

        // $mail->AddBCC("220076736@stu.vtc.edu.hk", "user1");
        //$mail->AddBCC("xyz@gmail.com","user2");

        $mail = mail_setting();
        $subject = "We Park Emergency Message";
        $mail->addAddress($school_mail, "applicant");
        $mail->Body = $body;
        $mail->Subject = "=?UTF-8?B?" . base64_encode($subject) . "?=";
        $mail->Body = $body;
        $mail->send();


    } catch (Exception $e) {
        echo $e;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f8ff; /* 浅蓝色背景，柔和且适合儿童 */
        }
        .confirmation-box {
            text-align: center;
            padding: 20px;
            border: 2px solid #4CAF50; /* 绿色边框 */
            border-radius: 15px; /* 圆角边框 */
            background-color: #ffffff; /* 白色背景 */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* 添加阴影效果 */
            width: 90%;
            max-width: 400px;
        }
        .alert {
            font-size: 20px; /* 增大警告消息的字体大小 */
        }
        .btn-primary {
            font-size: 18px; /* 增大按钮的字体大小 */
            background-color: #4CAF50; /* 绿色按钮，更加友好和吸引儿童注意 */
            border-color: #3e8e41;
            padding: 10px 20px; /* 增大按钮的内边距，使其更容易点击 */
        }
        .btn-primary:hover {
            background-color: #45a049; /* 鼠标悬停时变亮的绿色 */
        }
    </style>
</head>

<body>
    <div class="confirmation-box">
        <div class="alert alert-success" role="alert">
            The email is sent successfully.
        </div>
        <a href="../watchWithChildren.php" class="btn btn-primary">Confirm</a>
    </div>
</body>
</html>
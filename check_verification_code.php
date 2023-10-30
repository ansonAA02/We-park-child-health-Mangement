<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>

  <?php
  include 'non-function/library_css.php';
  ?>

</head>

<body>
    <!-- Navbar -->

    <nav class="navbar navbar-light mb-5 border-bottom">
        <a href="forget_password.php" class="btn" style=" color:black;" role="button" aria-pressed="true"><i class="bi bi-arrow-left"></i></a>
        <a class="navbar-brand mx-auto" href="index.php">
            <img src="image/airplane-engines.svg" width="30" height="30" class="d-inline-block align-top" alt="">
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
    

    $code = str_pad(mt_rand(1, 999999), 6, 0, STR_PAD_LEFT);
    $_SESSION['code'] = $code;


    $sql = "SELECT * FROM user WHERE email='" .  $_SESSION['email'] . "'";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    if (mysqli_num_rows($rs) <= 0) {
        function_alert("Invalid email address");
    } else {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'program114105.4915m.test@gmail.com';
        $mail->Password = 'albqpowclifuhfam';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = '465';

        $mail->setFrom('program114105.4915m.test@gmail.com');

        $mail->addAddress($_SESSION['email']);

        $mail->isHTML(true);

        $mail->Subject = "the verification code";
        $mail->Body = $code;

        $mail->send();
        echo
        "
                <script>
                    alert('Sent Success');
                </script>
            ";
    }
    mysqli_free_result($rs);
    mysqli_close($conn);
}
    function function_alert($message)
    {
        // Display the alert box
        echo "<script>alert('$message');
         window.location.href='forget_password.php';
        </script>";
        return false;
    }

    ?>


    <!-- Main Content -->

    <div class="container" style="max-width: 500px;">
        <div class="row-12">
            <!-- Title -->
            <div class="col mb-4">
                <h1>Enter the code</h1>
            </div>
            <div class="col mb-5">
                <?php
                echo "<p class='text-justify'>Enter the verification code from the message sent to " . $_SESSION['email'];
                ?>
            </div>

            <!-- Enter Verification Code -->
            <div class="col mb-5">
                <form method="POST" action="reset_page.php">
                    <div class="mb-5">
                        <input type="text" class="form-control" name="code" id="code" placeholder="Enter verification code" required>
                    </div>
                    <div class="mb-5">
                        <button type="submit" class="btn btn-secondary w-100">Next</button>
                    </div>
                </form>
            </div>

        </div>
    </div>


</body>

</html>
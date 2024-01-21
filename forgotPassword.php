<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WePark</title>
    <link rel="icon" type="image/gif" href="assets/img/logo.svg">

    <?php
    include 'non-function/library_css.php';
    session_start();
    $pageEnglish = array(
        "Forgot Password"=>"Forgot Password",
        "You will receive verify code via your email"=>"You will receive verify code via your email",
        "Email address"=>"Email address",
        "Your Email..."=>"Your Email...",
        "Submit" =>"Submit",
        "Return to Login Page"=>"Return to Login Page",
        "Please enter your email."=>"Please enter your email.",


        //verify
        "Verify Code"=>"Verify Code",
        "Enter the verification code you received"=>"Enter the verification code you received",
        "Enter verify Code..."=>"Enter verify Code...",

        //Change password
        "Change Password"=>"Change Password",
        "Please enter the new password"=>"Please enter the new password",
        "Password"=>"Password",
        "Confirm Password"=>"Confirm Password",
        "Save Change"=>"Save Change"
    );

    $pageChinese = array(
        "Forgot Password" => "忘記密碼",
        "You will receive verify code via your email" => "您將通過電子郵件收到驗證碼",
        "Email address" => "電子郵件地址",
        "Your Email..." => "您的電子郵件...",
        "Submit" => "提交",
        "Return to Login Page" => "返回登錄頁面",
        "Please enter your email."=>"請輸入您的電子郵件地址",

        //verify
        "Verify Code" => "驗證碼",
        "Enter the verification code you received" => "輸入您收到的驗證碼",
        "Enter verify Code..." => "輸入驗證碼...",

        //Change password
        "Change Password" => "修改密碼",
        "Please enter the new password" => "請輸入新密碼",
        "Password" => "密碼",
        "Confirm Password" => "確認密碼",
        "Save Change" => "保存更改"
    );

    $pageLanguage = $pageEnglish;
    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
        $pageLanguage = $pageEnglish;
    }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
        $pageLanguage = $pageChinese;
    }
    
    ?>

    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }

        #password-strength-status {
            padding: 5px 10px;
            border-radius: 4px;
            margin-top: 5px;
        }

        .medium-password {
            background-color: #fd0;
        }

        .weak-password {
            background-color: #FBE1E1;
        }

        .strong-password {
            background-color: #D5F9D5;
        }
    </style>

    <script>
        function myFunction() {
            var x = document.getElementById("pwd");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
    <script type="text/javascript">
        function checkPasswordStrength() {
            var number = /([0-9])/;
            var alphabets = /([a-zA-Z])/;
            var special_characters = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;
            var password = $('#new_password').val().trim();
            if (password.length < 6) {
                $('#password-strength-status').removeClass();
                $('#password-strength-status').addClass('weak-password');
                $('#password-strength-status').html("Weak (should be at least 6 characters.)");
                $(":submit").attr("disabled", true);

            } else {
                if (password.match(number) && password.match(alphabets) && password.match(special_characters)) {
                    $('#password-strength-status').removeClass();
                    $('#password-strength-status').addClass('strong-password');
                    $('#password-strength-status').html("Strong");
                    $(":submit").removeAttr("disabled");
                } else {
                    $('#password-strength-status').removeClass();
                    $('#password-strength-status').addClass('medium-password');
                    $('#password-strength-status').html("Medium (should include alphabets, numbers and special characters.)");
                    $(":submit").attr("disabled", true);
                }
            }
        }

        function myFunction() {
            var x = document.getElementById("new_password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

        function myFunction1() {
            var x = document.getElementById("confirm_password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

        function chkForm() {
            if (document.getElementById("new_password").value != document.getElementById("confirm_password").value) {
                alert("The two Passwords do not match!Please enter again");
                document.getElementById("new_password").value = "";
                document.getElementById("confirm_password").value = "";
                document.getElementById("new_password").focus();
                document.getElementById("confirm_password").focus();
            } else {
                document.forms[0].submit();
            }
        }
    </script>


    <style>
        /* For screens with a maximum width of 1599px */
        @media only screen and (max-width: 1040px) {
            #div_pt{
                display: none;
                /*width: auto;
                padding: 10px;*/
            }

            #wrapper {
                height: 400px;

            }
            .form {
                top: 50px;
            }
        }

        /* For screens with a minimum width of 1600px */
        @media only screen and (min-width: 1041px) {
            #div_pt{
                display: block;
                width: 600px ;
            }

            #wrapper{
                height: 100%;
            }
            .form {
                top: 120px;
            }
        }

        body {
            background-image: url(assets/img/background.png);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        /* Form Container */

        #wrapper {
            /*width: 100%;*/
            /*height: 100%;*/
            position: relative;
            overflow: hidden;
            /*box-shadow: 12px 12px 20px rgba(0, 0, 0, 0.4);*/
        }

        /* Form */

        .form {
            width: 100%;
            height: 100%;
            position: absolute;
         
            /*left: 0;*/
            transition: transform 0.6s ease-in-out;
        }

        .form input {
            /*width: 80%;*/
            /*height: 35px;*/
            margin-bottom: 15px;
            /*padding: 0 0 0 15px;*/
        }

        /* Login Form */

        #email-side {
            background-color: #ffffff;
            transform: translateX(0);
        }

        /* Sign Up Form */

        #verify-side {
            background-color: #ffffff;
            transform: translateX(100%);
        }

        #change-side {
            background-color: #ffffff;
            transform: translateX(200%);
        }

        /* Form Switch */

        .switch-animation {
            /*margin-top: 20px;*/
            text-align: center;
        }

        .switch-animation a {
            color: #333;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.2s;
        }

        .switch-animation input {
            color: #333;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.2s;
        }

        .switch-animation a:hover {
            color: #6ab5b9;
        }
    </style>

    <title>Wepark</title>
</head>

<body>
    <!-- Login Form -->
    <div class="container">
        <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
            <div class="container">

                <div class="d-flex justify-content-center py-4">
                    <a href="index.php" class="logo d-flex align-items-center w-auto">
                        <img src="assets/img/logo.svg" alt="">
                        <span class="d-none d-lg-block">WePark</span>
                    </a>
                </div><!-- End Logo -->

                <div id="website" class="table-responsive">
                    <div class="card mb-3" style="border-radius: 20px;">
                        <div class="card-body">

                            <div class="row">

                                <div class="col" id="div_pt"> <!-- id="div_pt">-->
                                     <img  src="assets/img/forgotPassword.jpg" />
                                </div>

                                <div class="col">
                                    <div id="wrapper">
                                        <!--forgot form-->
                                        <form id="email-side" class="form " action="sendVerifyCode.php" method="POST">
                                            <div class="pt-4 pb-2">
                                                <h5 class="card-title text-center pb-0 fs-4"><?php echo $pageLanguage['Forgot Password'];?></h5>
                                                <p class="text-center small"><?php echo $pageLanguage['You will receive verify code via your email'];?></p>
                                            </div>
                                            <div class="col-12">
                                                <label for="email" class="form-label"><?php echo $pageLanguage['Email address'];?></label>
                                                <div class="input-group has-validation">
                                                    <input type="email" name="email" class="form-control" id="email" required="" placeholder="<?php echo $pageLanguage['Your Email...'];?>">
                                                    <div class="invalid-feedback"><?php echo $pageLanguage['Please enter your email.'];?></div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <p class="small mb-0" id="msgBox"></p>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn btn-primary form-control" type="submit" id="submitEmail"><!--<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>--><?php echo $pageLanguage['Submit'];?></button>
                                            </div>
                                            </br>
                                            <div class="col-12">
                                                <p class="small mb-0"><a href="login.php"><?php echo $pageLanguage['Return to Login Page'];?></a></p>
                                            </div>
                                        </form>

                                        <!--verify form-->
                                        <form id="verify-side" class="form " action="sendVerifyCode.php" method="POST">
                                            <div class="pt-4 pb-2">
                                                <h5 class="card-title text-center pb-0 fs-4"><?php echo $pageLanguage['Verify Code'];?></h5>
                                                <p class="text-center small"><?php echo $pageLanguage['Enter the verification code you received'];?></p>
                                            </div>
                                            <div class="col-12">
                                                <label for="verifyCode" class="form-label"><?php echo $pageLanguage['Verify Code'];?></label>
                                                <div class="input-group has-validation">
                                                    <input type="text" name="verifyCode" class="form-control" id="verifyCode" required="" placeholder="<?php echo $pageLanguage['Enter verify Code...'];?>">
                                                    <div class="invalid-feedback"><?php echo $pageLanguage['Please enter the Verify Code.'];?></div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <p class="small mb-0" id="verifyMsgBox"></p>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn btn-primary form-control" type="submit" id="submitVerify"><?php echo $pageLanguage['Submit'];?></button>
                                            </div>
                                            </br>
                                            <div class="col-12">
                                                <p class="small mb-0"><a href="login.php"><?php echo $pageLanguage['Return to Login Page'];?></a></p>
                                            </div>
                                        </form>

                                        <!--change pwd form-->
                                        <form id="change-side" class="form" action="function/changePassword.php" method="POST">
                                            <div class="pt-4 pb-2">
                                                <h5 class="card-title text-center pb-0 fs-4"><?php echo $pageLanguage['Change Password'];?></h5>
                                                <p class="text-center small"><?php echo $pageLanguage['Please enter the new password'];?></p>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label><?php echo $pageLanguage['Password'];?></label>
                                                    <input type="password" class="form-control" id="new_password" name="new_password" placeholder="<?php echo $pageLanguage['Password'];?>" onkeyup="checkPasswordStrength();" required>
                                                    <div id="password-strength-status"></div>
                                                </div>
                                            </div></br>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label><?php echo $pageLanguage['Confirm Password'];?></label>
                                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="<?php echo $pageLanguage['Confirm Password'];?>" required>
                                                    <div id="password-strength-status"></div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn btn-primary form-control" type="submit" onclick="chkForm()"><?php echo $pageLanguage['Save Change'];?></button>
                                            </div>
                                            </br>
                                            <div class="col-12">
                                                <p class="small mb-0"><a href="login.php"><?php echo $pageLanguage['Return to Login Page'];?></a></p>
                                            </div>
                                        </form>
                                        <!--change pwd form-->
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Website Size -->
            </div>
        </section>
    </div>
    <!-- End Login Form -->

    <?php
    include "non-function/library_js.php"
    ?>

    <script>
        // Form Container 
        const formArea = document.getElementById('wrapper');

        // Form
        const emailDiv = document.getElementById('email-side');
        const verifyDiv = document.getElementById('verify-side');
        const changeDiv = document.getElementById('change-side');
        /*
        // Form Switch
        //const switchEffect = document.querySelectorAll('.switch-animation input');
        //const switchEffect2 = document.querySelectorAll('.switch-animation a');

        // Show Sign Up Form
        switchEffect[0].addEventListener('click', () => {
            emailDiv.style.transform = 'translateX(-100%)';
            verifyDiv.style.transform = 'translateX(0)';
            changeDiv.style.transform = 'translateX(100%)';
            console.log("forgot click");
        });
        
        // Show Login Form
        switchEffect2[1].addEventListener('click', () => {
            emailDiv.style.transform = 'translateX(-100%)';
            verifyDiv.style.transform = 'translateX(-100%)';
            changeDiv.style.transform = 'translateX(0)';
            console.log("Login click");
        });
        switchEffect2[0].addEventListener('click', () => {
                            
        });*/

        $(document).ready(function() {
            $.ajaxSetup({
                cache: false
            });
            $('#email-side').on('submit', function(e) {
                e.preventDefault();
                $("#submitEmail").html("<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>");
                $.ajax({
                    url: $(this).attr('action') || window.location.pathname,
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(data) {
                        //$("#form_output").html(data);
                        console.log(data);
                        if (data == "Verify code sent") {
                            emailDiv.style.transform = 'translateX(-100%)';
                            verifyDiv.style.transform = 'translateX(0)';
                            changeDiv.style.transform = 'translateX(100%)';
                            console.log("forgot click");
                        } else {
                            //<div class="alert alert-danger alert-dismissible fade show" role="alert">A simple danger alert—check it out!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
                            $("#msgBox").html("<div class='alert alert-danger alert-dismissible fade show' role='alert'><i class='bi bi-exclamation-octagon me-1'></i>" + data + "<button type='button' class='btn-close'  data-bs-dismiss='alert' aria-label='Close'></button></div>");
                            $("#submitEmail").html("Submit");
                        }
                    },
                    error: function(jXHR, textStatus, errorThrown) {
                        console.log(errorThrown);
                    },
                    /*
                                    complete: function (data) {
                                        //console.log("complete: "+data);
                                        switchEffect2[0].addEventListener('click', () => {
                                            
                                        });
                                    }*/
                });
            });

            $('#verify-side').on('submit', function(e) {
                e.preventDefault();
                $("#submitVerify").html("<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>");
                $.ajax({
                    url: $(this).attr('action') || window.location.pathname,
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(data) {
                        //$("#form_output").html(data);
                        console.log(data);
                        if (data == "Verification successful") {
                            $("#verifyMsgBox").html();
                            //sessionStorage.setItem("verifyStatus", "true");
                            emailDiv.style.transform = 'translateX(-100%)';
                            verifyDiv.style.transform = 'translateX(-100%)';
                            changeDiv.style.transform = 'translateX(0)';
                            console.log("forgot click");
                        } else {
                            $("#verifyMsgBox").html("<div class='alert alert-danger alert-dismissible fade show' role='alert'><i class='bi bi-exclamation-octagon me-1'></i>" + data + "<button type='button' class='btn-close'  data-bs-dismiss='alert' aria-label='Close'></button></div>");
                            $("#submitVerify").html("Submit");
                        }
                    },
                    error: function(jXHR, textStatus, errorThrown) {
                        console.log(errorThrown);
                    },
                });
            });
        });
    </script>
</body>

</html>
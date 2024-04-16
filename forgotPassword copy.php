<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WePark</title>
    <link rel="icon" type="image/gif" href="assets/img/logo.svg">

    <?php
    include 'non-function/library_css.php';

    ?>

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


    <style>
        body {
            background-image: url(assets/img/background.png);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        /* Form Container */

        #wrapper {
            /*width: 500px;*/
            /*height: 370px;*/
            position: relative;
            overflow: hidden;
            /*box-shadow: 12px 12px 20px rgba(0, 0, 0, 0.4);*/
        }

        /* Form */

        .form {
            /*width: 500px;*/
            /*height: 370px;*/
            /*position: absolute;
            top: 0;
            left: 0;*/
            transition: transform 0.6s ease-in-out;
            /*text-align: center;*/
        }

        /* .form input {
            width: 80%;
            /*height: 35px;*/
        /*margin-bottom: 15px;*/
        /*padding: 0 0 0 15px;
        }*/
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

        button {
            /*display: block;*/
            margin: 2% auto 0;
            border: none;
            background: #1574c3;
            /*padding: 10px 175px;*/
            color: #fff;
            text-transform: uppercase;
            font-size: 18px;
            border-radius: 5px;
            font-family: montserrat;
            font-weight: 700;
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

                <div class="card mb-3" style="border-radius: 20px;">
                    <div class="card-body">

                        <div class="row">

                            <div class="col">
                                <img src="assets/img/forgotPassword.jpg" width="auto" height="600" />
                            </div>

                            <div class="col">

                                <!-- Slides with controls -->
                                <div id="carouselExampleControls" class="carousel slide" data-interval="false">
                                    <div class="carousel-inner">
                                        <div class="carousel-item active">
                                            <form id="email-side" id="verify-side" class="form " action="sendVerifyCode.php" method="POST">
                                                <div class="pt-4 pb-2">
                                                    <h5 class="card-title text-center pb-0 fs-4">Forgot Password</h5>
                                                    <p class="text-center small">You will receive verify code via your email</p>
                                                </div>
                                                <div class="col-12">
                                                    <label for="email" class="form-label">Email address</label>
                                                    <div class="input-group has-validation">
                                                        <input type="email" name="email" class="form-control" id="email" required="">
                                                        <div class="invalid-feedback">Please enter your email.</div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <p class="small mb-0" id="msgBox"></p>
                                                </div>
                                                <div class="col-12">
                                                    <button class="btn btn-primary form-control" type="submit" data-bs-target="#carouselExampleControls" data-bs-slide="next">Submit</button>
                                                </div>
                                                </br>
                                                <div class="col-12">
                                                    <p class="small mb-0"><a href="login.php">Return to Login Page</a></p>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="carousel-item">
                                            <form id="email-side" id="verify-side" class="form " action="sendVerifyCode.php" method="POST">
                                                <div class="pt-4 pb-2">
                                                    <h5 class="card-title text-center pb-0 fs-4">Forgot Password</h5>
                                                    <p class="text-center small">You will receive verify code via your email</p>
                                                </div>
                                                <div class="col-12">
                                                    <label for="email" class="form-label">Email address</label>
                                                    <div class="input-group has-validation">
                                                        <input type="email" name="email" class="form-control" id="email" required="">
                                                        <div class="invalid-feedback">Please enter your email.</div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <p class="small mb-0" id="msgBox"></p>
                                                </div>
                                                <div class="col-12">
                                                    <button class="btn btn-primary w-100" type="submit">Submit</button>
                                                </div>
                                                </br>
                                                <div class="col-12">
                                                    <p class="small mb-0"><a href="login.php">Return to Login Page</a></p>
                                                </div>
                                            </form>
                                        </div>
                                        <!--<div class="carousel-item active">
                                                    <img src="assets/img/slides-3.jpg" class="d-block w-100" alt="...">
                                                </div>-->
                                    </div>



                                    <!-- <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Previous</span>
                                            </button>
                                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Next</span>
                                            </button>-->
                                </div>

                            </div><!-- End Slides with controls -->



                            <div id="wrapper">

                                <!--forgot form
                                        <form id="email-side" class="form" action="sendVerifyCode.php" method="POST">
                                            <h5 class="card-title text-center pb-0 fs-4 ">Forgot Password</h5>
                                            <p class="text-center small ">Enter your email</p>
                                            <input type="email" name="email" id="email" placeholder="Your Email..." class="form-control" style="display: initial;" required="">
                                            <p class="small mb-0" id="msgBox"></p>
                                            <p class="switch-animation">You will receive verify code via your email
                                            <input type="submit" class ="btn btn-primary form-control"/></p>
                                            <div style="text-align:right">
                                                <p class="small mb-0"><a href="login.php">Return to Login Page</a></p>
                                            </div>
                                        </form>-->

                                <!--verify form
                                        <form id="verify-side" class="form" action="sendVerifyCode.php" method="POST">
                                            <h5 class="card-title text-center pb-0 fs-4">Verify Code</h5>
                                            <p class="text-center small">Enter the verification code you received</p>
                                            <input type="text" name="verifyCode" placeholder="Enter verify Code...">
                                            <p class="small mb-0" id="verifyMsgBox"></p>
                                            <p class="switch-animation"><a href="#"></a>
                                            <input type="submit" class ="btn btn-primary"/></p></p>
                                            <div class="col-11" style="text-align:right">
                                                <p class="small mb-0"><a href="login.php">Return to Login Page</a></p>
                                            </div>
                                        </form>-->

                                <!--change pwd form
                                        <form id="change-side" class="form">
                                            <h5 class="card-title text-center pb-0 fs-4">Change Password</h5>
                                            <p class="text-center small">Enter your email</p>
                                            <input type="text" placeholder="Enter Username...">
                                            <input type="email" placeholder="Enter Email...">
                                            <input type="password" placeholder="Enter Password">
                                            <button class="btn btn-primary w-100" type="submit">Submit</button>
                                            <div class="col-12" style="text-align:right">
                                                <p class="small mb-0"><a href="login.php">Return to Login Page</a></p>
                                            </div>
                                        </form>-->
                                <!--change pwd form-->
                            </div>

                        </div>

                    </div>
                </div>
            </div>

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
                            $("#msgBox").html("<div class='alert alert-danger alert-dismissible fade show' role='alert'><i class='bi bi-exclamation-octagon me-1'></i>" + data + "<button type='button' class='btn-close' style=' height: fit-content;' data-bs-dismiss='alert' aria-label='Close'></button></div>");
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
                $.ajax({
                    url: $(this).attr('action') || window.location.pathname,
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(data) {
                        //$("#form_output").html(data);
                        console.log(data);
                        if (data == "Verification successful") {
                            $("#verifyMsgBox").html();
                            emailDiv.style.transform = 'translateX(-100%)';
                            verifyDiv.style.transform = 'translateX(-100%)';
                            changeDiv.style.transform = 'translateX(0)';
                            console.log("forgot click");
                        } else {
                            $("#verifyMsgBox").html("<div class='alert alert-danger alert-dismissible fade show' role='alert'><i class='bi bi-exclamation-octagon me-1'></i>" + data + "<button type='button' class='btn-close' style=' height: fit-content;' data-bs-dismiss='alert' aria-label='Close'></button></div>");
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
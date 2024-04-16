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
    $pageEnglish=array(
        "Create an Account"=>"Create an Account",
        "Choose Your Role"=>"Choose Your Role",
        "Public User" =>"Public User",
        "Organization"=>"Organization",
        "Email address"=>"Email address",
        //public
        "First Name"=>"First Name",
        "Last Name"=>"Last Name",
        "Gender"=>"Gender",
        "Male"=>"Male",
        "Female"=>"Female",
        //Organization
        "Organization Name"=>"Organization Name",

        "Phone Number"=>"Phone Number",
        "Password"=>"Password",
        "password"=>"password",
        "Show Password"=>"Show Password",
        "Create"=>"Create"
    );

    $pageChinese = array(
        "Create an Account" => "創建帳戶",
        "Choose Your Role" => "選擇您的角色",
        "Public User" => "公眾用戶",
        "Organization" => "組織",
        "Email address" => "電子郵件地址",

        // 公眾用戶
        "First Name" => "名字",
        "Last Name" => "姓氏",
        "Gender" => "性別",
        "Male" => "男性",
        "Female" => "女性",

        // 組織
        "Organization Name"=>"組織名稱",
        "Phone Number"=>"電話號碼",
        "Password"=>"密碼",
        "password"=>"密碼",
        "Show Password"=>"顯示密碼",
        "Create" =>"創建"  
    );

    $pageLanguage = $pageEnglish;
    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
      $pageLanguage = $pageEnglish;
    }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
      $pageLanguage = $pageChinese;
    }
    


    ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

    <style>
        #password-strength-status, .invalid-feedback {
            padding: 5px 10px;
            border-radius: 4px;
            margin-top: 5px;
            color:#808080;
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

        body {
            background-image: url(assets/img/background.png);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }
    </style>


    <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
    <script type="text/javascript">
        function checkPasswordStrength() {

            if(document.getElementById("pageLanguage").value=="English"){
                var s1 = "Weak (should be at least 6 characters.)</br> Please Rewrite the password !!";
                var s2 = "Strong";
                var s3 ="Medium (should include alphabets, numbers and special characters.)</br> Please Rewrite the password !!"
            }else{
                var s1 = "弱（應至少為6個字符）。</br>請重新輸入密碼！！";
                var s2 = "強";
                var s3 = "中等（應包括字母、數字和特殊字符）。</br>請重新輸入密碼！！";
            }

            var number = /([0-9])/;
            var alphabets = /([a-zA-Z])/;
            var special_characters = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;
            var password = $('#pw').val().trim();
            if (password.length < 6) {
                $('#password-strength-status').removeClass();
                $('#password-strength-status').addClass('weak-password');
                $('#password-strength-status').html(s1);//s1
                $(":submit").attr("disabled", true);
                $(":submit").css("background-color", "#6f7373");

            } else {
                if (password.match(number) && password.match(alphabets) && password.match(special_characters)) {
                    $('#password-strength-status').removeClass();
                    $('#password-strength-status').addClass('strong-password');
                    $('#password-strength-status').html(s2);//s2
                    $(":submit").removeAttr("disabled");
                    $(":submit").css("background-color", "#2596be");
                } else {
                    $('#password-strength-status').removeClass();
                    $('#password-strength-status').addClass('medium-password');
                    $('#password-strength-status').html(s3);//s3
                    $(":submit").attr("disabled", true);
                    $(":submit").css("background-color", "#6f7373");
                }
            }
        }

        function myFunction() {
            var x = document.getElementById("pw");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#organization_info").hide();
            $("#organization").click(function () {
                $("#organization_info").show();
                $("#firstName_info").hide();
                $("#lastName_info").hide();
                $("#gender_info").hide();

                $("#organization_name").attr('required', 'required');
                $("#first_name").removeAttr('required', 'required');
                $("#last_name").removeAttr('required', 'required');
            });
            $("#public_user").click(function () {
                $("#organization_info").hide();
                $("#firstName_info").show();
                $("#lastName_info").show();
                $("#gender_info").show();

                $("#organization_name").removeAttr('required', 'required');
                $("#first_name").attr('required', 'required');
                $("#last_name").attr('required', 'required');
            });
        });
    </script>

    <title>Wepark</title>
</head>

<body>
    <input type="hidden" id="pageLanguage" value="<?php echo $_SESSION['Language'];?>"/>
    <div class="container">
        <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-6 d-flex flex-column align-items-center justify-content-center">
                        <div class="d-flex justify-content-center py-4">
                            <a href="index.php" class="logo d-flex align-items-center w-auto">
                                <img src="assets/img/logo.svg" alt="">
                                <span class="d-none d-lg-block">WePark</span>
                            </a>
                        </div><!-- End Logo -->
                        <div class="card mb-3" style="border-radius: 30px;">
                            <div class="card-body">

                                <div class="pt-4 pb-2">
                                    <h5 class="card-title text-center pb-0 fs-4"><?php echo $pageLanguage['Create an Account'];?></h5>
                                </div>


                                <form class="row g-3 needs-validation" method="POST" action="function/addUser.php">

                                    <div class="col-12">
                                        <label for="first_name" class="form-label"><?php echo $pageLanguage['Choose Your Role'];?></label>
                                        <div class="input-group has-validation">
                                            <label>
                                                <input type="radio" name="role" id="public_user" value="public_user" checked="checked"><?php echo $pageLanguage['Public User'];?> &nbsp &nbsp
                                            </label>
                                            <label>
                                                <input type="radio" name="role" id="organization" value="organization"> <?php echo $pageLanguage['Organization'];?>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label for="email" class="form-label"><?php echo $pageLanguage['Email address'];?></label>
                                        <div class="input-group has-validation">
                                            <input type="email" class="form-control" id="email" name="email" required="">
                                            <div class="invalid-feedback"><?php echo $pageLanguage['Please enter your email.'];?></div>
                                        </div>
                                    </div>

                                    <div class="col-12" id="firstName_info">
                                        <label for="first_name" class="form-label"><?php echo $pageLanguage['First Name'];?></label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" required="">
                                        <div class="invalid-feedback"><?php echo $pageLanguage['Please enter your password!'];?></div>
                                    </div>

                                    <div class="col-12" id="lastName_info">
                                        <label for="last_name" class="form-label"><?php echo $pageLanguage['Last Name'];?></label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" required="">
                                        <div class="invalid-feedback"><?php echo $pageLanguage['Please enter your password!'];?></div>
                                    </div>

                                    <div class="col-12" id="gender_info">
                                        <label for="gender" class="form-label"><?php echo $pageLanguage['Gender'];?></label>
                                        <div>
                                            <label>
                                                <input type="radio" name="gender" id="male" value="male" checked="checked"> <?php echo $pageLanguage['Male'];?> &nbsp &nbsp
                                            </label>
                                            <label>
                                                <input type="radio" name="gender" id="female" value="female"><?php echo $pageLanguage['Female'];?>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12" id="organization_info">
                                        <label for="orga" class="form-label"><?php echo $pageLanguage['Organization Name'];?></label>
                                        <input type="text" class="form-control" id="organization_name" name="organization_name">
                                    </div>

                                    <div class="col-12">
                                        <label for="phone" class="form-label"><?php echo $pageLanguage['Phone Number'];?></label>
                                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="12345678" pattern="[0-9]{8}" required>
                                    </div>

                                    <div class="col-12">
                                        <label for="password" class="form-label"><?php echo $pageLanguage['Password']?></label>
                                        <input type="password" name="pw" id="pw" class="form-control full-width" placeholder="<?php echo $pageLanguage['password'];?>" onkeyup="checkPasswordStrength();" required />
                                        <div class="text-right mt-2">
                                            <input type="checkbox" onclick="myFunction()" class="text-center"><?php echo $pageLanguage['Show Password'];?>
                                        </div>
                                        <div id="password-strength-status"></div>
                                    </div>

                                    <div class="col-12">
                                        <button class="btn btn-primary w-100" type="submit" disabled style="background-color:#6f7373"><?php echo $pageLanguage['Create'];?></button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.getElementById("email").addEventListener("change", function () {
                fetch("./function/check_email.php?email=" + this.value)
                    .then(res => res.json())
                    .then((data) => {
                        var email_feedback = document.getElementById("email_feedback")
                        email_feedback.textContent = data.message;
                        email_feedback.style.display = "block"
                        if (data.isUsed === true) {
                            email_feedback.style.backgroundColor="#FBE1E1"
                        } else {
                            email_feedback.style.backgroundColor="#D5F9D5"
                            email_feedback.classList.remove("valid")
                            email_feedback.classList.add("invalid")
                        }
                    })
            })
        })



    </script>
</body>

</html>
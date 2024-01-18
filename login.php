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
    "Login to Your Account"=>"Login to Your Account",
    "Enter your email & password to login"=>"Enter your email & password to login",
    "Email address"=>"Email address",
    "Password"=>"Password",
    "Remember me"=>"Remember me",
    "Login"=>"Login",
    "Don't have account?"=>"Don't have account?",
    "Create an account"=>"Create an account",
    "Forgot Password?"=>"Forgot Password?",
    "Reset Password"=>"Reset Password",

    "Please enter your email."=>"Please enter your email."
  );

  $pageChinese = array(
    "Login to Your Account" => "登錄到您的帳戶",
    "Enter your email & password to login" => "輸入電子郵件和密碼進行登錄",
    "Email address" => "電子郵件地址",
    "Password" => "密碼",
    "Remember me" => "記住我",
    "Login" => "登錄",
    "Don't have account?" => "沒有帳戶？",
    "Create an account" => "創建一個帳戶",
    "Forgot Password?" => "忘記密碼？",
    "Reset Password" => "重設密碼",

    "Please enter your email."=>"輸入電子郵件",
    "Please enter your password!"=>"請輸入密碼!"
  );
  $pageLanguage = $pageEnglish;
  if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
      $pageLanguage = $pageEnglish;
  }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
      $pageLanguage = $pageChinese;
  }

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
  </style>

  <title>Wepark</title>
</head>

<body>
  <!-- Login Form -->
  <div class="container">
    <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
            <div class="d-flex justify-content-center py-4">
              <a href="index.php" class="logo d-flex align-items-center w-auto">
                <img src="assets/img/logo.svg" alt="">
                <span class="d-none d-lg-block">WePark</span>
              </a>
            </div><!-- End Logo -->
            <div class="card mb-3" style="border-radius: 30px;">
              <div class="card-body">
                <div class="pt-4 pb-2">
                  <h5 class="card-title text-center pb-0 fs-4"><?php echo $pageLanguage['Login to Your Account'];?></h5>
                  <p class="text-center small"><?php echo $pageLanguage['Enter your email & password to login'];?></p>
                </div>
                <form class="row g-3 needs-validation" method="POST" action="function/login.php">
                  <div class="col-12">
                    <label for="email" class="form-label"><?php echo $pageLanguage['Email address'];?></label>
                    <div class="input-group has-validation">
                      <input type="email" name="email" class="form-control" id="email" required="">
                      <div class="invalid-feedback"><?php echo $pageLanguage['Please enter your email.'];?></div>
                    </div>
                  </div>
                  <div class="col-12">
                    <label for="password" class="form-label"><?php echo $pageLanguage['Password'];?></label>
                    <input type="password" class="form-control" id="pwd" name="pwd" required="">
                    <div class="invalid-feedback"><?php echo $pageLanguage['Please enter your password!'];?></div>
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="remember" value="lsRememberMe" id="rememberMe">
                      <label class="form-check-label" for="rememberMe"><?php echo $pageLanguage['Remember me'];?></label>
                    </div>
                  </div>
                  <div class="col-12">
                    <button class="btn btn-primary w-100" type="submit"><?php echo $pageLanguage['Login'];?></button>
                  </div>
                  <div class="col-12">
                    <p class="small mb-0"><?php echo $pageLanguage["Don't have account?"];?> <a href="createAccount.php"><?php echo $pageLanguage['Create an account'];?></a></p>
                    <p class="small mb-0"><?php echo $pageLanguage['Forgot Password?'];?> <a href="forgotPassword.php"><?php echo $pageLanguage['Reset Password'];?></a></p>
                  </div>
                </form>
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
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>

  <?php
  include 'non-function/library_css.php';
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

     /* For screens with a maximum width of 1599px */
     @media only screen and (max-width: 1040px) {
      #fix_tag {
        width: 100%;
      }
    }

    /* For screens with a minimum width of 1600px */
    @media only screen and (min-width: 1041px) {
      #fix_tag {
        width: auto;
      }
    }
    
  </style>


</head>


<body>

  <?php
  include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';
  ?>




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

  <!-- get record in database -->
  <?php
  $type = $_SESSION['type'];
  $email = $_SESSION['email'];
  //echo "<script>alert('$email')</script>";

  if ($type == "public_user") {
    $sql = "SELECT * FROM `public_user` where email='$email';";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $firstName = $rc['first_name'];
    //echo "<script>alert('$firstName')</script>";
    $lastName = $rc['last_name'];
    $phone = $rc['phone'];
  } else {
    $sql = "SELECT * FROM `organization` where email='$email';";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $name = $rc['name'];
    $phone = $rc['phone'];
  }

  $sql = "SELECT * FROM `user` where email='$email';";
  $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
  $rc = mysqli_fetch_assoc($rs);
  $password = $rc['password'];

  //mysqli_close($conn);
  ?>

  <!-- Content -->
  <main id="main" class="main">
    <div  style="max-width: 1500px;margin: 0 auto;">
    <h4 class="border-bottom border-gray pb-2 mb-0">User Profile</h4><br>
    <section class="section profile">

      <div class="row">

        <div class="col-xl-4">
          <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
              
              <form action="function/uploadIcon.php" method="POST" enctype="multipart/form-data">

                  <!--<input type="image" src="assets/img/icon.png" alt="Profile" class="rounded-circle" width="125px" id="icon">-->
                  <?php
                    $email = $_SESSION['email'];
                    $sql ="SELECT iconPath FROM `user` WHERE email='$email' ";
                    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                    while ($rc = mysqli_fetch_assoc($rs)) {
                      $path = $rc['iconPath']==null?"assets/img/icon.png":$rc['iconPath'];
                    }
                    //<img src="assets/img/icon.png" alt="Profile" class="rounded-circle" width="125px" id="icon">
                    echo '
                      <div id="coverImage" class = "coverImage">
                        <img src="'.$path.'" alt="Profile" class="rounded-circle" width="125px" height="125px" id="icon">                      
                        <img src="assets/img/edit.png" alt="Profile" class="rounded-circle imtip" width="125px" height="125px" id="cover" style="display: none;">
                      </div>
                    ';
                    mysqli_close($conn);
                  ?>
                  <input type="file" id="iconFile" name="iconFile" style="display:none ;" accept=".JPG, .JPEG, .PNG , .GIF"  />
        
              </form>
              <script>
                $("#cover").click(function() {
                  $("#iconFile").click();
                });
                document.getElementById('iconFile').addEventListener('change', function(e) {
                  if (e.target.files[0]) {
                    //document.body.append('You selected ' + e.target.files[0].name); 
                    this.form.submit();
                  }
                });
                $("#icon").mouseover(function(){
                  $("#cover").fadeIn();
                });
                $("#cover").mouseout(function(){
                  $("#cover").fadeOut();
                });
              </script>
              
              <h2>
                <?php
                if ($type == "public_user") {
                  echo $firstName . " " . $lastName;
                } else {
                  echo $name;
                }
                ?>
              </h2>
              <h3><?php echo $type ?></h3>
            </div>
          </div>
        </div>

        <div class="col-xl-8">
          <div class="card">
            <div class="card-body pt-3">

              <ul class="nav nav-tabs nav-tabs-bordered" >
                <li class="nav-item" id="fix_tag">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview" id="fix_tag">Account Settings</button>
                </li>
                <li class="nav-item" id="fix_tag">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password" id="fix_tag">Change Password</button>
                </li>
                <li class="nav-item"  id="fix_tag">
                  <?php
                  if ($type == "public_user") {
                    echo  '<button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit" id="fix_tag">Add Child</button>';
                  }
                  ?>
                </li>
              </ul>

              <!-- Account Setting -->
                </br><div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <form action="function/updateProfile.php" method="POST">

                    <div class="row mb-4">

                      <?php
                      if ($type == "public_user") {
                        echo '<div class="col-md-6">';
                        echo '<label>First name</label>';
                        echo '<input type="text" class="form-control" id="firstName" name="firstName" placeholder="" value="';
                        echo $firstName;
                        echo '" required>';
                        echo '</div>';

                        echo '<div class="col-md-6">';
                        echo '<label>Last name</label>';
                        echo '<input type="text" class="form-control" id="lastName" name="lastName" placeholder="" value="';
                        echo $lastName;
                        echo '" required>';
                        echo '</div>';
                      } else {
                        echo '<div class="col">';
                        echo '<label>Organization Name</label>';
                        echo '<input type="text" class="form-control" id="organization" name="organization" placeholder="" value="';
                        echo $name;
                        echo '" required>';
                        echo '</div>';
                      }
                      ?>
                    </div>

                    <div class="row mb-5">
                      <div class="col-md-6">
                        <label>Email Address</label>
                        <input type="text" class="form-control" id="email" placeholder="" value="<?php echo $email ?>" readonly="readonly">
                      </div>
                      <div class="col-md-6">
                        <label>Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="12345678" pattern="[0-9]{8}" value="<?php echo $phone ?>" required>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary" onclick="chkForm()">Save Change</button>
                    </div>

                  </form>

                </div>

                <!-- End Account Setting -->

                <!-- Add Child -->
                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                  <h5 class="card-title">Add Childs</h5>
                  <div class="form-group mb-5">
                    <select multiple class="form-control" id="exampleFormControlSelect2">
                      <?php
                      include "function/conn.php";
                      session_start();
                      $email = $_SESSION['email'];
                      $sql = "SELECT * FROM `children` WHERE email='$email'";
                      $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                      while ($rc = mysqli_fetch_assoc($rs)) {
                        $children = $rc['firstName'];
                        $children_id = $rc['id'];
                        //echo "<script>alert('$children');</script>";
                        echo "<option disabled='disabled' value='$children_id'>$children</option>";
                      }
                      ?>
                    </select>
                  </div>
                  <div class="text-center">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#verticalycentered">
                      Add Child
                    </button>
                  </div>

                  <div class="modal fade" id="verticalycentered" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Add New Child</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="function/addChild.php" method="POST">
                            <div class="modal-body">

                              <div class="form-group mb-3">
                                <label>First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" required>
                              </div>

                              <div class="form-group mb-3">
                                <label>Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" required>
                              </div>

                              <div class="form-group mb-3">
                                <label>Age</label>
                                <input type="number" class="form-control" id="age" name="age" placeholder="Age" min="2" required>
                              </div>

                              <div class="form-group mb-3">
                                <label>Gender : </label>
                                <div>
                                  <label>
                                    <input type="radio" name="gender" id="male" value="male" required> Male
                                    &nbsp &nbsp
                                  </label>
                                  <label>
                                    <input type="radio" name="gender" id="female" value="female" required> Female
                                  </label>
                                </div>
                              </div>

                              <div class="form-group">
                                <label for="specialNeed">Special Need</label>
                                <textarea id="specialNeed" class="form-control" name="specialNeed" cols="40" rows="5"></textarea>
                              </div>

                            </div>

                        </div>
                        <div class="modal-footer">
                          <button class="btn btn-primary" type="submit">Add New Child</button>
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Change Password -->
                <div class="tab-pane fade pt-3" id="profile-change-password">
                  <!-- Change Password Form -->
                  <form action="function/changePassword.php" method="POST">

                    <div class="row mb-4">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Password</label>
                          <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Password" onkeyup="checkPasswordStrength();" required>
                          <div id="password-strength-status"></div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Confirm Password</label>
                          <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                          <div id="password-strength-status"></div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col">
                        <div class="text-center">
                          <button type="submit" class="btn btn-primary" onclick="chkForm()">Save Change</button>
                        </div>
                      </div>

                    </div>

                  </form><!-- End Change Password Form -->

                </div>

                <!-- End Change Password -->
              </div>
            </div>
          </div>
        </div>


      </div>
    </section>
                    </div>
  </main>
  <!-- End Content -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <?php
  include "non-function/library_js.php"
  ?>

<style type="text/css">
  .coverImage {
      position: relative;
    }
  .imtip {
    position: absolute;
    bottom: 0;
    right: 0;
    opacity: 75%;
  }
</style>

</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>
  <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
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

  //session_start();
  $pageEnglish = array(

    //account settings
    "User Profile"=>"User Profile",
    "public_user"=>"public_user",
    "Account Settings"=>"Account Settings",
    "First name"=>"First name",
    "Last name"=>"Last name",
    "Email Address"=>"Email Address",
    "Phone"=>"Phone",
    "Save Change"=>"Save Change",
    "organization"=>"Organization",

    //Change password
    "Change Password"=>"Change Password",
    "Password"=>"Password",
    "Confirm Password" =>"Confirm Password",

    //add child
    "Add Child" =>"Add Child",
    "Add Childs"=>"Add Childs",
    "Add New Child"=>"Add New Child",
    "First Name"=>"First Name",
    "Last Name"=>"Last Name",
    "Age"=>"Age",
    "Gender"=>"Gender",
    "Male"=>"Male",
    "Female"=>"Female",
    "male"=>"male",
    "female"=>"female",
    "Special Need"=>"Special Need",
    "Close"=>"Close",

    //modify children
    "Modify Children"=>"Modify Children Detail",
    "Name" =>"Name",
    "Modify" => "Modify"
  );

  $pageChinese = array(
     //account settings
    "User Profile" => "用戶資料",
    "public_user" => "公眾用戶",
    "Account Settings" => "帳戶設置",
    "First name" => "名字",
    "Last name" => "姓氏",
    "Email Address" => "電子郵件地址",
    "Phone" => "電話",
    "Save Change" => "保存更改",
   
    //Change password
    "Change Password"=>"更改密碼",
    "Password"=>"密碼",
    "Confirm Password" =>"確認密碼",

    //add child
    "Add New Child"=>"新增兒童",
    "Add Child" =>"新增兒童",
    "Add Childs" =>"新增兒童",
    "First Name" =>"名字",
    "Last Name" =>"姓氏",
    "Age" =>"年齡",
    "Gender" => "性別",
    "Male" => "男性",
    "Female" => "女性",
    "male"=>"男性",
    "female"=>"女性",
    "Special Need" => "特殊需求",
    "Close" => "關閉",
    //modify children
    "Modify Children"=>"更改兒童信息",
    "Name" =>"名字",
    "Modify" => "更改"
  );

  $pageLanguage = $pageChinese;
    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
        $pageLanguage = $pageEnglish;
    }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
        $pageLanguage = $pageChinese;
    }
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
    <h4 class="border-bottom border-gray pb-2 mb-0"><?php echo $pageLanguage['User Profile'];?></h4><br>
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
              <h3><?php echo $pageLanguage[$type]; ?></h3>
            </div>
          </div>
        </div>

        <div class="col-xl-8">
          <div class="card">
            <div class="card-body pt-3">

              <ul class="nav nav-tabs nav-tabs-bordered" >
                <li class="nav-item" id="fix_tag">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview" id="fix_tag"  onclick="setCookieFromNavLink(this)"><?php echo $pageLanguage['Account Settings'];?></button>
                </li>
                <li class="nav-item" id="fix_tag">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password" id="fix_tag"  onclick="setCookieFromNavLink(this)"><?php echo $pageLanguage['Change Password'];?></button>
                </li>
                <li class="nav-item"  id="fix_tag">
                  <?php
                  if ($type == "public_user") {
                    echo '<button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit" id="fix_tag"  onclick="setCookieFromNavLink(this)">' . $pageLanguage['Add Child'] . '</button>';
                  }
                  ?>
                </li>
              </ul>
              <script>
                 document.addEventListener('DOMContentLoaded', function() {
                  console.log('DOMContentLoaded event triggered');
                  var targetId = getCookie('tabBar');
                  if (targetId) {
                    var button = document.querySelector('[data-bs-target="' + targetId + '"]');
                    if (button) {
                      button.click();
                    }
                  }
                });
                function getCookie(name) {
                  var nameEQ = name + "=";
                  var ca = document.cookie.split(';');
                  for (var i = 0; i < ca.length; i++) {
                    var c = ca[i];
                    while (c.charAt(0) == ' ') c = c.substring(1, c.length);
                    if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
                  }
                  return null;
                }

                  function setCookieFromNavLink(navLink) {
                    var targetId = navLink.getAttribute('data-bs-target');
                    document.cookie = 'tabBar=' + targetId + '; expires=' + new Date(new Date().getTime() + 24 * 60 * 60 * 1000).toUTCString() + '; path=/';

                    console.log('Cookie set with name: tabBar, value:', targetId);
                  }

              </script>
              <!-- Account Setting -->
                </br><div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <form action="function/updateProfile.php" method="POST">

                    <div class="row mb-4">

                      <?php
                      if ($type == "public_user") {
                        echo '<div class="col-md-6">';
                        echo "<label>{$pageLanguage['First name']}</label>";
                        echo '<input type="text" class="form-control" id="firstName" name="firstName" placeholder="" value="';
                        echo $firstName;
                        echo '" required>';
                        echo '</div>';

                        echo '<div class="col-md-6">';
                        echo "<label>{$pageLanguage['Last name']}</label>";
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
                        <label><?php echo $pageLanguage['Email Address'];?></label>
                        <input type="text" class="form-control" id="email" placeholder="" value="<?php echo $email ?>" readonly="readonly">
                      </div>
                      <div class="col-md-6">
                        <label><?php echo $pageLanguage['Phone'];?></label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="12345678" pattern="[0-9]{8}" value="<?php echo $phone ?>" required>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" class="btn btn-primary" onclick="chkForm()"><?php echo $pageLanguage['Save Change'];?></button>
                    </div>

                  </form>

                </div>

                <!-- End Account Setting -->
                <script>
                   $(document).ready(function() {
                    $(".modify").click(function() {
                          //console.log($(this).attr('name'));          
                          newsId = $(this).val();
                          $.ajax({
                              url: "./function/getEditChildrenDetail.php?childrenId=" + newsId,
                              method: "GET",
                              dataType: "json",
                              success: function(res) {
                                  console.log(res);
                                  $('input').val("");
                                  $('#first_name2').val(res[0].firstName);
                                  $('#last_name2').val(res[0].lastName);
                                  $('#age2').val(res[0].age);
                                  //$('#male').val(res[0].display_order);
                                  $('#gender2').val(res[0].gender);
                                  //res[0].gender=="male"? $("#male2").prop("checked", true): $("#female2").prop("checked", true);;
                                  $('#specialNeed2').val(res[0].specialNeed);
                                  $('#childrenID').val(res[0].id);

                              },
                              error: function(err) {
                                  console.log(err);
                              },
                          });
                      });
                   });
                </script>
                <!-- Add Child and modify -->
                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                  <h5 class="card-title"><?php echo $pageLanguage['Add Childs'];?></h5>
                  <div class="form-group mb-5">
                  <div style="text-align: right;">
                    <button type="button" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#verticalycentered">
                    <?php echo $pageLanguage['Add Child'];?>
                    </button>
                  </div>
                  <table class='table'>
                    <tr>
                      <th><?php echo $pageLanguage['Name'];?></th>
                      <th><?php echo $pageLanguage['Age'];?></th>
                      <th><?php echo $pageLanguage['Gender'];?></th>
                      <th><?php echo $pageLanguage['Special Need'];?></th>
                      <th><?php echo $pageLanguage['Modify'];?></th>
                    </tr>
                      <?php
                      include "function/conn.php";
                     
                      $email = $_SESSION['email'];
                      $sql = "SELECT * FROM `children` WHERE email='$email' ORDER BY creationTime DESC";
                      $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                      while ($rc = mysqli_fetch_assoc($rs)) {
                        echo "<tr><td>$rc[lastName] $rc[firstName]</td>
                              <td>$rc[age]</td>
                              <td>{$pageLanguage[$rc['gender']]}</td>
                              <td>$rc[specialNeed]</td>";
                        echo "<td><button type='button' value=$rc[id] class='modify btn btn-primary' data-bs-toggle='modal' data-bs-target='#modifyChildren'>$pageLanguage[Modify]</button></td>
                        </tr>";
                    }
                    
                      ?>
                    </table>
                  </div>

                  <!--Modify Children-->
                  <div class="modal fade" id="modifyChildren" tabindex="-1">
                  <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title"><?php echo $pageLanguage['Modify Children'];?></h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <div class="modal-body">
                          <form action="./function/handleUpdateChild.php" method="POST">
                          <input type="hidden" id="childrenID" name="childrenID"/>
                            <div class="modal-body">

                              <div class="form-group mb-3">
                                <label><?php echo $pageLanguage['First Name'];?></label>
                                <input type="text" class="form-control" id="first_name2" name="first_name" placeholder="<?php echo $pageLanguage['First Name'];?>" required>
                              </div>

                              <div class="form-group mb-3">
                                <label><?php echo $pageLanguage['Last Name'];?></label>
                                <input type="text" class="form-control" id="last_name2" name="last_name" placeholder="<?php echo $pageLanguage['Last Name'];?>" required>
                              </div>

                              <div class="form-group mb-3">
                                <label><?php echo $pageLanguage['Age'];?></label>
                                <input type="number" class="form-control" id="age2" name="age" placeholder="<?php echo $pageLanguage['Age'];?>" min="2" required>
                              </div>

                              <div class="form-group mb-3">
                                <label><?php echo $pageLanguage['Gender'];?> </label>
                                <div>
                                <select class="form-select" style="width:150px;"name="gender" id="gender2">
                                    <option value="male"><?php echo $pageLanguage['Male'];?></option>
                                    <option value="female"><?php echo $pageLanguage['Female'];?></option>
                                </select>
                                </div>
                              </div>

                              <div class="form-group">
                                <label for="specialNeed"><?php echo $pageLanguage['Special Need'];?></label>
                                <textarea id="specialNeed2" class="form-control" name="specialNeed" cols="40" rows="5"></textarea>
                              </div>

                            </div>

                        </div>
                        <div class="modal-footer">
                          <button class="btn btn-primary" type="submit"><?php echo $pageLanguage['Modify Children'];?></button>
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $pageLanguage['Close'];?></button>
                        </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
                  

                  <div class="modal fade" id="verticalycentered" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title"><?php echo $pageLanguage['Add New Child'];?></h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="function/addChild.php" method="POST">
                            <div class="modal-body">

                              <div class="form-group mb-3">
                                <label><?php echo $pageLanguage['First Name'];?></label>
                                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="<?php echo $pageLanguage['First Name'];?>" required>
                              </div>

                              <div class="form-group mb-3">
                                <label><?php echo $pageLanguage['Last Name'];?></label>
                                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="<?php echo $pageLanguage['Last Name'];?>" required>
                              </div>

                              <div class="form-group mb-3">
                                <label><?php echo $pageLanguage['Age'];?></label>
                                <input type="number" class="form-control" id="age" name="age" placeholder="<?php echo $pageLanguage['Age'];?>" min="2" required>
                              </div>

                              <div class="form-group mb-3">
                                <label><?php echo $pageLanguage['Gender'];?> </label>
                                <div>
                                <select class="form-select" style="width:150px;"name="gender" id="gender2">
                                    <option value="male"><?php echo $pageLanguage['Male'];?></option>
                                    <option value="female"><?php echo $pageLanguage['Female'];?></option>
                                </select>

                                </div>
                              </div>

                              <div class="form-group">
                                <label for="specialNeed"><?php echo $pageLanguage['Special Need'];?></label>
                                <textarea id="specialNeed" class="form-control" name="specialNeed" cols="40" rows="5"></textarea>
                              </div>

                            </div>

                        </div>
                        <div class="modal-footer">
                          <button class="btn btn-primary" type="submit"><?php echo $pageLanguage['Add New Child'];?></button>
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $pageLanguage['Close'];?></button>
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
                          <label><?php echo $pageLanguage['Password'];?></label>
                          <input type="password" class="form-control" id="new_password" name="new_password" placeholder="<?php echo $pageLanguage['Password'];?>" onkeyup="checkPasswordStrength();" required>
                          <div id="password-strength-status"></div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="form-group">
                          <label><?php echo $pageLanguage['Confirm Password'];?></label>
                          <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="<?php echo $pageLanguage['Confirm Password'];?>" required>
                          <div id="password-strength-status"></div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col">
                        <div class="text-center">
                          <button type="submit" class="btn btn-primary" onclick="chkForm()"><?php echo $pageLanguage['Save Change'];?></button>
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

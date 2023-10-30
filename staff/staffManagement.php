<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>

  <?php
  include "non-function/library_css.php";
  ?>

</head>

<body>

  <?php
  include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';
  ?>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1 style="max-width: 1500px;margin: 0 auto;">Staff Management</h1>
    </div><!-- End Page Title -->

    <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body">
        <h5 class="card-title">Staff</h5>

        <section class="section dashboard">
          <div class="row">

            <div class="col">
              <button type="button" class="btn btn-secondary" data-bs-toggle='modal' data-bs-target='#addStaff'><i class="bi bi-plus-lg"></i> Add</button><br><br>
            </div>
          </div>

          <div class="row">
            <div class="col">
              <?php

              $count_sql = "SELECT COUNT(staffID) as c FROM staff";
              $result = mysqli_query($conn, $count_sql);
              $data = mysqli_fetch_assoc($result);
              //得到總的使用者數
              $count = $data['c'];
              $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

              //每頁顯示數
              $num = 8;
              //得到總頁數
              $total = ceil($count / $num);
              if ($page <= 1) {
                $page = 1;
              }
              if ($page >= $total) {
                $page = $total;
              }
              $offset = ($page - 1) * $num;

              $sql = "SELECT * FROM staff WHERE IsDeleted = 'F'";
              $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));


              $tableStr = " 
              <div class='table-responsive'><table class='table'>
                <thead class='thead-dark'>
                  <tr>
                    <th scope='col'>#</th>
                    <th scope='col'>StaffID</th>
                    <th scope='col'>Email</th>
                    <th scope='col'>First Name</th>
                    <th scope='col'>Last Name</th>
                    <th scope='col'>Phone</th>
                    <th scope='col'>Age</th>
                    <th scope='col'>Gender</th>
                    <th scope='col'>Modify</th>
                    <th scope='col'></th>
                  </tr>
                </thead>
                <tbody id='myTable'>
                  ";

              $rowNum = ($page - 1) * 8;
              while ($rc = mysqli_fetch_assoc($rs)) {
                $path = $rc['staffID'];
                $rowNum += 1;
                $disabled = "";
                if ($path == "") {
                  $disabled = "disabled";
                }
                $staffID = $rc['staffID'];
                $rowNum = $rowNum;
                //$date = date_format($rc['start'], "Y/m/d");
                $email = $rc['email'];
                $firstName = $rc['firstName'];
                $lastName = $rc['lastName'];
                $phone = $rc['phone'];
                $age = $rc['age'];
                $gender = $rc['gender'];
                $tableStr = $tableStr . "
                <tr>
                  <th scope='row'>$rowNum</th>
                  <td>$staffID</td>
                  <td>$email</td>
                  <td>$firstName</td>
                  <td>$lastName</td>
                  <td>$phone</td>
                  <td>$age</td>
                  <td>$gender</td>
                  <th>
                    <button type='button' id='modify_staff' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#modifyStaff' name='$rc[staffID]' $disabled><i class='bi bi-pencil-square'></i></button>
                  </th>
                  <th>
                    <button type='button' id='delete_staff' class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#deleteStaff' name='$rc[staffID]' $disabled><i class='bi bi-x-lg'></i></button>
                  </th>
                </tr>
                ";
              }

              $tableStr = $tableStr . "
                  </tbody>
                </table></div>";
              echo $tableStr;
              echo '<center><tr><td colspan="5"><a href="staffManagement.php?page=1" class="btn btn-primary"><i class="bi bi-chevron-bar-left"></i></a>  <a href="staffManagement.php?page=' . ($page - 1) . '" class="btn btn-primary"><i class="bi bi-chevron-left"></i></a>   <a href="staffManagement.php?page=' . ($page + 1) . '" class="btn btn-primary"><i class="bi bi-chevron-right"></i></a>  <a href="staffManagement.php?page=' . $total . '" class="btn btn-primary"><i class="bi bi-chevron-bar-right"></i></a></td></tr></center>';
              echo  "<center>Current Page: $page   Total Pages: $total<center>";
              ?>
            </div>
          </div>

        </section>
      </div>
    </div>
  </main>

  <!--Modify Staff-->
  <div class="modal fade" id="modifyStaff" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="title">Modify Staff</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="function/editStaff.php" method="POST">
            <div class="row">
              <div class="col">
                <label for="edit_staffID">StaffID</label><br />
                <input type="text" id="edit_staffID" name="edit_staffID" class="form-control" disabled /><br />
                <input type="text" id="staffID" name="staffID" class="form-control" hidden />
              </div>
              <div class="col">
                <label for="edit_staffEmail">Email</label>
                <input type="text" id="edit_staffEmail" name="edit_staffEmail" class="form-control" disabled /><br />
                <input type="text" id="staffEmail" name="staffEmail" class="form-control" hidden />
              </div>
            </div>

            <div class="row">
              <div class="col">
                <label for="edit_staffFirstName">First Name</label>
                <input type="text" id="edit_staffFirstName" name="edit_staffFirstName" class="form-control" required /><br />
              </div>
              <div class="col">
                <label for="edit_staffLastName">Last Name</label>
                <input type="text" id="edit_staffLastName" name="edit_staffLastName" class="form-control" required /><br />
              </div>
            </div>

            <div class="row">
              <div class="col">
                <label for="edit_staffPhone">Phone</label>
                <input type="text" id="edit_staffPhone" name="edit_staffPhone" class="form-control" required /><br />
              </div>
              <div class="col">
                <label for="edit_staffGender">Gender</label><br />
                <input type="radio" id="edit_staffGender1" name="edit_staffGender" value="Male" /> Male<br />
                <input type="radio" id="edit_staffGender2" name="edit_staffGender" value="Female" /> Female<br />
              </div>
            </div>

            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" id="submit">Confirm</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>


  <!--Add Staff-->
  <div class="modal fade" id="addStaff" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="title">Add Staff</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="function/addStaff.php" method="POST">
            <div class="row">
              <div class="col">
                <label for="add_FirstName">First Name</label>
                <input type="text" id="add_FirstName" name="add_firstName" class="form-control" required /><br />
              </div>
              <div class="col">
                <label for="add_LastName">Last Name</label>
                <input type="text" id="add_LastName" name="add_lastName" class="form-control" required /><br />
              </div>
            </div>

            <div class="row">
              <div class="col">
                <label for="add_email">Email</label>
                <input type="text" id="add_email" name="add_email" class="form-control" required /><br />
              </div>
              <div class="col">
                <label for="add_phone">Phone</label>
                <input type="text" id="add_phone" name="add_phone" class="form-control" required /><br />
              </div>
            </div>

            <div class="row">
              <div class="col">
                <label for="add_age">Age</label>
                <input type="text" id="add_age" name="add_age" class="form-control" required /><br />
              </div>
              <div class="col">
                <label for="add_gender">Gender</label><br />
                <input type="radio" id="add_gender" name="add_gender" value="Male" required /> Male<br />
                <input type="radio" id="add_gender" name="add_gender" value="Female" /> Female<br />
              </div>
            </div>

            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" id="submit">Add</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- End Content -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script>
    $("button#modify_staff").click(function() {
      staffID = $(this).attr("name");

      $.ajax({
        url: "./function/getStaff.php?staffID=" + staffID,
        method: "GET",
        dataType: "json",
        success: function(res) {
          console.log(res);
          $('input#edit_staffID').val(res[0].staffID);
          $('input#staffID').val(res[0].staffID);
          $('input#edit_staffFirstName').val(res[0].firstName);
          $('input#edit_staffLastName').val(res[0].lastName);
          $('input#edit_staffEmail').val(res[0].email);
          $('input#staffEmail').val(res[0].email);
          $('input#edit_staffPhone').val(res[0].phone);

          console.log(res[0].gender);

          if (res[0].gender == "Male") {
            //$('input#edit_userGender1').attr('checked', true);
            //$('input#edit_userGender2').attr('checked', false);
            $('input#edit_staffGender1')[0].checked = true;
            //$('input[name="edit_userGender"]').val("Male");

          } else {
            /* $('input#edit_userGender1').attr('checked', false);
              $('input#edit_userGender2').attr('checked', true);*/
            $('input#edit_staffGender2')[0].checked = true;
            // $('input[name="edit_userGender"]').val("Female");            
          }
          console.log($('input[name="edit_staffGender"]').val());

        },
        error: function(err) {

        },
      });

    });

    $("button#delete_staff").click(function() {
      console.log($(this).attr('name'));
      let text = "Are you sure to delete this staff?";
      if (confirm(text) == true) {
        staffID = $(this).attr('name');
        $.ajax({
          url: "./function/deleteStaff.php?staffID=" + staffID,
          method: "GET",
          dataType: "json",
          success: function(res) {},
          error: function(err) {}
        });
        location.reload();
      }
    });
  </script>

  <?php
  include "non-function/library_js.php";
  ?>
</body>

</html>
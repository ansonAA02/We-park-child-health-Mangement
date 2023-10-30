<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>

  <?php
  include "non-function/library_css.php"
  ?>

</head>

<body>

  <?php
  include "function/check_login.php";
  include "non-function/header.php";
  include "non-function/sidebar.php";

  ?>

  <!-- Content -->
  <main id="main" class="main">

    <div class="pagetitle">
      <h1 style="max-width: 1500px;margin: 0 auto;">Organization Management</h1>
    </div><!-- End Page Title -->

    <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body" style="background-color: white;">
        <h5 class="card-title">Organization</h5>
        <section class="section dashboard">

          <div class="row">
            <div class="col">
              <?php

              $count_sql = "SELECT COUNT(email) as c FROM organization";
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

              $sql = "SELECT * FROM organization WHERE IsDeleted = 'F'";
              $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));


              $tableStr = " 
                <div class='table-responsive'><table class='table'>
                  <thead class='thead-dark'>
                    <tr>
                      <th scope='col'>#</th>
                      <th scope='col'>Email</th>
                      <th scope='col'>Name</th>
                      <th scope='col'>Phone</th>
                      <th scope='col'>Number of Children</th>
                      <th scope='col'>Modify</th>
                      <th scope='col'></th>
                    </tr>
                  </thead>
                  <tbody id='myTable'>
                    ";

              $rowNum = ($page - 1) * 8;
              while ($rc = mysqli_fetch_assoc($rs)) {
                $path = $rc['email'];
                $rowNum += 1;
                $disabled = "";
                if ($path == "") {
                  $disabled = "disabled";
                }
                $rowNum = $rowNum;
                $email = $rc['email'];
                $name = $rc['name'];
                $phone = $rc['phone'];
                $childNum = $rc['childrenNum'];
                $tableStr = $tableStr . "
                <tr>
                  <th scope='row'>$rowNum</th>
                  <td>$email</td>
                  <td>$name</td>
                  <td>$phone</td>
                  <td>$childNum</td>
                  <th>
                    <button type='button' id='modify_org' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#modifyOrg' name='$rc[email]' $disabled><i class='bi bi-pencil-square'></i></button>
                  </th>
                  <th>
                    <button type='button' id='delete_org' class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#deleteOrg' name='$rc[email]' $disabled><i class='bi bi-x-lg'></i></button>
                  </th>
                </tr>
                ";
              }

              $tableStr = $tableStr . "
              </tbody>
            </table></div>";
              echo $tableStr;
              echo '<center><tr><td colspan="5"><a href="organizationManagement.php?page=1" class="btn btn-primary"><i class="bi bi-chevron-bar-left"></i></a>  <a href="organizationManagement.php?page=' . ($page - 1) . '" class="btn btn-primary"><i class="bi bi-chevron-left"></i></a>   <a href="organizationManagement.php?page=' . ($page + 1) . '" class="btn btn-primary"><i class="bi bi-chevron-right"></i></a>  <a href="organizationManagement.php?page=' . $total . '" class="btn btn-primary"><i class="bi bi-chevron-bar-right"></i></a></td></tr></center>';
              echo  "<center>Current Page: $page   Total Pages: $total<center>";
              ?>
            </div>
          </div>

      </div>
    </div>
    </section>

    <!--Modify User-->
    <div class="modal fade" id="modifyOrg" role="dialog">
      <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="title">Modify Organization</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form action="function/editOrg.php" method="POST">

              <div class="row">
                <div class="col">
                  <label for="edit_orgEmail">Email</label><br />
                  <input type="text" id="edit_orgEmail" name="edit_orgEmail" class="form-control" disabled /><br />
                  <input type="text" id="edit_Email" name="edit_Email" class="form-control" hidden />
                </div>
                <div class="col">
                  <label for="edit_orgName">Name</label>
                  <input type="text" id="edit_orgName" name="edit_orgName" class="form-control" required /><br />
                </div>
              </div>

              <div class="row">
                <div class="col">
                  <label for="edit_orgPhone">Phone</label>
                  <input type="text" id="edit_orgPhone" name="edit_orgPhone" class="form-control" required /><br />
                </div>
                <div class="col">
                  <label for="edit_childNum">Number of Children</label><br />
                  <input type="text" id="edit_childNum" name="edit_childNum" class="form-control" required /><br />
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

    <!-- End Content -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <script>
      $("button#modify_org").click(function() {
        email = $(this).attr("name");

        $.ajax({
          url: "./function/getOrg.php?email=" + email,
          method: "GET",
          dataType: "json",
          success: function(res) {
            console.log(res);
            $('input#edit_orgEmail').val(res[0].email);
            $('input#edit_Email').val(res[0].email);
            $('input#edit_orgName').val(res[0].name);
            $('input#edit_orgPhone').val(res[0].phone);
            $('input#edit_childNum').val(res[0].childrenNum);
          },
          error: function(err) {

          },
        });

      });

      $("button#delete_org").click(function() {
        console.log($(this).attr('name'));
        let text = "Are you sure to delete this organization?";
        if (confirm(text) == true) {
          email = $(this).attr('name');
          $.ajax({
            url: "./function/delOrg.php?email=" + email,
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
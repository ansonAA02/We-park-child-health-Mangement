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

  //$test = $_SERVER['SCRIPT_NAME'];
  //echo "<script>alert('$test')</script>";
  ?>

  <!-- Content -->
  <main id="main" class="main">

    <div class="pagetitle">
      <h1 style="max-width: 1500px;margin: 0 auto;">OverView</h1>
    </div><!-- End Page Title -->

    <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body" style="background-color: white;">
        <h5 class="card-title">Booking Record</h5>

        <section class="section dashboard">
          <div class="row">

            <div class="col">
              <input class="form-control" id="myInput" type="text" placeholder="Search.."><br>
            </div>

          </div>

          <div class="row">

            <div class="col">

              <!-- Default Table -->
              <?php
              require_once("function/conn.php");

              $email = $_SESSION['email'];

              $count_sql = "SELECT COUNT(bookingId) as c FROM booking WHERE `IsDeleted`='F'";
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
              $offset = $offset < 0 ? 0 : $offset;

              //$email = $_SESSION['email'];
              //$sql = "SELECT * FROM booking , events,public_user WHERE booking.eventId = events.eventId AND booking.email=public_user.email AND booking.email = '$email' AND `booking`.`IsDeleted`='F'";
              //$sql="SELECT p.bookingId, p.email,p.bookingStatus,p.freeback,p.rating,p.receiptPath, events.start,events.end ,c1.phone, c2.phone FROM events ,booking AS p LEFT JOIN organization AS c1 ON p.email=c1.email LEFT JOIN public_user AS c2 ON p.email = c2.email WHERE events.eventId= p.eventId;";
              $sql = "SELECT p.number, p.bookingId, p.email,p.bookingStatus,p.freeback,p.rating,p.receiptPath, events.start,events.end ,c1.phone AS phone1, c2.phone AS phone2 FROM events ,booking AS p LEFT JOIN organization AS c1 ON p.email=c1.email LEFT JOIN public_user AS c2 ON p.email = c2.email WHERE events.eventId= p.eventId AND events.isCancel='F' ORDER BY p.bookingId DESC limit $offset , $num";
              $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));

              //$rc = mysqli_fetch_assoc($rs);  
              $tableStr = "
              <div class='table-responsive'><table class='table'>
          <thead class='thead-dark'>
              <tr>
                  <th scope='col'>#</th>
                  <th scope='col'><input type='checkbox' value='remember-me'></th>
                  <th scope='col'>Email</th>
                  <th scope='col'>Phone</th>
                  <th scope='col'>Date</th>
                  <th scope='col'>Time Slot</th>
                  <th scope='col'>Children</th>
                  <th scope='col'>Status</th>
                  <th scope='col'><center>View Receipt</center></th>
                  <th scope='col'><center>Manage</center></th>
                  <th scope='col'></th>
              </tr>
          </thead>
          <tbody id='myTable'>
          ";

              $rowNum = ($page - 1) * 8;
              while ($rc = mysqli_fetch_assoc($rs)) {
                $status = "";
                if ($rc['bookingStatus'] == "Reject") {
                  $status = "<p class='badge rounded-pill bg-danger'>Rejected</p>";
                } else if ($rc['bookingStatus'] == "Waiting Payment") {
                  $status = "<p class='badge rounded-pill bg-warning text-dark'>Waiting Payment</p>";
                } else if ($rc['bookingStatus'] == "Completed") {
                  $status = "<p class='badge rounded-pill bg-info text-dark'>Completed</p>";
                } else if ($rc['bookingStatus'] == "Approve") {
                  $status = "<p class='badge rounded-pill bg-success'>Approved</p>";
                } else if ($rc['bookingStatus'] == "Waiting Approve") {
                  $status = "<p class='badge rounded-pill bg-secondary'>Waiting Approved</p>";
                }

                $path = $rc['receiptPath'];
                $rowNum += 1;
                $disabled = "";
                if ($path == "") {
                  $disabled = "disabled";
                }
                $phone = $rc['phone1'] == null ? $rc['phone2'] : $rc['phone1'];
                $rowNum = $rowNum;
                //$date = date_format($rc['start'], "Y/m/d");
                $startDate = date_format(date_create($rc['start']), "Y/m/d");
                $startTime = date_format(date_create($rc['start']), "H:i"); //H:i is php the format of hours and minute
                $endTime = date_format(date_create($rc['end']), "H:i"); //H:i is php the format of hours and minute
                $tableStr = $tableStr . "
              <tr>
              <th scope='row'>$rowNum</th>
              <td><input type='checkbox' value='remember-me'></td>
              <td>$rc[email]</td>
              <td>$phone</td>
              <td>$startDate</td>
              <td>$startTime-$endTime</td>
              <td>$rc[number]</td>
              <td>$status</td>
              <th>              
                <center><button type='button' id='view_Receipt' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#viewReceipt' name='$path' $disabled><i class='bi bi-eye-fill'> </i></button></center>
                </th>
              <th>              
                <center><button type='button' id='modify_booking' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#modifyBooking' name='$rc[bookingId]' $disabled><i class='bi bi-pencil-square'> </i></button></center>
              </th>
              <input type='hidden' name='bookingId' value='$rc[bookingId]' />
          </tr>
            ";
              }
              //<button type='button' id='view_receipt' class='btn btn-secondary' name='$path' $disabled>View Receipt</button>
              $tableStr = $tableStr . "
          </tbody></table></div>";
              echo $tableStr;
              echo '<center><tr><td colspan="5"><a href="bookingRecord.php?page=1" class="btn btn-primary"><i class="bi bi-chevron-bar-left"></i></a>  <a href="bookingRecord.php?page=' . ($page - 1) . '" class="btn btn-primary"><i class="bi bi-chevron-left"></i></a>   <a href="bookingRecord.php?page=' . ($page + 1) . '" class="btn btn-primary"><i class="bi bi-chevron-right"></i></a>  <a href="bookingRecord.php?page=' . $total . '" class="btn btn-primary"><i class="bi bi-chevron-bar-right"></i></a></td></tr></center>';
              echo "<center>Current Page: $page   Total Pages: $total<center>";
              ?>

            </div>
          </div>

        </section>
      </div>
    </div>
  </main>

  <!--View receipt-->
  <div class="modal fade" id="viewReceipt" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">View Receipt</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img src="" class="img-fluid img-thumbnail" id="img_viewReceipt">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div><!-- End Vertically centered Modal-->

  <!--Modify Booking-->
  <div class="modal fade" id="modifyBooking" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="title">Manage Booking</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="function/editTimeslot.php" method="POST">
            <label for="edit_date">Event Date</label><br />
            <input type="text" id="edit_date" name="edit_date" class="form-control" disabled /><br />
            <input type="hidden" id="edit_date" name="edit_date" class="form-control" />
            <!--<input type="hidden" id="eventId" name="eventId" class="form-control"/>-->
            <input type="hidden" id="bookingId" name="bookingId" class="form-control" />

            <div class="row">
              <div class="col">
                <label for="edit_startTime">Start time</label>
                <input type="text" id="edit_startTime" name="edit_startTime" class="form-control" disabled /><br />
              </div>
              <div class="col">
                <label for="edit_endTime">End time</label>
                <input type="text" id="edit_endTime" name="edit_endTime" class="form-control" disabled /><br />
              </div>
            </div>

            <div class="row">
              <div class="col">
                <label for="edit_participiants">Participiants</label>
                <input type="number" id="edit_participiants" name="edit_participiants" class="form-control"
                  disabled /><br />
              </div>

              <div class="col">
                <label for="edit_price">Price</label>
                <input type="number" id="edit_price" name="edit_price" class="form-control" disabled /><br />
              </div>

              <select class="form-select" aria-label="Default select example" id="selete_status" name="status">
                <option value="Waiting Approve">Waiting Approve</option>
                <option value="Approve">Approve</option>
                <option value="Reject">Reject</option>
                <option value="Completed">Completed</option>
              </select><br />
            </div>
            <div class="row">
              <script>
                $("button#buttonCancel").click(function () {
                  //alert($('input#eventId').val());                    
                  window.location.replace("./function/editTimeslot.php?eventId=" + $('input#eventId').val());
                });
              </script>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" id="submit">Submit</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function () {

      /************************************************* table seperate page ************************************************/





      /**********************************************modal **************************************************/
      $("#myInput").on("keyup", function () {
        var value = $(this).val().toLowerCase();
        $("#myTable tr").filter(function () {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });

      $("button#view_Receipt").click(function () {
        //alert($(this).attr('name'));
        $("input").val("");
        $("#img_viewReceipt").attr('src', '../' + $(this).attr('name'));
      });
      $("#submit").click(function () {
        $("#submit").html("<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>");
      });
      $("button#modify_booking").click(function () {
        bookingId = $(this).attr("name");
        //alert(bookingId);
        $.ajax({
          url: "./function/getBookingData.php?bookingId=" + bookingId,
          method: "GET",
          dataType: "json",
          success: function (res) {
            console.log(res);

            /*var time = new Date(res[0].start),
              h = time.getHours(), // 0-24 format
              m = time.getMinutes();*/

            $('input').val("");
            $('#edit_timeslog').modal('show');
            //console.log($.datepicker.formatDate('mm/dd/yy', time));
            //console.log(dateFormat(new Date(), "mm/dd/yy, h:MM:ss TT"));

            //console.log(moment(res[0].start).format("YYYY-MM-DD"));


            var tempDate = new Date(res[0].start.replace(' ', 'T'));
            //這個格式少了一個 T，在 Safari 上面會直接回給你一個 Invalid Date
            //alert(res[0].start);
            //alert(tempDate);

            //Date
            var formattedDate = [tempDate.getFullYear(), tempDate.getMonth() + 1, tempDate.getDate()].join('-');
            console.log(formattedDate);
            $('input#edit_date').val(formattedDate);

            //var formattedDate2 = (tempDate.getHours()>=10?tempDate.getHours():"0"+tempDate.getHours())+" : "+ (tempDate.getMinutes()>=10?tempDate.getMinutes():"0"+tempDate.getMinutes());
            //start Time
            var timeString = tempDate.toLocaleTimeString('en-US', {
              timeZone: 'Asia/Taipei',
              hour: 'numeric',
              minute: 'numeric',
              hour12: false
            });
            $('input#edit_startTime').val(timeString);

            //alert(timeString);
            //$('input#edit_startTime').val((tempDate.getHours() >= 10 ? tempDate.getHours() : "0" + tempDate.getHours()) + " : " + (tempDate.getMinutes() >= 10 ? tempDate.getMinutes() : "0" + tempDate.getMinutes()));

            //end Time
            var tempDate = new Date(res[0].end.replace(' ', 'T'));
            var timeString = tempDate.toLocaleTimeString('en-US', {
              timeZone: 'Asia/Taipei',
              hour: 'numeric',
              minute: 'numeric',
              hour12: false
            });
            $('input#edit_endTime').val(timeString);

            //$('input#edit_endTime').val((tempDate.getHours() >= 10 ? tempDate.getHours() : "0" + tempDate.getHours()) + " : " + (tempDate.getMinutes() >= 10 ? tempDate.getMinutes() : "0" + tempDate.getMinutes()));

            $('input#edit_participiants').val(res[0].number);
            $('input#edit_price').val(res[0].price);
            $('input#bookingId').val(bookingId);

            $('#selete_status ').val(res[0].bookingStatus).change();
            console.log(res[0].bookingStatus);
          },
          error: function (err) {

          },
        });

      });
    });
  </script>

  <!-- End Content -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <?php
  include "non-function/library_js.php";
  ?>


</body>

</html>
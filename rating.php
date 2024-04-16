<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>


  <!-- Calendar CSS -->
  <!-- Bootstrap core CSS -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link href='https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
  <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <!-- Upload Excel CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
  <!-- Custom styles for this template -->
  <link href="assets/css/dashboard.css" rel="stylesheet">
  <link href="assets/css/rating.css" rel="stylesheet">

  <?php
  include 'non-function/library_css.php';

  ?>

</head>

<body>

  <?php
  include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';

  $pageEnglish = array(
    "Rating" => "Rating",
    "Event you complete"=>"Completed Event",
    "Date"=>"Date",
    "Time Slot"=>"Time Slot",
    "Children"=>"Children",
    "Status"=>"Status",
    "Rating"=>"Rating",
    "Waiting Payment"=>"Waiting Payment",
    "Completed" => "Completed",
    "Feedback(optional)"=>"Feedback(optional)",
    "Save"=>"Save",
    "Close"=>"Close",

    //rating
    "Poor" => "Poor",
    "Below Average"=>"Below Average",
    "Average"=>"Average",
    "Good"=>"Good",
    "Excellent"=>"Excellent"
  );

  $pageChinese = array(
    "Rating" => "評分",
    "Event you complete" => "完成的活動",
    "Date" => "日期",
    "Time Slot" => "時段",
    "Children" => "兒童",
    "Status" => "狀態",
    "Rating" => "評分",
    "Waiting Payment"=>"等待付款",
    "Completed"=>"已完成",
    "Feedback(optional)"=>"反饋(可寫或不寫)",
    "Save"=>"儲存",
    "Close"=>"關閉",

    //Rating
    "Poor" => "差",
    "Below Average" => "低於平均",
    "Average" => "一般",
    "Good" => "好",
    "Excellent" => "優秀"
  );

  $pageLanguage = $pageEnglish;
  if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
      $pageLanguage = $pageEnglish;
  }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
      $pageLanguage = $pageChinese;
  }

  ?>


  <main id="main" class="main">

    <div class="pagetitle">
      <h1  style="max-width: 1500px;margin: 0 auto;"> <?php echo $pageLanguage['Rating'];?></h1>
    </div>

    <section class="section">
      <div class="row">
        <div class="col">

          <div class="card"  style="max-width: 1500px;margin: 0 auto;">
            <div class="card-body" style="background-color: white;">
              <h5 class="card-title"> <?php echo $pageLanguage['Event you complete'];?></h5>


              <?php
              require_once("function/conn.php");
              $email = $_SESSION['email'];
              $sql = "SELECT * FROM booking , events,public_user WHERE booking.eventId = events.eventId AND booking.email=public_user.email AND booking.email = '$email' AND `booking`.`IsDeleted`='F' AND booking.bookingStatus='Completed'";
              $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
              $organization = "SELECT * FROM booking , events,organization WHERE booking.eventId = events.eventId AND booking.email=organization.email AND booking.email = '$email' AND `booking`.`IsDeleted`='F' AND booking.bookingStatus='Completed'";
              $rs2 = mysqli_query($conn, $organization) or die(mysqli_error($conn));

              //$rc = mysqli_fetch_assoc($rs);  
              $tableStr = "<div class='table-responsive'> <table class='table'>
              <thead>
                <tr>
                  <th scope='col'>#</th>
                  <th scope='col'><input type='checkbox' value='remember-me'></th>
                  <!--<th scope='col'>Name</th>
                  <th scope='col'>Phone</th>-->
                  <th scope='col'>$pageLanguage[Date]</th>
                  <th scope='col'>{$pageLanguage['Time Slot']}</th>
                  <th scope='col'>$pageLanguage[Children]</th>
                  <th scope='col'>$pageLanguage[Status]</th>
                  <th scope='col'>$pageLanguage[Rating]</th>
                </tr>
              </thead>

              <tbody id='myTable'>";
              $rowNum = 0;

              $type = $_SESSION['type'];
              /*
              $receipt = "SELECT * FROM booking,receipt WHERE receipt.receiptId = booking.receiptId AND email='$email'";
              $rs3= mysqli_query($conn, $receipt) or die(mysqli_error($conn));
              while($rc = mysqli_fetch_assoc($rs3)){
                //$path = 'uploads/"+email+"/"+eventID+".jpg';
                $path='uploads/'.$email.'/$';
                $path=$path.$rc['createTime'];
              }*/
              if ($type == "public_user") {
                while ($rc = mysqli_fetch_assoc($rs)) {
                  $status = "";
                  if ($rc['bookingStatus'] == "Reject") {
                    $status = "<p class='badge rounded-pill bg-danger'>Reject</p>";
                  } else if ($rc['bookingStatus'] == "Waiting Payment") {
                    $status = "<p class='badge rounded-pill bg-warning text-dark'>{$pageLanguage['Waiting Payment']}</p>";
                  } else if ($rc['bookingStatus'] == "Completed") {
                    $status = "<p class='badge rounded-pill bg-info text-dark'>$pageLanguage[Completed]</p>";
                  }
                  $rowNum += 1;
                  $startDate = date_format(date_create($rc['start']), "Y/m/d");
                  $startTime = date_format(date_create($rc['start']), "H:m");
                  $endTime = date_format(date_create($rc['end']), "H:m");
                  //$rating = $rc['rating'] == null ? "Rating" : "Modify rating";
                  $tableStr = $tableStr . "
                  <tr>
                  <th scope='row'>$rowNum</th>
                  <td><input type='checkbox' value='remember-me'></td>
                  <td>$startDate</td>
                  <td>$startTime-$endTime</td>
                  <td>$rc[number]</td>
                  <td>$status</td>      
                  <th><button type='button' class='btn btn-link' id='upload_rating' name='$rc[bookingId]' value='$rc[freeback]'><i class='bi bi-pencil-square'> </i></button></th>      
                  <input type='hidden' name='feedback' id='$rc[bookingId]' value='$rc[rating]'>
                  </tr>

                  ";
                }
              } else if ($type == "organization") {
                while ($rc = mysqli_fetch_assoc($rs2)) {
                  $status = "";
                  if ($rc['bookingStatus'] == "Reject") {
                    $status = "<p class='badge rounded-pill bg-danger'>Reject</p>";
                  } else if ($rc['bookingStatus'] == "Waiting Payment") {
                    $status = "<p class='badge rounded-pill bg-warning text-dark'>{$pageLanguage['Waiting Payment']}</p>";
                  } else if ($rc['bookingStatus'] == "Completed") {
                    $status = "<p class='badge rounded-pill bg-info text-dark'>$pageLanguage[Completed]</p>";
                  }
                  $startDate = date_format(date_create($rc['start']), "Y/m/d");
                  $startTime = date_format(date_create($rc['start']), "H:m");
                  $endTime = date_format(date_create($rc['end']), "H:m");
                  // $startTime = $rc['start'];
                  $rowNum += 1;
                  //$rating = $rc['rating'] == null ? "Rating" : "Modify rating";

                  $tableStr = $tableStr . "
                  <tr>
                  <th scope='row'>$rowNum</th>
                  <td><input type='checkbox' value='remember-me'></td>
                  <!--<td>$rc[name]</td>
                  <td>$rc[phone]</td>-->
                  <td>$startDate</td>
                  <td>$startTime-$endTime</td>
                  <td>$rc[number]</td>
                  <td>$status</td> 
                  <th><button type='button' class='btn btn-link' id='upload_rating' name='$rc[bookingId]' value='$rc[freeback]' ><i class='bi bi-pencil-square'> </i></button></th>      
                  <input type='hidden' name='feedback' id='$rc[bookingId]' value='$rc[rating]'>
                  </tr>
                  ";
                }
              }

              $tableStr = $tableStr . "
              </tbody></table></div>";
              echo $tableStr;
              ?>
  </main>
  </div>
  </div>

  <script>
    $(document).ready(function() {
      $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#myTable tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
    $("button#upload_rating").click(function() {
      //alert("The paragraph was clicked.");
      var id = $(this).data('id');

      $('#star1')[0].checked = false;
      $('#rating').data('id', id).modal('show');
      $('#bookingId').val($(this).attr('name'));
      $('textarea#feedback').val($(this).val());

      var bookingID = $(this).attr('name');
      if ($('#' + bookingID).val() == 1) {
        $('#star1')[0].checked = true;
      } else if ($('#' + bookingID).val() == 2) {
        $('#star2')[0].checked = true;
      } else if ($('#' + bookingID).val() == 3) {
        $('#star3')[0].checked = true;
      } else if ($('#' + bookingID).val() == 4) {
        $('#star4')[0].checked = true;
      } else if ($('#' + bookingID).val() == 5) {
        $('#star5')[0].checked = true;
      } else if ($('#' + bookingID).val() == '') {
        $('#star0')[0].checked = true;
      } else if ($('#' + bookingID).val() == 0) {
        $('#star0')[0].checked = true;
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
  <script src="javascript/dashboard.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

  <!-- feedback -->
  <div class="modal fade" id="rating" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <!-- Modal content-->
      <div class="modal-content"><!--style="  min-width: 1000px;">-->
        <div class="modal-header">
          <h5 class="modal-title"><?php echo $pageLanguage['Rating'];?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="function/uploadRating.php" method="post" enctype="multipart/form-data">
            <div class="d-flex justify-content-center">
              <div class="shadow-lg p-2 mb-5 bg-white rounded">
                <div class="rate">
                  <input type="radio" id="star5" name="rate" value="5" />
                  <label for="star5" title="<?php echo $pageLanguage['Excellent'];?>">5 stars</label>
                  <input type="radio" id="star4" name="rate" value="4" />
                  <label for="star4" title="<?php echo $pageLanguage['Good'];?>">4 stars</label>
                  <input type="radio" id="star3" name="rate" value="3" />
                  <label for="star3" title="<?php echo $pageLanguage['Average'];?>">3 stars</label>
                  <input type="radio" id="star2" name="rate" value="2" />
                  <label for="star2" title="<?php echo $pageLanguage['Below Average'];?>">2 stars</label>
                  <input type="radio" id="star1" name="rate" value="1" />
                  <label for="star1" title="<?php echo $pageLanguage['Poor']?>">1 star</label>
                  <input type="radio" id="star0" name="rate" value="0" />
                </div>
              </div>
            </div>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"><?php echo $pageLanguage['Feedback(optional)'];?></span>
              </div>
              <textarea class="form-control" aria-label="With textarea" rows="4" id='feedback' name='feedback' maxlength="500" style="height: 140px;"></textarea>
            </div>
            <input type="hidden" id="bookingId" name="bookingId" value="">
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary"><?php echo $pageLanguage['Save'];?></button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $pageLanguage['Close'];?></button>
        </div>

        </form>
      </div>
    </div>
  </div>


  <!--View rating-->
  <div class="modal fade" id="viewRating" role="dialog">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content"><!--style="  min-width: 1000px;">-->
        <div class="modal-header">
          <h2 class="modal-title" id="title">View Receipt</h2>
          <button class="close" data-dismiss="modal" type="button">&times;</button>
        </div>
        <div class="modal-body">
          <img src="" class="img-fluid img-thumbnail" id="receiptImage">
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-dismiss="modal" type="button">CANCEL</button>
        </div>
      </div>
    </div>
  </div>
  </div>

  </div>
  </div>
  </div>
  </div>
  </section>


  <?php
  include "non-function/library_js.php"
  ?>

</body>

</html>
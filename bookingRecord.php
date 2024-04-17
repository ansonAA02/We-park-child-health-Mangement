<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>


  <!-- Calendar CSS -->
  <!-- Bootstrap core CSS -->
  <!--<link href="assets/css/bootstrap.min.css" rel="stylesheet">-->
  <link href='https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
  <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <!-- Upload Excel CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
  <!-- Custom styles for this template -->
  <!--<link href="assets/css/dashboard.css" rel="stylesheet">-->

  <?php
  include 'non-function/library_css.php';
  ?>

  <style>
    /* For screens with a maximum width of 1599px */
    @media only screen and (max-width: 1040px) {
      #phone {
        display: block;
      }

      #form {
        min-width: 350px;
      }

      #website {
        display: none;
      }
    }

    /* For screens with a minimum width of 1600px */
    @media only screen and (min-width: 1041px) {
      #phone {
        display: none;
      }

      #form {
        min-width: 1000px;
      }

      #website {
        display: block;
      }
    }
  </style>

</head>

<body>

  <?php
  include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';

  $pageEnglish = array(
    "OverView"=>"Overview",
    "Booking Record"=>"Booking Record",

    "Date"=>"Date",
    "Time Slot"=>"Time Slot",
    "Number of children"=>"Number of children",
    "Status"=>"Status",
    "View Receipt"=>"View Receipt",

    "Update"=>"Update",
    "Upload"=>"Upload",
    
    //upload receipt
    "Upload Receipt"=>"Upload Receipt",
    "Bank Transfer"=>"Bank Transfer",
    "(1) Users can transfer the payment via HSBC"=>"(1) Users can transfer the payment via HSBC",
    "Account Number : 747152221838"=>"Account Number : 747152221838",
    "Account Name : IVE (Sha Tin)"=>"Account Name : IVE (Sha Tin)",
    "(2) Payment must be transferred within two days, otherwise the booking might be canceled"=>"(2) Payment must be transferred within two days, otherwise thee booking might be canceled",
    "(3) Once you have completed your bank transfer, please upload the deposit receipt below"=>"(3) Once you have completed your bank transfer, please upload the deposit receipt below",

    //fps
    "FPS"=>"FPS",
    "(1) Log on to your bank's mobile app and select FPS as transfer method"=>"(1) Log on to your bank's mobile app and select \"FPS\" as transfer method",
    "(2) Scan QR code"=>"(2) Scan QR code",
    "(3) After you have completed the transfer, please upload the receipt below"=>"(3) After you have completed the transfer, please upload the receipt below",


    "Select the receipt copy to upload:"=>"Select the receipt copy to upload:",
    "Save"=>"Save",
    "Close"=>"Close",

    //delete
    "Are You Sure you want to delete the following booking"=>"Are You Sure you want to delete the following booking!",
    "Event Date"=>"Event Date",
    "Start time"=>"Start time",
    "End time"=>"End time",
    "Delete"=>"Delete",
    

    "Search..."=>"Search...",
    
    //status
    "Rejected"=>"Rejected",

    "Waiting Payment"=>"Waiting Payment",
    "Completed"=>"Completed",
    "Approved"=>"Approved",
    "Waiting Approve"=>"Waiting Approve",

    "Current Page"=>"Current Page:",
    "Total Pages"=>"Total Pages:"
  );
  
  $pageChinese = array(
    "OverView" => "總覽",
    "Booking Record" => "預約記錄",

    "Date" => "日期",
    "Time Slot" => "時間段",
    "Number of children"=>"兒童數量",
    "Status"=>"狀態",
    "View Receipt"=>"查看收據",

    "Update"=>"更新",
    "Upload"=>"上傳",
    // 上傳收據
    "Upload Receipt" => "上傳收據",
    "Bank Transfer" => "銀行轉帳",
    "(1) Users can transfer the payment via HSBC" => "(1) 用戶可以通過匯豐銀行轉帳支付",
    "Account Number : 747152221838" => "帳戶號碼：747152221838",
    "Account Name : IVE (Sha Tin)" => "帳戶名稱：IVE（沙田）",
    "(2) Payment must be transferred within two days, otherwise the booking might be canceled" => "(2) 必須在兩天內轉帳，否則預訂可能會被取消",
    "(3) Once you have completed your bank transfer, please upload the deposit receipt below" => "(3) 完成銀行轉帳後，請在下方上傳存款收據",


    //fps
    "FPS" => "FPS",
    "(1) Log on to your bank's mobile app and select FPS as transfer method" => "(1) 登入您的銀行手機應用程式，並選擇「FPS」作為轉帳方式",
    "(2) Scan QR code" => "(2) 掃描二維碼",
    "(3) After you have completed the transfer, please upload the receipt below" => "(3) 在完成轉帳後，請在下方上傳收據",

    "Select the receipt copy to upload:"=>"選擇要上傳的收據副本：",
    "Save"=>"儲存",
    "Close"=>"關閉",

    // delete
    "Are You Sure you want to delete the following booking" => "您確定要刪除以下預約嗎？",
    "Event Date" => "活動日期",
    "Start time" => "開始時間",
    "End time" => "結束時間",
    "Delete" => "刪除",

    "Search..."=>"搜索...",

    // 狀態
    "Waiting Payment" => "等待付款",
    "Completed" => "已完成",
    "Approved" => "已認證",
    "Waiting Approve" => "等待認證",
    "Rejected" => "遭到拒絕",
    "Current Page"=>"當前頁數:",
    "Total Pages"=>"總頁數:"
  );

  $pageLanguage = $pageEnglish;
  if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
           $pageLanguage = $pageEnglish;
  }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
          $pageLanguage = $pageChinese;
  }
  ?>

  <!-- calendar -->
  <main id="main" class="main">
    <div class="pagetitle">
      <h1 style="max-width: 1500px;margin: 0 auto;"><?php echo $pageLanguage["OverView"];?></h1>
    </div>

    <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body" style="background-color: white;">
        <h5 class="card-title"><?php echo $pageLanguage["Booking Record"];?></h5>

        <section class="section dashboard">

          <div class="row">

            <!--<div class="col" style="max-width:150px">
              <select class="custom-select" id="inputGroupSelect01">
                <option selected>All</option>
                <option value="1">Absent</option>
                <option value="2">Pending</option>
                <option value="3">Completed</option>
              </select>
            </div>-->

            <div class="col">
              <input class="form-control" id="myInput" type="text" placeholder="<?php echo $pageLanguage["Search..."];?>"><br>
            </div>

            <!--<div class="col" style="max-width:150px">
              <input type="date" id="myDate" class="btn" name="trip-start" min="2023-01-01" max="2044-12-31">
            </div>-->

          </div>

          <?php
          require_once("function/conn.php");

          $email = $_SESSION['email'];

          $count_sql = "SELECT COUNT(bookingId) as c FROM booking WHERE email = '$email' AND `booking`.`IsDeleted`='F'";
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

          $sql = "SELECT * FROM booking , events,public_user WHERE booking.eventId = events.eventId AND booking.email=public_user.email AND booking.email = '$email' AND `booking`.`IsDeleted`='F' ORDER BY booking.creationTime DESC limit $offset , $num";
          $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
          $organization = "SELECT * FROM booking , events,organization WHERE booking.eventId = events.eventId AND booking.email=organization.email AND booking.email = '$email' AND `booking`.`IsDeleted`='F' ORDER BY booking.creationTime DESC limit $offset , $num";
          $rs2 = mysqli_query($conn, $organization) or die(mysqli_error($conn));

          //$rc = mysqli_fetch_assoc($rs);  
          $tableStr = "
          <div class='table-responsive'><table class='table'>
          <thead>
              <tr>
                  <th scope='col'>#</th>
                  <th scope='col'>$pageLanguage[Date]</th>
                  <th scope='col'>{$pageLanguage['Time Slot']}</th>
                  <th scope='col'>{$pageLanguage['Number of children']}</th>
                  <th scope='col' class='align-middle'>$pageLanguage[Status]</th>
                  <th scope='col' ><center>{$pageLanguage['View Receipt']}</center></th>
                  <th scope='col' ><center>{$pageLanguage['Upload Receipt']}</center></th>
                  <th scope='col'></th>
              </tr>
          </thead>
          <tbody id='myTable'>
          ";

          $type = $_SESSION['type'];

          $rowNum = ($page - 1) * 8;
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
              if ($rc['bookingStatus'] == "Rejected") {
                $status = "<a class='badge rounded-pill bg-danger text-white w-75'>{$pageLanguage['Rejected']}</a>";
              } else if ($rc['bookingStatus'] == "Waiting Payment") {
                $status = "<a class='badge rounded-pill bg-warning text-dark w-75'>{$pageLanguage['Waiting Payment']}</a>";
              } else if ($rc['bookingStatus'] == "Completed") {
                $status = "<a class='badge rounded-pill bg-info text-dark w-75'>{$pageLanguage['Completed']}</a>";
              } else if ($rc['bookingStatus'] == "Approved") {
                $status =  "<a class='badge rounded-pill bg-success text-white w-75'>{$pageLanguage['Approved']}</a>";
              } else if ($rc['bookingStatus'] == "Waiting Approve") {
                $status = "<a class='badge rounded-pill bg-secondary text-white w-75'>{$pageLanguage['Waiting Approve']}</a>";
              }


              $path = $rc['receiptPath'];
              $rowNum += 1;
              $disabled = "";
              if ($path == "") {
                $disabled = "disabled";
              }

              $uploadOrUpdate = ($path == "") ? "<i class=bi bi-upload> $pageLanguage[Upload]</i>" : "<i class=bi bi-paypal> $pageLanguage[Update]</i>";
              $startDate = date_format(date_create($rc['start']), "Y/m/d");
              $startTime = date_format(date_create($rc['start']), "H:i");
              $endTime = date_format(date_create($rc['end']), "H:i");
              $tableStr = $tableStr . "
              <tr>
                <th scope='row'>$rowNum</th>
                <td>$startDate</td>
                <td>$startTime-$endTime</td>
                <td>$rc[number]</td>
                <td>$status</td>
                <td><center><button type='button' class='btn btn-secondary' id='view_receipt' name='$path' $disabled><i class='bi bi-eye-fill'></i></button></center></td>
                <td><center><button type='button' class='btn btn-primary' id='uoload_receipt' name='$rc[bookingId]'>$uploadOrUpdate</button></center></td>
                <td scope='col'><button type='button' id='delete' name='$rc[bookingId]'  class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#verticalycentered'><i class='bi bi-x-lg'></i></button></td>
              </tr>
            ";
            }
          } else if ($type == "organization") {
            while ($rc = mysqli_fetch_assoc($rs2)) {
              $status = "";
              if ($rc['bookingStatus'] == "Rejected") {
                $status = "<p class='badge rounded-pill bg-danger'>{$pageLanguage['Rejected']}</p>";
              } else if ($rc['bookingStatus'] == "Waiting Payment") {
                $status = "<p class='badge rounded-pill bg-warning text-dark'>{$pageLanguage['Waiting Payment']}</p>";
              } else if ($rc['bookingStatus'] == "Completed") {
                $status = "<p class='badge rounded-pill bg-info text-dark'>{$pageLanguage['Completed']}</p>";
              } else if ($rc['bookingStatus'] == "Approved") {
                $status = "<p class='badge rounded-pill bg-success'>{$pageLanguage['Approved']}</p>";
              } else if ($rc['bookingStatus'] == "Waiting Approve") {
                $status = "<p class='badge rounded-pill bg-secondary'>{$pageLanguage['Waiting Approve']}</p>";
              }
              $rowNum += 1;
              $path = $rc['receiptPath'];
              $disabled = "";
              if ($path == "") {
                $disabled = "disabled";
              }
              $startDate = date_format(date_create($rc['start']), "Y/m/d");
              $startTime = date_format(date_create($rc['start']), "H:i"); //H:i is php the format of hours and minute
              $endTime = date_format(date_create($rc['end']), "H:i"); //H:i is php the format of hours and minute
              $uploadOrUpdate = ($path == "") ?  "<i class=bi bi-upload> $pageLanguage[Upload]</i>" : "<i class=bi bi-paypal> $pageLanguage[Update]</i>";
              $tableStr = $tableStr . "
              <tr>
              <th scope='row'>$rowNum</th>
              <td>$startDate</td>
              <td>$startTime-$endTime</td>
              <td>$rc[number]</td>
              <td>$status</td>
              <td><center><button type='button' class='btn btn-secondary' id='view_receipt' name='$path' $disabled><i class='bi bi-eye-fill'></i></button></center></td>
              <td><center><button type='button' class='btn btn-primary' id='uoload_receipt' name='$rc[bookingId]'>$uploadOrUpdate</button></center></td>
              <td scope='col'><button type='button' id='delete' name='$rc[bookingId]'  class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#verticalycentered'><i class='bi bi-x-lg'></i></button></td>
          </tr>
            ";
            }
          }

          $tableStr = $tableStr . "
          </tbody></table></div>";
          echo $tableStr;
          echo '<center><tr><td colspan="5"><a href="bookingRecord.php?page=1" class="btn btn-primary"><i class="bi bi-chevron-bar-left"></i></a>  <a href="bookingRecord.php?page=' . ($page - 1) . '" class="btn btn-primary"><i class="bi bi-chevron-left"></i></a>   <a href="bookingRecord.php?page=' . ($page + 1) . '" class="btn btn-primary"><i class="bi bi-chevron-right"></i></a>  <a href="bookingRecord.php?page=' . $total . '" class="btn btn-primary"><i class="bi bi-chevron-bar-right"></i></a></td></tr></center>';
          echo "<center>{$pageLanguage['Current Page']} $page {$pageLanguage['Total Pages']} $total</center>";

          ?>

        </section>
      </div>
    </div>
  </main>

  <script>
    $(document).ready(function () {
      $("#myInput").on("keyup", function () {
        var value = $(this).val().toLowerCase();
        $("#myTable tr").filter(function () {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
    $("button#uoload_receipt").click(function () {
      //alert("The paragraph was clicked.");
      var id = $(this).data('id');
      $('#uploadReceipt').data('id', id).modal('show');
      $('#bookingId').val($(this).attr("name"));
    });
    $("button#view_receipt").click(function () {
      //alert("The paragraph was clicked.");
      //var path = $(this).attr("name");
      if ($(this).attr("name") != "") {
        var id = $(this).data('id');
        $('#viewReceipt').data('id', id).modal('show');
        $("#receiptImage").attr("src", $(this).attr("name"));
      }
      //alert("uploads/"+email+"/"+path+".jpg"); 
    });

    $("button#delete").click(function () {
      bookingId = $(this).attr("name");
      //alert(bookingId);
      $.ajax({
        url: "staff/function/getBookingData.php?bookingId=" + bookingId,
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

          var tempDate = new Date(res[0].start.replace(' ', 'T'));
          var formattedDate = [tempDate.getFullYear(), tempDate.getMonth() + 1, tempDate.getDate()].join('-');
          //console.log(formattedDate);
          $('input#edit_date').val(formattedDate);
          //var formattedDate2 = (tempDate.getHours()>=10?tempDate.getHours():"0"+tempDate.getHours())+" : "+ (tempDate.getMinutes()>=10?tempDate.getMinutes():"0"+tempDate.getMinutes());
          //$('input#edit_startTime').val((tempDate.getHours() >= 10 ? tempDate.getHours() : "0" + tempDate.getHours()) + " : " + (tempDate.getMinutes() >= 10 ? tempDate.getMinutes() : "0" + tempDate.getMinutes()));
          var timeString = tempDate.toLocaleTimeString('en-US', {
            timeZone: 'Asia/Taipei',
            hour: 'numeric',
            minute: 'numeric',
            hour12: false
          });
          $('input#edit_startTime').val(timeString);
          var tempDate = new Date(res[0].end.replace(' ', 'T'));
          //$('input#edit_endTime').val((tempDate.getHours() >= 10 ? tempDate.getHours() : "0" + tempDate.getHours()) + " : " + (tempDate.getMinutes() >= 10 ? tempDate.getMinutes() : "0" + tempDate.getMinutes()));
          var tempDate = new Date(res[0].end.replace(' ', 'T'));
          var timeString = tempDate.toLocaleTimeString('en-US', {
            timeZone: 'Asia/Taipei',
            hour: 'numeric',
            minute: 'numeric',
            hour12: false
          });
          $('input#edit_endTime').val(timeString);
          $('input#delBookingId').val(bookingId);
          $('input#email').val(res[0].email);
          //console.log(res[0].bookingStatus);
        },
        error: function (err) { },
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
  <!--<script src="javascript/dashboard.js"></script>-->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous"></script>


  <!-- upload Receipt Form-->
  <div class="modal fade" id="uploadReceipt" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" id="form">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?php echo $pageLanguage["Upload Receipt"];?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="function/upload.php" method="post" enctype="multipart/form-data">
            <div id="website">
              <div class="row">
                <div class="col-6">
                  <div class="card">
                    <div class="card-body" style="background-color: white;">
                      <h5 class="card-title"><?php echo $pageLanguage["Bank Transfer"];?></h5>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(1) Users can transfer the payment via HSBC"];?> </p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["Account Number : 747152221838"];?> </p>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["Account Name : IVE (Sha Tin)"];?> </p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(2) Payment must be transferred within two days, otherwise the booking might be canceled"];?></p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(3) Once you have completed your bank transfer, please upload the deposit receipt below"];?> </p>
                    </div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="card">
                    <div class="card-body" style="background-color: white;">
                      <h5 class="card-title"><?php echo $pageLanguage["FPS"];?></h5>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(1) Log on to your bank's mobile app and select FPS as transfer method"];?> </p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(2) Scan QR code"];?></p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(3) After you have completed the transfer, please upload the receipt below"];?></p><br>
                      <div class="text-center">
                        <img src="assets/img/fps.png" width="50%" height=auto alt="">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Phone Size -->
            <div id="phone">
              <div class="card-body">

                <div class="accordion" id="accordionExample">
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <?php echo $pageLanguage["Bank Transfer"];?>
                      </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                      data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(1) Users can transfer the payment via HSBC"];?> </p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["Account Number : 747152221838"];?> </p>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["Account Name : IVE (Sha Tin)"];?> </p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(2) Payment must be transferred within two days, otherwise the booking might be canceled"];?></p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(3) Once you have completed your bank transfer, please upload the deposit receipt below"];?> </p>
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        <?php echo $pageLanguage["FPS"];?>
                      </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                      data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(1) Log on to your bank's mobile app and select FPS as transfer method"];?> </p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(2) Scan QR code"];?></p><br>
                      <p class="card-text mb-auto"><?php echo $pageLanguage["(3) After you have completed the transfer, please upload the receipt below"];?></p><br>
                        <div class="text-center">
                          <img src="assets/img/fps.png" width="100%" height=auto alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                </br>
              </div>
              <!-- End Phone Size -->
            </div>
            <p><?php echo $pageLanguage["Select the receipt copy to upload:"];?></p>
            <input class="btn btn-default" type="file" name="fileToUpload" id="fileToUpload"
              accept=".JPG, .JPEG, .PNG , .GIF" required>
            <input type="hidden" id="bookingId" name="bookingId" value="">

            <div class="modal-footer">
              <button class="btn btn-primary" type="submit"><?php echo $pageLanguage["Save"];?></button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $pageLanguage["Close"];?></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!--View receipt-->

  <div class="modal fade" id="viewReceipt" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" id="form">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?php echo $pageLanguage["View Receipt"];?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img src="" class="img-fluid img-thumbnail" id="receiptImage" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $pageLanguage["Close"];?></button>
        </div>
      </div>
    </div>
  </div>

  <!-- End Vertically centered Modal-->

  <!-- Delete Alert Message Box -->
  <div class="modal fade" id="verticalycentered" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?php echo $pageLanguage["Delete"];?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form action="function/deleteBooking.php" method="GET">
          <div class="modal-body" style="text-align:left">
            <input type="hidden" id="email" name="email" class="form-control" />
            <input type="hidden" id="delBookingId" name="bookingId" class="form-control" />
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <i class="bi bi-exclamation-octagon me-1"></i>
              <?php echo $pageLanguage["Are You Sure you want to delete the following booking"];?>
            </div>

            <label for="edit_date"><?php echo $pageLanguage["Event Date"];?></label><br />
            <input type="text" id="edit_date" name="edit_date" class="form-control" disabled /><br />
            <div class="row">
              <div class="col">
                <label for="edit_startTime"><?php echo $pageLanguage["Start time"];?></label>
                <input type="text" id="edit_startTime" name="edit_startTime" class="form-control" disabled /><br />
              </div>
              <div class="col">
                <label for="edit_endTime"><?php echo $pageLanguage["End time"];?></label>
                <input type="text" id="edit_endTime" name="edit_endTime" class="form-control" disabled /><br />
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="submit" class="btn btn-danger" id="submit"><?php echo $pageLanguage["Delete"];?></button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $pageLanguage["Close"];?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- End of Delete Alert Message Box -->


  <!-- JavaScript 文件是可选的。从以下两种建议中选择一个即可！ -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous"></script>
  <!-- 选项 1：jQuery 和 Bootstrap 集成包（集成了 Popper） -->

  <script src='assets/dist/index.global.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
  <!--<script src="assets/js/dashboard.js"></script>-->
  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js'></script>
  <script src='https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/air-datepicker/2.2.3/js/datepicker.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/air-datepicker/2.2.3/js/i18n/datepicker.en.js'></script>
  <script src="assets/js/script.js"></script>

  <?php
  include "non-function/library_js.php";
  ?>



</body>

</html>
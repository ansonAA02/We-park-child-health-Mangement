<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>


  <!-- Calendar CSS -->

  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link href='https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
  <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
  <link href="assets/css/dashboard.css" rel="stylesheet">
  <script src='https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/locale/zh-tw.js'></script>


  <?php
  include 'non-function/library_css.php';
  ?>

</head>
<style type="text/css">
  .fc-event-title {
    color: black;
  }

  .badge-primary {
    background-color: #76b5c5;
  }

  .fc-event:before,
  .fc-event-dot:before {
    content: none;
  }

  @media only screen and (max-width: 1040px) {
    .fc-event-title {
      display: none;
    }
  }

  /* For screens with a minimum width of 1600px */
  @media only screen and (min-width: 1041px) {
    .fc-event-title {
      display: block;
    }
  }
</style>

<body>

  <?php
  include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';
  //include 'non-function/navbar.php';
  
  $pageEnglish = array(
    "Available" => "Available",
    "Disabled or Full" => "Disabled or Full",


    //booking form
    "Booking" => "Booking",
    "Event Name" => "Event Name:",
    "Reservable number of people" => "Reservable number of people:",
    "Start Time" => "Start Time",
    "End Time" => "End Time",
    "Price" => "Price",
    "Select Child" => "Select Child",
    "Special Need" => "Special Need",
    "Submit" => "Submit",
    "Close" => "Close",

    //Organization
    "Upload Execl File" => "Upload Execl File",
    "Select Excel File" => "Select Excel File",
    "Download sample Excel File" => "Download sample Excel File"
  );

  $pageChinese = array(
    "Available" => "可用",
    "Disabled or Full" => "不適用或已滿",
    "Booking" => "預約",
    "Event Name" => "活動名稱：",
    "Reservable number of people" => "已預訂人數：",
    "Start Time" => "開始時間",
    "End Time" => "結束時間",
    "Price" => "價格",
    "Select Child" => "選擇孩子",
    "Special Need" => "特殊需求",
    "Submit" => "提交",
    "Close" => "關閉",

    //Organization
    "Upload Execl File" => "上傳Excel檔案",
    "Select Excel File" => "選擇Excel檔案",
    "Download sample Excel File" => "下載範例Excel檔案"
  );

  $pageLanguage = $pageEnglish;
  if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
    $pageLanguage = $pageEnglish;
  } else if (isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
    $pageLanguage = $pageChinese;
  }
  ?>

  <!-- calendar -->
  <main id="main" class="main">
    <input type="hidden" id="pageLanguage"
      data-lan="<?php echo isset($_SESSION['Language']) ? $_SESSION['Language'] : 'English'; ?>" />
    <div class="card" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body"></br>
        <div id='calendar'></div>
        </br>
        <div class="text-right">
          <div>
            <span class="badge badge-pill badge-primary"> </span>
            <?php echo $pageLanguage["Available"]; ?></br>
            <span class="badge badge-pill badge-danger"> </span>
            <?php echo $pageLanguage["Disabled or Full"]; ?>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Public User -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="title">
            <?php echo $pageLanguage["Booking"]; ?>
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body"><!-- <p id="content"></p> -->
          <form action="function/createBooking.php" method="POST">
            <input type="hidden" id="eventId" name="eventId" class="form-control" />
            <p id="content"></p>
            <p id="edit_data1"></p>
            <div class="form-group">
              <label for="startTime">
                <?php echo $pageLanguage["Start Time"]; ?>
              </label>
              <input type="text" class="form-control" id="start_time" name="start_time" placeholder="Start Time"
                disabled>
            </div>
            <div class="form-group">
              <label for="endTime">
                <?php echo $pageLanguage["End Time"]; ?>
              </label>
              <input type="text" class="form-control" id="end_time" name="end_time" placeholder="End Time" disabled>
            </div>
            <div class="form-group">
              <label for="price">
                <?php echo $pageLanguage["Price"]; ?>
              </label>
              <input type="text" class="form-control" id="price" name="price" placeholder="Price" disabled>
            </div>

            <!-- <div class="form-group">
              <label for="phone">Phone <span class="text-muted"></span></label>
              <input type="tel" class="form-control" id="phone" name="phone" placeholder="Tel:12345678" pattern="[0-9]{8}" required>
            </div> -->
            <div class="form-group">

              <label for="phone">
                <?php echo $pageLanguage["Select Child"]; ?> <span class="text-muted"></span>
              </label>

              <select id="choices-multiple-remove-button" placeholder="<?php echo $pageLanguage["Select Child"]; ?>"
                class="form-control" multiple name="children[]" required>
                <?php
                include "conn.php";
                session_start();
                $email = $_SESSION['email'];
                $sql = "SELECT * FROM `children` WHERE email='$email'";
                $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                while ($rc = mysqli_fetch_assoc($rs)) {
                  $children = $rc['firstName'];
                  $children_id = $rc['id'];
                  //echo "<script>alert('$children');</script>";
                  echo "<option value='$children_id'>$children</option>";
                }
                ?>
              </select>
              <script>

              </script>
              <script type='text/javascript'
                src='https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js'></script>
              <script type='text/javascript'>
                if (document.getElementById('pageLanguage').getAttribute('data-lan') == "Chinese") {
                  var noChoiceChoose = "沒有可用選項";
                  var itemSelectChocie = "按下進行選擇";
                } else {
                  var noChoiceChoose = "There is no other choice."
                  var itemSelectChocie = "Press to select";
                }
                $(document).ready(function () {



                  var multipleCancelButton = new Choices('#choices-multiple-remove-button', {
                    removeItemButton: true,
                    maxItemCount: 5,
                    searchResultLimit: 5,
                    renderChoiceLimit: 5,
                    noChoicesText: noChoiceChoose,
                    itemSelectText: itemSelectChocie
                  });


                });
              </script>
              <script type='text/javascript'>
                var myLink = document.querySelector('a[href="#"]');
                myLink.addEventListener('click', function (e) {
                  e.preventDefault();
                });
              </script>
            </div>

            <div class="form-group">
              <label for="specialNeed">
                <?php echo $pageLanguage["Special Need"]; ?>
              </label>
              <textarea class="form-control" id="specialNeed" name="specialNeed" rows="4"></textarea>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">
                <?php echo $pageLanguage["Submit"]; ?>
              </button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <?php echo $pageLanguage["Close"]; ?>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>


  <!-- Organization -->
  <div class="modal fade" id="organization" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="title">
            <?php echo $pageLanguage["Upload Execl File"]; ?>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!--
          <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                <label id="edit_data">Remaining number of bookings! - 20</label>  
          </div>-->

          <form action="function/createBooking.php" method="POST">
            <input type="hidden" id="organization_eventId" name="eventId" class="form-control" />
            <div class="card">
              <div class="card-header"><b>
                  <?php echo $pageLanguage["Select Excel File"]; ?>
                </b></div>
              <div class="card-body">
                <br>
                <a href="execl/wepark_booking.xlsx">
                  <?php echo $pageLanguage["Download sample Excel File"]; ?>
                </a></br></br>
                <div class="row">
                  <div class="col">
                    <input class="form-controlform-control" type="file" id="excel_file" accept=".xlsx" required>
                  </div>
                </div>

              </div>
            </div>

            <div class="card">
              <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <?php echo $pageLanguage["Reservable number of people"]; ?>
                  <span class="badge bg-primary rounded-pill" id="edit_data"></span>
                </li>
              </ul>
            </div>

            <div id="excel_data" class="mt-5"></div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">
                <?php echo $pageLanguage["Submit"]; ?>
              </button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <?php echo $pageLanguage["Close"]; ?>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>


  <!-- Calendar -->
  <script>
    if (document.getElementById('pageLanguage').getAttribute('data-lan') == "Chinese") {
      var lan = "zh-tw";
      var myToday = "今天";
      var eventName = "活動名: ";
      var ReservableNumberOfPeople = "已預約人數: ";
      var noChoiceChoose = "沒有可用選項";
    } else {
      var lan = "en";
      var myToday = "Today";
      var eventName = "Event Name: ";
      var ReservableNumberOfPeople = "Reservable number of people: ";
      var noChoiceChoose = "There is no other choice."
    }

    document.addEventListener('DOMContentLoaded', function () {

      var calendarEl = document.getElementById('calendar');



      var calendar = new FullCalendar.Calendar(calendarEl, {


        contentHeight: 700,
        headerToolbar: {
          left: 'prev next today',
          center: 'title',
          right: null
        },
        navLinks: false, // can click day/week names to navigate views
        selectable: true,
        selectMirror: false,
        displayEventTime: false,


        locale: lan,
        buttonText: {
          today: myToday
        },
        select: function (arg) {
          /*var title = prompt('Event Title:');
          if (title) {
            calendar.addEvent({
              title: title,
              start: arg.start,
              end: arg.end,
              allDay: arg.allDay
            })
          }
          calendar.unselect()*/
        },
        eventClick: function (arg) {
          $('input').val("");
          $('#eventId').val(arg.event.extendedProps.eventId);
          var startTime = moment(arg.event.start).format("YYYY-MM-DD, HH:mm"); //YYYY-MM-DD,hh:mmTZD
          if (!moment(arg.event.end).isValid()) {
            $('#end_time').val(startTime);
          } else {
            $('#end_time').val(moment(arg.event.end).format("YYYY-MM-DD, HH:mm"));
          }
          console.log(arg);
          //e.preventDefault();
          //$("#content").html($(this).data("title"));
          var id = $(this).data('id');
          if (arg.event.backgroundColor != "red") {
            //$('#myModal').data('id', id).modal('show');
            var type = '<?php echo $_SESSION['type'] ?>';
            if (type == "public_user") {
              $('#myModal').data('id', id).modal('show');
              $('#eventId').val(arg.event.extendedProps.eventId);
            } else if (type == "organization") {
              $('#organization').data('id', id).modal('show');
              $('#organization_eventId').val(arg.event.extendedProps.eventId);
              console.log(arg.event.extendedProps.eventId);
            }
          }
          /*else if(arg.event.backgroundColor !="blue"){            
                      $('#myModal').data('id', id).modal('show');
                      var startTime = moment(arg.event.start).format("YYYY-MM-DD, hh:mm"); //YYYY-MM-DD,hh:mmTZD
                                
                    }*/
          $('#content').html(eventName + arg.event.title);
          $('#start_time').val(startTime);
          $('#price').val("HKD $ " + arg.event.extendedProps.price);
          console.log("id: " + $('#eventId').val());
          $.ajax({
            url: "./function/getEventData.php?eventId=" + $('#eventId').val(),
            method: "GET",
            dataType: "json",
            success: function (res) {
              console.log(res[0].sum);
              $data = res[0].sum > 0 ? res[0].sum : 0;
              $data2 = arg.event.extendedProps.maxParticipiants;
              //$("#edit_data").html(res[0].sum>0?res[0].sum:0+" / "+  arg.event.extendedProps.maxParticipiants);                  
              $("#edit_data").html($data + " / " + $data2);
              //$("#edit_data1").html("Reservable number of people: " + res[0].sum>=0?res[0].sum:0+" / "+  arg.event.extendedProps.maxParticipiants);
              $('#edit_data1').html(ReservableNumberOfPeople + $data + " / " + $data2);
            },
            error: function (err) {

            },

          });
          //document.getElementById("eventId").innerHTML=$('#eventId').val();
          //document.cookie = "eventId=" + $('#eventid').val();
          //alert($('#eventid').val());


          //if (confirm('Are you sure you want to join this event?\n' +arg.event.backgroundColor )) {          }
        },
        onEventUpdate: function (args) {
          var oldEvent = args.oldEvent;
          var start = oldEvent && oldEvent.start ? oldEvent.start : null;
          var oldEventOccurrence = args.oldEventOccurrence;
          var occurrenceStart = oldEventOccurrence && oldEventOccurrence.start ? oldEventOccurrence.start : null;

          // handle recurring events
          if ((start && start < today) || (occurrenceStart && occurrenceStart < today)) {
            inst.updateEvent(oldEvent);
            return false;
          }
        },
        editable: false,
        dayMaxEvents: false, // allow "more" link when too many events
        events: 'function/readDatabase.php'
      });
      calendar.render();
    });
  </script>


  <!-- Upload Excel -->
  <script type="text/javascript">
    const excel_file = document.getElementById('excel_file');
    excel_file.addEventListener('change', (event) => {
      if (!['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'].includes(event.target.files[0].type)) {
        document.getElementById('excel_data').innerHTML = '<div class="alert alert-danger">Only .xlsx or .xls file format are allowed</div>';
        excel_file.value = '';
        return false;
      }
      var reader = new FileReader();
      reader.readAsArrayBuffer(event.target.files[0]);
      reader.onload = function (event) {
        var data = new Uint8Array(reader.result);
        var work_book = XLSX.read(data, {
          type: 'array'
        });
        var sheet_name = work_book.SheetNames;
        var sheet_data = XLSX.utils.sheet_to_json(work_book.Sheets[sheet_name[0]], {
          header: 1
        });

        if (sheet_data.length > 0) {
          var table_output = '<table class="table table-striped table-bordered">';
          var tableHeaderChinese = ["名字", "姓氏", "年齡", "性別", "家長聯繫電話"];
          for (var row = 0; row < sheet_data.length; row++) {

            //loop the header if row is 0
            if (row == 0) {
              for (var col = 0; col < sheet_data[row].length; col++) {
                if (document.getElementById('pageLanguage').getAttribute('data-lan') == "Chinese") {
                  table_output += '<th>' + tableHeaderChinese[col] + '</th>';
                } else {
                  table_output += '<th>' + sheet_data[row][col] + '</th>';
                }
              }
            } else {
              table_output += '<td>' + sheet_data[row][0] + '</td>';
              table_output += '<td>' + sheet_data[row][1] + '</td>';
              table_output += '<td>' + sheet_data[row][2] + '</td>';
              table_output += '<td>' + sheet_data[row][3] + '</td>';
              table_output += '<td>' + sheet_data[row][4] + '</td>';

            }
            if (typeof sheet_data[row][0] === "undefined") {
              break;
            }
            //tbody content
            table_output += '<input type="hidden" class="firstname" name="firstName[]" value="' + sheet_data[row][0] + '">';
            table_output += '<input type="hidden" name="lastName[]" value="' + sheet_data[row][1] + '">';
            table_output += '<input type="hidden" name="age[]" value="' + sheet_data[row][2] + '">';
            table_output += '<input type="hidden" name="gender[]" value="' + sheet_data[row][3] + '">';
            table_output += '<input type="hidden" name="contact_phone[]" value="' + sheet_data[row][4] + '">';

            //console.log(sheet_data[row][0]);
            //get eventID in cookie
            <?php
            //$_SESSION['eventId'] = $_COOKIE['eventId'];
            ?>
            table_output += '</tr>';


          }
          table_output += '</table>';

          document.getElementById('excel_data').innerHTML = table_output;
          console.log(document.querySelectorAll("input[class=firstname]"))
        }
        //excel_file.value = '';
      }
      $(".modal").on('hidden.bs.modal', function () {
        document.getElementById('excel_data').innerHTML = "";
      });
    });
  </script>

  <!--
  <script type="text/javascript">
    $('button#check').on('click', function(e) {
      e.preventDefault();
      var id = $(this).data('id');
      $('#myModal').data('id', id).modal('show');
      $("#content").html($(this).data("title"));
    });
  </script>
  -->

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous"></script>

  <script src='assets/dist/index.global.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
  <script src="assets/js/dashboard.js"></script>

  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js'></script>
  <script src='https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/air-datepicker/2.2.3/js/datepicker.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/air-datepicker/2.2.3/js/i18n/datepicker.en.js'></script>
  <script src="assets/js/script.js"></script>

  <?php
  include "non-function/library_js.php"
    ?>

</body>


</html>
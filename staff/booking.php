<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>


  <!-- Calendar CSS -->
  <!-- Bootstrap core CSS -->
  <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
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
  <link href="../assets/css/dashboard.css" rel="stylesheet">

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
  ?>

  <!-- calendar -->

  <main id="main" class="main">
    <div class="card" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body"></br>
        <div id='calendar'></div>
        </br>
        <div class="text-right">
          <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input" id="enableSwitch">
            <label class="custom-control-label" for="enableSwitch" id="txtSwitch">Disable to move time-slot</label>
          </div>
        </div>
      </div>
    </div>
  </main>



  <script>
    $(document).ready(function () {
      //x = getCookie("txtSwitch");
      console.log("txtSwitch:" + getCookie("txtSwitch"));
      if (getCookie("txtSwitch") == "true") {
        $("#enableSwitch").attr('checked', true);
        $("#txtSwitch").empty().append("Enable to move time-slot");
      } else {
        $("#enableSwitch").attr('checked', false);
        $("#txtSwitch").empty().append("Disable to move time-slot");
      }

    });

    $('#enableSwitch').click(function () {
      if (document.getElementById('enableSwitch').checked) {
        document.cookie = "txtSwitch=true";
        $("#txtSwitch").empty().append("Enable to move time-slot");
      } else {
        document.cookie = "txtSwitch=false";
        $("#txtSwitch").empty().append("Disable to move time-slot");
      }
      location.reload();
    });

    //read cookie
    function getCookie(cookieName) {
      let cookie = {};
      document.cookie.split(';').forEach(function (el) {
        let [key, value] = el.split('=');
        cookie[key.trim()] = value;
      })
      return cookie[cookieName];
    }
  </script>
  </div>
  </div>

  <!--Create time slog-->
  <div class="modal fade" id="create_timeslog" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="title">Add Time Slot</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="function/createTimeslot.php" method="POST">
            <label for="date">Event Date</label>
            <input type="text" id="date" name="date" class="form-control" disabled /><br />
            <input type="hidden" id="date" name="date" /><br />
            <div class="row">
              <div class="col">
                <button class="btn btn-primary" role="button" id="am">Default A.M. Session</button>
              </div>
              <div class="col">
                <button class="btn btn-primary" role="button" id="pm">Default P.M. Session</button>
              </div>
            </div>

            <div class="row">
              <div class="col">
                <label for="startTime">Start time</label>
                <input type="time" id="startTime" name="startTime" class="form-control" required /><br />
              </div>
              <div class="col">
                <label for="endTime">End time</label>
                <input type="time" id="endTime" name="endTime" class="form-control" required /><br />
              </div>
            </div>

            <div class="row">
              <div class="col">
                <label for="participiants">Participiants</label>
                <input type="number" id="participiants" name="participiants" class="form-control" min="0"
                  required /><br />
              </div>

              <div class="col">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" class="form-control" min="0" required /><br />
              </div>
            </div>

            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Confirm</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!--Edit time slog-->
  <div class="modal fade" id="edit_timeslog" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="title">Edit Time Slot</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="function/editTimeslot.php" method="POST">
            <label for="edit_date">Event Date</label><br />
            <input type="text" id="edit_date" name="edit_date" class="form-control" disabled /><br />
            <input type="hidden" id="edit_date" name="edit_date" class="form-control" />
            <input type="hidden" id="eventId" name="eventId" class="form-control" />
            <!--store old data-->

            <input type="hidden" id="pre_edit_date" name="pre_date" class="form-control" />
            <input type="hidden" id="pre_startTime" name="pre_startTime" class="form-control" />
            <input type="hidden" id="pre_endTime" name="pre_endTime" class="form-control" />
            <input type="hidden" id="pre_participiants" name="pre_participiants" class="form-control" />
            <input type="hidden" id="pre_price" name="pre_price" class="form-control" />

            <div class="row">
              <div class="col">
                <label for="edit_startTime">Start time</label>
                <input type="time" id="edit_startTime" name="edit_startTime" class="form-control" require /><br />
              </div>
              <div class="col">
                <label for="edit_endTime">End time</label>
                <input type="time" id="edit_endTime" name="edit_endTime" class="form-control" require /><br />
              </div>

            </div>

            <div class="row">
              <div class="col">
                <label for="edit_participiants">Participiants</label>
                <input type="number" id="edit_participiants" name="edit_participiants" min="0"
                  class="form-control" /><br />
              </div>

              <div class="col">
                <label for="edit_price">Price</label>
                <input type="number" id="edit_price" name="edit_price" min="0" class="form-control" /><br />
              </div>
              <div class="col">
                <label for="edit_data">Reserved</label>
                <input type="text" id="edit_data" name="edit_data" class="form-control" disabled /><br />
                <p id="edit_data"></p>
              </div>
            </div>
            <div class="row">
              <button type="button" class="btn btn-danger" id="buttonCancel">Cancel This Time Slot</button><br />
              <script>
                $("button#buttonCancel").click(function () {
                  //alert($('input#eventId').val());
                  let text = "Are you sure to delete this Time Slot?";
                  if (confirm(text) == true) {
                    $.ajax({
                      url: "./function/editTimeslot.php?eventId=" + $('input#eventId').val(),
                      method: "GET",
                      dataType: "json",
                      success: function (res) { },
                      error: function (err) { }
                    });
                    location.reload();
                  }
                });
                $(function () {
                  $('time').timepicker({
                    use24hours: true
                  });
                });
              </script>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" id="editSubmit">Confirm</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Calendar -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      //var cookieValue = $.cookie('txtSwitch'); 
      //var cookieValue = '<%= Cookie["txtSwitch"] %>';
      var btnAm = document.getElementById("am");
      var btnPm = document.getElementById("pm");
      var startTime = document.getElementById("startTime");
      var endTime = document.getElementById("endTime");
      btnAm.addEventListener("click", function (e) {
        e.preventDefault();
        startTime.value = "09:00"
        endTime.value = "11:00"
      })
      btnPm.addEventListener("click", function (e) {
        e.preventDefault();
        startTime.value = "13:00"
        endTime.value = "15:00"
      })
      if (getCookie("txtSwitch") == "true") {
        cookieValue = true;
      } else {
        cookieValue = false;
      }
      //cookieValue  = false;
      let draggableEl = document.getElementById('mydraggable');
      var calendarEl = document.getElementById('calendar');

      var calendar = new FullCalendar.Calendar(calendarEl, {

        contentHeight: 700,
        headerToolbar: {
          left: 'prev next today',
          center: 'title',
          right: null
          //right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        navLinks: false, // can click day/week names to navigate views
        selectable: true,
        selectMirror: false,
        displayEventTime: false,
        select: function (arg) {
          $('#create_timeslog').modal('show');
          $('input').val("");
          $('input#date').val(moment(arg.start).format("YYYY-MM-DD"));
          $('#participiants').val(120)
          $("#price").val(250)
        },
        eventClick: function (arg) {
          eventId = arg.event.extendedProps.eventId;
          console.log(arg.event.start);
          console.log(arg.event.end);
          //alert(arg.event.start);

          eventData = $.ajax({
            url: "./function/getEventData.php?eventId=" + eventId,
            method: "GET",
            dataType: "json",
            success: function (res) {
              $('input').val("");
              $('#edit_timeslog').modal('show');
              $('input#edit_date').val(moment(arg.event.start).format("YYYY-MM-DD"));
              $('input#edit_startTime').val(moment(arg.event.start).format("HH:mm"));
              $('input#edit_endTime').val(moment(arg.event.end).format("HH:mm"));
              $('input#edit_participiants').val(res[0].maxParticipiants);
              $('input#edit_price').val(res[0].price);
              $('input#edit_data').val(res[0].sum > 0 ? res[0].sum : 0);
              $('input#eventId').val(eventId);
              $('input#pre_date').val(moment(arg.event.start).format("YYYY-MM-DD"));
              $('input#pre_startTime').val(moment(arg.event.start).format("HH:mm"));
              $('input#pre_endTime').val(moment(arg.event.end).format("HH:mm"));
              $('input#pre_participiants').val(res[0].maxParticipiants);
              $('input#pre_price').val(res[0].price);
            },
            error: function (err) {

            },
          });


        },
        eventDrop: function (arg) {
          eventId = arg.event.extendedProps.eventId;
          eventData = $.ajax({
            url: "./function/getEventData.php?eventId=" + eventId,
            method: "GET",
            dataType: "json",
            success: function (res) {
              $('input#edit_date').val(moment(arg.event.start).format("YYYY-MM-DD"));
              $('input#edit_startTime').val(moment(arg.event.start).format("HH:mm"));
              $('input#edit_endTime').val(moment(arg.event.end).format("HH:mm"));
              $('input#edit_participiants').val(res[0].maxParticipiants);
              $('input#edit_price').val(res[0].price);
              $('input#eventId').val(eventId);

              console.log(moment(arg.event.start).format("YYYY-MM-DD"));
              console.log(moment(arg.event.start).format("HH:mm"));
              console.log(moment(arg.event.end).format("HH:mm"));
              console.log(res[0].maxParticipiants);
              console.log(res[0].price);

              var date = moment(arg.event.start).format("YYYY-MM-DD");
              var startTime = moment(arg.event.start).format("HH:mm");
              var endTime = moment(arg.event.end).format("HH:mm");
              var participiants = res[0].maxParticipiants;
              var price = res[0].price;
              if (endTime > startTime) {
                console.log("yes");
              } else {
                console.log("no");
              }
              $.ajax({
                url: "./function/editTimeslot.php",
                method: "GET",
                dataType: "json",
                data: {
                  'eventId': eventId,
                  'edit_date': date,
                  'edit_startTime': startTime,
                  'edit_endTime': endTime,
                  'edit_participiants': participiants,
                  'edit_price': price
                },
                success: function (res) {
                  //fc-event-time time class
                  console.log(res + "\nsuccess");
                },
                error: function (err) {
                  console.log(err);
                  //alert("update fail!") ; 
                },

              });
              /*$.ajax({
                url:"./function/editTimeslot.php?eventId="+eventId+"&edit_date="+date+"&edit_startTime="+startTime+"&edit_endTime="+endTime+"&edit_participiants="+participiants+"&edit_price="+price,
                method:"GET",
                dataType:"json",
                success:function(res){
                  //fc-event-time time class
                  console.log(res+"\nsuccess");
                }
                ,
                error:function(err){        
                  console.log(err);
                  //alert("update fail!") ; 
                },

              });*/

              //$('#editSubmit').click();
            },
            error: function (err) {

            },
          });

        },
        onEventUpdate: function (args) {
          var oldEvent = args.oldEvent;
          var start = oldEvent && oldEvent.start ? oldEvent.start : null;
          var oldEventOccurrence = args.oldEventOccurrence;
          var occurrenceStart = oldEventOccurrence && oldEventOccurrence.start ? oldEventOccurrence.start : null;

          // handle recurring events
          if ((start && start < today) || (occurrenceStart && occurrenceStart < today)) {
            inst.updateEvent(oldEvent);
            alert("123");
            return false;
          }
          alert("123");
        },
        editable: cookieValue,
        dayMaxEvents: false, // allow "more" link when too many events
        events: 'function/readDatabase.php'
      });
      calendar.render();
      //new Draggable(draggableEl);
    });
  </script>



  <!-- JavaScript 文件是可选的。从以下两种建议中选择一个即可！ -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous"></script>
  <!-- 选项 1：jQuery 和 Bootstrap 集成包（集成了 Popper） -->

  <script src='../assets/dist/index.global.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
  <script src="../assets/js/dashboard.js"></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js'></script>
  <script src='https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/air-datepicker/2.2.3/js/datepicker.js'></script>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/air-datepicker/2.2.3/js/i18n/datepicker.en.js'></script>
  <script src="../assets/js/script.js"></script>

  <?php
  include "non-function/library_js.php"
    ?>

</body>

</html>
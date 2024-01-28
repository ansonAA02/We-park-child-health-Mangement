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
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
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

  .fullBody{
  }

  @media only screen and (max-width: 1040px) {
      .fc-event-title {
        display:none;
      }
    }

    /* For screens with a minimum width of 1600px */
    @media only screen and (min-width: 1041px) {
      .fc-event-title {
        display:block;
      }
    }
</style>

<body>

  <?php
  //include 'non-function/navbar.php';

  $pageEnglish=array(
    "Available"=>"Available",
    "Disabled or Full"=>"Disabled or Full",


    //booking form
    "Booking"=>"Booking",
    "Event Name"=>"Event Name:",
    "Reservable number of people"=>"Reservable number of people:",
    "Start Time"=>"Start Time",
    "End Time"=>"End Time",
    "Price"=>"Price",
    "Select Child"=>"Select Child",
    "Special Need"=>"Special Need",
    "Submit"=>"Submit",
    "Close"=>"Close",

    //Organization
    "Upload Execl File"=>"Upload Execl File",
    "Select Excel File"=>"Select Excel File",
    "Download sample Excel File"=>"Download sample Excel File"
  );

  $pageChinese=array(
    "Available"=>"可用",
    "Disabled or Full"=>"不適用或已滿",
    "Booking"=>"預約",
    "Event Name"=>"活動名稱：",
    "Reservable number of people"=>"可預訂人數：",
    "Start Time"=>"開始時間",
    "End Time"=>"結束時間",
    "Price"=>"價格",
    "Select Child"=>"選擇孩子",
    "Special Need"=>"特殊需求",
    "Submit"=>"提交",
    "Close"=>"關閉",

     //Organization
     "Upload Execl File"=>"上傳Excel檔案",
     "Select Excel File"=>"選擇Excel檔案",
     "Download sample Excel File"=>"下載範例Excel檔案"
  );

  $pageLanguage = $pageEnglish;
  if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
           $pageLanguage = $pageEnglish;
  }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
          $pageLanguage = $pageChinese;
  }
  ?>

  <!-- calendar -->
  <center>
    <input type="hidden" id="pageLanguage"  data-lan="<?php echo  isset($_SESSION['Language']) ? $_SESSION['Language'] : 'English'; ?>"/>
    <div class="card fullBody" style="max-width: 1500px;margin: 0 auto; margin-top: 50px;">
        <div class="card-body"></br>
          <div id='calendar'></div>
          </br>
          <div class="text-right">
            <div>
              <span class="badge badge-pill badge-primary"> </span><?php echo $pageLanguage["Available"];?></br>
              <span class="badge badge-pill badge-danger"> </span><?php echo $pageLanguage["Disabled or Full"];?>
            </div>
          </div>
        </div>
    </div>
    <div class="card fullBody" style="max-width: 1500px;margin: 0 auto; margin-top: 50px;">
        <div class="card fullBody" style="width: 800px;height:900px; margin: 0 auto; margin-top: 50px;margin-bottom: 50px; background-color:rgb(144, 238, 144);">
        <div class="card fullBody" style="width: 700px;height:800px; margin: 0 auto; margin-top: 50px;margin-bottom: 50px; background-color:rgb(144, 238, 144);border: 2px solid #fff;">
            <div style="text-align:left">a<div>
        </div>
        </div>
    </div>

    </div>


  <!-- Calendar -->
  <script>
      if(document.getElementById('pageLanguage').getAttribute('data-lan')=="Chinese"){
         var lan = "zh-tw";
         var myToday = "今天";
         var eventName="活動名: ";
         var ReservableNumberOfPeople="可預約人數: ";
         var noChoiceChoose="沒有可用選項";
      }else{
        var lan = "en";
        var myToday = "Today";
        var eventName="Event Name: ";
        var ReservableNumberOfPeople="Reservable number of people: ";
        var noChoiceChoose = "There is no other choice."
      }
    
    document.addEventListener('DOMContentLoaded', function() {
    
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
        select: function(arg) {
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
        eventClick: function(arg) {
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
              $('#myModal').data('id', id).modal('show');
              $('#eventId').val(arg.event.extendedProps.eventId);
            
          }
          /*else if(arg.event.backgroundColor !="blue"){            
                      $('#myModal').data('id', id).modal('show');
                      var startTime = moment(arg.event.start).format("YYYY-MM-DD, hh:mm"); //YYYY-MM-DD,hh:mmTZD
                                
                    }*/
          $('#content').html(eventName+ arg.event.title);
          $('#start_time').val(startTime);
          $('#price').val("HKD $ " + arg.event.extendedProps.price);
          console.log("id: "+$('#eventId').val());
          $.ajax({
                url: "./function/getEventData.php?eventId="+$('#eventId').val(),
                method: "GET",
                dataType: "json",
                success: function(res) {
                  console.log(res[0].sum);
                  $data =  res[0].sum>0?res[0].sum:0;
                  $data2 = arg.event.extendedProps.maxParticipiants;
                  //$("#edit_data").html(res[0].sum>0?res[0].sum:0+" / "+  arg.event.extendedProps.maxParticipiants);                  
                  $("#edit_data").html($data + " / " + $data2);
                  //$("#edit_data1").html("Reservable number of people: " + res[0].sum>=0?res[0].sum:0+" / "+  arg.event.extendedProps.maxParticipiants);
                  $('#edit_data1').html(ReservableNumberOfPeople + $data + " / " + $data2);
                },
                error: function(err) {

                },

            });
          //document.getElementById("eventId").innerHTML=$('#eventId').val();
          //document.cookie = "eventId=" + $('#eventid').val();
          //alert($('#eventid').val());


          //if (confirm('Are you sure you want to join this event?\n' +arg.event.backgroundColor )) {          }
        },
        onEventUpdate: function(args) {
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


  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

  <script src='assets/dist/index.global.js'></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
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
</center>

</body>


</html>
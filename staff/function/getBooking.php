<?php
session_start();
include "../non-function/library_css.php";
include "conn.php";

$button = "";
if (isset($_SESSION['email'])) {
  $sql = "SELECT * FROM user WHERE email='$_SESSION[email]'";
  $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
  $rc = mysqli_fetch_assoc($rs);
  if (isset($rc["type"]) && $rc['type'] == "staff") {
    //add button for staff to complete the booking
    $button = "<input type='button' class='btn btn-success' value='Complete' onclick='redirect()'/>    
    <script>
      function redirect() {
        //alert('Hello world!');
        location.href = window.location.href+\"&complete=T\";
      }
    </script>
    ";
    //change booking status to 'Completed' when get complete
    if (isset($_GET['complete'])) {
      $sql = "UPDATE `booking` SET `bookingStatus`='Completed' WHERE bookingId = '$_GET[bookingId]'";
      $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    }
  }

}

if (isset($_GET["bookingId"])) {
  $id = $_GET['bookingId'];
  //decode    
  //$sql ="SELECT start, end,bookingId FROM `booking`, `events` WHERE booking.bookingId='$id' AND booking.eventId=events.eventId AND isCancel='F';";
  $sql = "SELECT * FROM `booking`, user,events WHERE booking.email=user.email AND booking.bookingId='$id' AND booking.eventId=events.eventId AND isCancel='F' AND genQRcode='T'";
  $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
  $rc = mysqli_fetch_assoc($rs);
  $isPaid = $rc["IsPaid"];
  if (mysqli_num_rows($rs) > 0) {
    if ($rc['type'] == "public_user") {
      $sql2 = "SELECT * FROM `booking`, user, events, public_user WHERE booking.email=user.email AND booking.bookingId='$id' AND booking.eventId=events.eventId AND isCancel='F' AND public_user.email=user.email";
      $rs2 = mysqli_query($conn, $sql2) or die(mysqli_error($conn));
      while ($rc2 = mysqli_fetch_assoc($rs2)) {
        $fullName = $rc2['first_name'] . " " . $rc2['last_name'];
        $phone = $rc2['phone'];
      }
    } else if ($rc['type'] == "organization") {
      $sql2 = "SELECT * FROM `booking`, user,events,organization WHERE booking.email=user.email AND booking.bookingId='$id' AND booking.eventId=events.eventId AND isCancel='F' AND organization.email=user.email";
      $rs2 = mysqli_query($conn, $sql2) or die(mysqli_error($conn));
      while ($rc2 = mysqli_fetch_assoc($rs2)) {
        $fullName = $rc2['name'];
        $phone = $rc2['phone'];
      }
    }
    date_default_timezone_set("Asia/Hong_Kong");
    $startDate = date_format(date_create($rc['start']), "Y/m/d");
    $time_stamp = strtotime(date("Y-m-d H:i:s"));
    //
    $time_stamp += 3600;
    $time_stamp = date('Y-m-d H:i:s', $time_stamp);

    $body = "
        <div class='card-body'>
          <div class='tab-content' style='width: 100%'>

            <div class='tab-pane fade show active profile-overview' id='profile-overview' role='tabpanel'>
              
              <h5 class='card-title'>Profile Details</h5>
              <div class='row'>
              <div class='col-lg-3 col-md-3 label '>Is Paid</div>
              <div class='col-lg-9 col-md-8'>$isPaid</div>
            </div>
              <div class='row'>
                <div class='col-lg-3 col-md-3 label '>Full Name</div>
                <div class='col-lg-9 col-md-8'>$fullName</div>
              </div>

              <div class='row'>
                <div class='col-lg-3 col-md-4 label'>Phone</div>
                <div class='col-lg-9 col-md-8'>$phone</div>
              </div>

              <div class='row'>
                <div class='col-lg-3 col-md-4 label'>Email</div>
                <div class='col-lg-9 col-md-8'>$rc[email]</div>
              </div>

              <div class='row'>
                <div class='col-lg-3 col-md-4 label'>Time slot</div>
                <div class='col-lg-9 col-md-8'>$startDate, $rc[title]</div>
              </div>
              <div class='row'>
                <div class='col-lg-3 col-md-4 label'>Participiants</div>
                <div class='col-lg-9 col-md-8'>$rc[number]</div>
              </div>
          </div>
        </div>
          ";

    if (($rc['start'] < $time_stamp && $time_stamp < $rc['end']) || $isPaid == "T") {
      echo "<img src='http://$_SERVER[HTTP_HOST]/FYP/assets/img/approve.jpg' width='100%'> 
            $body
            $button
            ";
    } else {
      echo "<img src='http://$_SERVER[HTTP_HOST]/FYP/assets/img/reject.png' width='100%' >
            $body
            ";
    }

  } else {
    echo "<p>It appears that an error has occurred. Please get in touch with <font color='blue'>wepark@wepark.com</font> so we can resolve the issue</p><!--<a href='wepark@wepark.com'>wepark@wepark.com</a>-->";
  }
}
?>
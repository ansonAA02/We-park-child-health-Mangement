<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker3.min.css">
  <script
    src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>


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

  //$test = $_SESSION['name'];
  //echo "<script>alert('$test')</script>";
  ?>

  <!-- Content -->
  <main id="main" class="main">

    <div class="pagetitle">
      <h1 style="max-width: 1500px;margin: 0 auto;">Booking Report</h1>
    </div><!-- End Page Title -->

    <?php
    include 'function/conn.php';

    $sql = "select count(*) as january from booking INNER JOIN events on booking.eventId = events.eventId where month(start)='1' and booking.eventId = events.eventId;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $january = $rc['january'];

    $sql = "select count(*) as february from booking INNER JOIN events on booking.eventId = events.eventId where month(start)='2' and booking.eventId = events.eventId;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $february = $rc['february'];

    $sql = "select count(*) as march from booking INNER JOIN events on booking.eventId = events.eventId where month(start)='3' and booking.eventId = events.eventId;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $march = $rc['march'];

    $sql = "select count(*) as april from booking INNER JOIN events on booking.eventId = events.eventId where month(start)='4' and booking.eventId = events.eventId;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $april = $rc['april'];

    $sql = "select count(*) as may from booking INNER JOIN events on booking.eventId = events.eventId where month(start)='5' and booking.eventId = events.eventId;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $may = $rc['may'];

    $sql = "select count(*) as june from booking INNER JOIN events on booking.eventId = events.eventId where month(start)='6' and booking.eventId = events.eventId;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $june = $rc['june'];

    $sql = "select count(*) as july from booking INNER JOIN events on booking.eventId = events.eventId where month(start)='7' and booking.eventId = events.eventId;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $july = $rc['july'];

    mysqli_close($conn);
    ?>

    <section class="section dashboard" style="max-width: 1500px;margin: 0 auto;">
      <div>From<span><input type="month" class="form-control" id="fromDate" name="date"></span>
        <div>To<span><input type="month" class="form-control" id="toDate" name="date"></span>

        </div>
        <script>
          
        </script>


        <div class="row">

          <!-- Left side columns -->
          <div class="col-lg-8">
            <div class="row">

              <!-- Reports -->
              <div class="col-12">
                <div class="card">
                  <div class="card-body" style="background-color: white;">
                    <h5 class="card-title">Monthly Booking Report</h5>
                    <!-- Line Chart -->
                    <canvas id="lineChart"
                      style="max-height: 400px; display: block; box-sizing: border-box; height: 349px; width: 698px;"
                      width="698" height="349"></canvas>
                    <script>
                      document.addEventListener("DOMContentLoaded", () => {
                        new Chart(document.querySelector('#lineChart'), {
                          type: 'line',
                          data: {
                            labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
                            datasets: [{
                              label: 'Line Chart',
                              data: [
                                <?php
                                echo $january . "," . $february . "," . $march . "," . $april, "," . $may . "," . $june . "," . $july;
                                ?>
                              ],
                              fill: false,
                              borderColor: 'rgb(75, 192, 192)',
                              tension: 0.1
                            }]
                          },
                          options: {
                            scales: {
                              y: {
                                beginAtZero: true
                              }
                            }
                          }
                        });
                      });
                    </script>
                    <!-- End Line CHart -->

                  </div>
                </div>
              </div><!-- End Reports -->

              <!-- Recent Sales -->
              <div class="col-12">
                <div class="card">

                  <div class="card-body" style="background-color: white;">
                    <h5 class="card-title"></h5>

                    <!-- Bar Chart -->
                    <canvas id="barChart"
                      style="max-height: 400px; display: block; box-sizing: border-box; height: 349px; width: 698px;"
                      width="698" height="349"></canvas>
                    <script>
                      document.addEventListener("DOMContentLoaded", () => {
                        new Chart(document.querySelector('#barChart'), {
                          type: 'bar',
                          data: {
                            labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],
                            datasets: [{
                              label: 'Bar Chart',
                              data: [<?php
                              echo $january . "," . $february . "," . $march . "," . $april, "," . $may . "," . $june . "," . $july;
                              ?>],
                              backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(255, 159, 64, 0.2)',
                                'rgba(255, 205, 86, 0.2)',
                                'rgba(75, 192, 192, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(153, 102, 255, 0.2)',
                                'rgba(201, 203, 207, 0.2)'
                              ],
                              borderColor: [
                                'rgb(255, 99, 132)',
                                'rgb(255, 159, 64)',
                                'rgb(255, 205, 86)',
                                'rgb(75, 192, 192)',
                                'rgb(54, 162, 235)',
                                'rgb(153, 102, 255)',
                                'rgb(201, 203, 207)'
                              ],
                              borderWidth: 1
                            }]
                          },
                          options: {
                            scales: {
                              y: {
                                beginAtZero: true
                              }
                            }
                          }
                        });
                      });
                    </script>
                    <!-- End Bar CHart -->

                  </div>
                </div>
              </div><!-- End Recent Sales -->

            </div>
          </div><!-- End Left side columns -->

          <?php
          include 'function/conn.php';

          $sql = "select count(*) as number FROM booking;";
          $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
          $rc = mysqli_fetch_assoc($rs);
          $totalBooking = $rc['number'];

          $sql = "select count(*) as number FROM public_user;";
          $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
          $rc = mysqli_fetch_assoc($rs);
          $totalUser = $rc['number'];

          $sql = "select count(*) as number FROM organization;";
          $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
          $rc = mysqli_fetch_assoc($rs);
          $totalOrganization = $rc['number'];

          $sql = "SELECT sum(rating)/count(rating) as number FROM booking WHERE rating is not null ORDER BY booking.rating DESC";
          $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
          $rc = mysqli_fetch_assoc($rs);
          $rating = number_format($rc['number'], 2);

          mysqli_close($conn);
          ?>

          <!-- Right side columns -->
          <div class="col-lg-4">

            <!-- Sales Card -->
            <div class="card info-card sales-card">

              <div class="card-body" style="background-color: white;">
                <h5 class="card-title">Total Booking</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-bookmark-check"></i>
                  </div>
                  <div class="ps-3">
                    <h6>
                      <?php
                      echo $totalBooking;
                      ?>
                    </h6>
                  </div>
                </div>
              </div>

            </div><!-- End Sales Card -->

            <!-- Revenue Card -->
            <div class="card info-card revenue-card">

              <div class="card-body" style="background-color: white;">
                <h5 class="card-title">Total User Account</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-person-add"></i>
                  </div>
                  <div class="ps-3">
                    <h6>
                      <?php
                      echo $totalUser;
                      ?>
                    </h6>
                  </div>
                </div>
              </div>

            </div><!-- End Revenue Card -->

            <!-- Customers Card -->


            <div class="card info-card customers-card">

              <div class="card-body" style="background-color: white;">
                <h5 class="card-title">Total Organization Account</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-microsoft-teams"></i>
                  </div>
                  <div class="ps-3">
                    <h6>
                      <?php
                      echo $totalOrganization;
                      ?>
                    </h6>
                  </div>
                </div>

              </div>
            </div><!-- End Customers Card -->

            <!-- Rating Card -->
            <div class="card info-card">

              <div class="card-body" style="background-color: white;">
                <h5 class="card-title">Rating</h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center"
                    style="background-color:#e4b4b7">
                    <i class="bi bi-star-fill" style="color:white"></i>
                  </div>
                  <div class="ps-3">
                    <h6>
                      <?php
                      echo $rating . " / 5";
                      ?>
                    </h6>
                  </div>
                </div>

              </div>

            </div><!-- End Revenue Card -->
            <!-- Website Traffic -->
            <div class="card">

              <div class="card-body pb-0" style="background-color: white;">
                <h5 class="card-title">Weekly Booking Report</h5>

                <div id="trafficChart" style="min-height: 400px;" class="echart"></div>

                <?php
                include 'function/conn.php';

                $sql = "SELECT count(*) AS total_monday FROM `booking` inner join events on booking.eventId = events.eventId WHERE DAYOFWEEK(start) = 1 and booking.eventId = events.eventId;";
                $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                $rc = mysqli_fetch_assoc($rs);
                $total_monday = $rc['total_monday'];

                $sql = "SELECT count(*) AS total_tuesday FROM `booking` inner join events on booking.eventId = events.eventId WHERE DAYOFWEEK(start) = 2 and booking.eventId = events.eventId;";
                $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                $rc = mysqli_fetch_assoc($rs);
                $total_tuesday = $rc['total_tuesday'];

                $sql = "SELECT count(*) AS total_wednesday FROM `booking` inner join events on booking.eventId = events.eventId WHERE DAYOFWEEK(start) = 3 and booking.eventId = events.eventId;";
                $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                $rc = mysqli_fetch_assoc($rs);
                $total_wednesday = $rc['total_wednesday'];

                $sql = "SELECT count(*) AS total_thursday FROM `booking` inner join events on booking.eventId = events.eventId WHERE DAYOFWEEK(start) = 4 and booking.eventId = events.eventId;";
                $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                $rc = mysqli_fetch_assoc($rs);
                $total_thursday = $rc['total_thursday'];

                $sql = "SELECT count(*) AS total_friday FROM `booking` inner join events on booking.eventId = events.eventId WHERE DAYOFWEEK(start) = 5 and booking.eventId = events.eventId;";
                $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                $rc = mysqli_fetch_assoc($rs);
                $total_friday = $rc['total_friday'];

                mysqli_close($conn);
                ?>

                <script>
                  document.addEventListener("DOMContentLoaded", () => {
                    echarts.init(document.querySelector("#trafficChart")).setOption({
                      tooltip: {
                        trigger: 'item'
                      },
                      legend: {
                        top: '5%',
                        left: 'center'
                      },
                      series: [{
                        name: 'Booking',
                        type: 'pie',
                        radius: ['40%', '70%'],
                        avoidLabelOverlap: false,
                        label: {
                          show: false,
                          position: 'center'
                        },
                        emphasis: {
                          label: {
                            show: true,
                            fontSize: '18',
                            fontWeight: 'bold'
                          }
                        },
                        labelLine: {
                          show: false
                        },
                        data: [{
                          value: <?php echo $total_monday ?>,
                          name: 'Monday'
                        },
                        {
                          value: <?php echo $total_tuesday ?>,
                          name: 'Tuesday'
                        },
                        {
                          value: <?php echo $total_wednesday ?>,
                          name: 'Wednesday '
                        },
                        {
                          value: <?php echo $total_thursday ?>,
                          name: 'Thursday '
                        },
                        {
                          value: <?php echo $total_friday ?>,
                          name: 'Friday '
                        }
                        ]
                      }]
                    });
                  });
                </script>

              </div>
            </div><!-- End Website Traffic -->
            <!-- End Right side columns -->

          </div>
    </section>


  </main>
  <!-- End Content -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <?php
  include "non-function/library_js.php"
    ?>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <script src="./assets/js/moment.js"></script>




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

    <section class="section dashboard" style="max-width: 1500px;margin: 0 auto;">
      <div class="card" style="background-color:white">
        <div class="card-body">
          <h5 class="card-title">Dates</h5>
          <div class="d-flex   align-items-center">
            <label for="fromDate">From</label><span><input type="month" class="form-control" id="fromDate" name="date"
                min=""></span>
            <label for="toDate">To</label><span><input type="month" class="form-control" id="toDate" name="date"
                min=""></span>
          </div>
        </div>
      </div>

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
                  <div id="lineChart"><!--<canvas id="lineChart"
                        style="max-height: 400px; display: block; box-sizing: border-box; height: 349px; width: 698px;"
                        width="698" height="349"></canvas>--></div>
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
                  <div id="barChart">
                    <!--<canvas
                        style="max-height: 400px; display: block; box-sizing: border-box; height: 349px; width: 698px;"
                        width="698" height="349"></canvas>-->
                  </div>
                  <!-- End Bar CHart -->

                </div>
              </div>
            </div><!-- End Recent Sales -->

          </div>
        </div><!-- End Left side columns -->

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
                  <h6 id="totalbooking">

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
                  <h6 id="userAccount">

                    <!--                 user                       -->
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
                  <h6 id="organization">
                    <!---------------------Organization------------------------------>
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
                  <h6 id="rating">
                    <!--  rating  -->
                  </h6>
                </div>
              </div>

            </div>

          </div><!-- End Revenue Card -->
          <!-- Website Traffic -->
          <div class="card">

            <div class="card-body pb-0" style="background-color: white;">
              <h5 class="card-title box-sizing:border-box:">Weekly Booking Report</h5>

              <div id="trafficChart" style="min-height: 400px;" class="echarts"></div>
            </div>
          </div><!-- End Website Traffic -->
          <!-- End Right side columns -->

        </div>
    </section>
    <script>

      document.addEventListener("DOMContentLoaded", () => {
        var toDateInput = document.getElementById("toDate");
        var fromDateInput = document.getElementById("fromDate");


        fetch("./function/get_earliest_event_date.php", {
          method: "GET"
        }).then(res => {
          return res.json();
        }).then(data => {
          var currentDate = moment();
          var fromFormattedDate = currentDate.clone().subtract(5, 'months').format("YYYY-MM");
          var toFormattedDate = currentDate.format("YYYY-MM");
          var minDate = moment(data.minDate);
          var maxDate = moment(currentDate)
          var formattedMinDate = minDate.format("YYYY-MM");
          var formattedMaxDate = maxDate.format("YYYY-MM");
          toDateInput.min = formattedMinDate;
          fromDateInput.min = formattedMinDate;
          toDateInput.max = formattedMaxDate;
          fromDateInput.max = formattedMaxDate;
          toDateInput.value = toFormattedDate;

          if (minDate.isAfter(fromDate)) {
            fromDateInput.value = formattedMinDate;
          } else {
            fromDateInput.value = fromFormattedDate;
          }

          display();
        })

        function get_labels(format) {
          labels = [];
          var differenceInMonths = moment(toDateInput.value).diff(fromDateInput.value, 'months');
          var currentMonth = moment(fromDateInput.value)

          for (var i = 0; i <= differenceInMonths; i++) {
            labels.push(currentMonth.format(format));
            currentMonth.add(1, 'month');
          }
          return labels;
        }

        async function fetch_report_data() {
          var toDate = toDateInput.value;
          var fromDate = fromDateInput.value;
          var labels = get_labels("YYYY-MM")
          var formData = new FormData();
          formData.append("labels", labels);
          const get = `fromDate=${fromDate}&toDate=${toDate}`;
          const header = { method: "GET" }
          const [report_booking_res, report_useraccount_res, report_organization_res, report_avgRating_res, report_weekStat_res] = await Promise.all([
            fetch(`./function/get_report_booking.php`, {
              method: "POST",
              body: formData
            }
            ), fetch(`./function/get_report_useraccount.php?${get}`, header),
            fetch(`./function/get_report_organization.php?${get}`, header),
            fetch(`./function/get_report_avgRating.php?${get}`, header),
            fetch(`./function/get_report_weekStat.php?${get}`, header)
          ])
          const report_booking = report_booking_res.json();
          const report_useraccount = report_useraccount_res.text();
          const report_organization = report_organization_res.text();
          const report_avgRating = report_avgRating_res.text();
          const report_weekStat = report_weekStat_res.json();
          return [report_booking, report_useraccount, report_organization, report_avgRating, report_weekStat];
        }

        function display() {


          fetch_report_data().then(([report_booking, report_useraccount, report_organization, report_avgRating, report_weekStat]) => {
            report_booking.then(data => {
              var sum = data.reduce(function (accumulator, currentValue) {
                return parseInt(accumulator) + parseInt(currentValue);
              }, 0);
              document.getElementById("totalbooking").textContent = sum;
              set_lineChart(data)
              set_barChart(data)
            })
            report_useraccount.then(data => document.getElementById("userAccount").textContent = data)
            report_organization.then(data => document.getElementById("organization").textContent = data)
            report_avgRating.then(data => document.getElementById("rating").textContent = `${parseFloat(data).toFixed(2)} / 5`);
            report_weekStat.then(data => set_weekStat(data))
          })
        }
        function set_lineChart(data) {
          labels = get_labels("MMM YYYY");
          var divLineChart = document.getElementById("lineChart");
          divLineChart.innerHTML = ""
          var canvas = document.createElement("canvas");
          canvas.style = "max-height: 400px; display: block; box-sizing: border-box; height: 349px; width: 698px;"
          divLineChart.append(canvas)
          new Chart(canvas, {
            type: 'line',
            data: {
              labels: labels,
              datasets: [{
                label: 'Line Chart',
                data: data,
                fill: true,
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
              }]
            },
            options: {
              maintainAspectRatio: false,
              scales: {
                y: {
                  beginAtZero: true
                }
              }
            }
          });
        }

        function set_barChart(data) {
          var divBarChart = document.getElementById("barChart")
          divBarChart.innerHTML = ""
          var canvas = document.createElement("canvas");
          canvas.style = "max-height: 400px; display: block; box-sizing: border-box; height: 349px; width: 698px;"
          divBarChart.append(canvas);
          var labels = get_labels("MMM YYYY");
          //calculate the dynamic color column
          var round = Math.floor(data.length / 7);
          var remainder = data.length % 7;
          var backgroundColor = [
            'rgba(255, 99, 132, 0.2)',
            'rgba(255, 159, 64, 0.2)',
            'rgba(255, 205, 86, 0.2)',
            'rgba(75, 192, 192, 0.2)',
            'rgba(54, 162, 235, 0.2)',
            'rgba(153, 102, 255, 0.2)',
            'rgba(201, 203, 207, 0.2)'
          ]
          var borderColor = [
            'rgb(255, 99, 132)',
            'rgb(255, 159, 64)',
            'rgb(255, 205, 86)',
            'rgb(75, 192, 192)',
            'rgb(54, 162, 235)',
            'rgb(153, 102, 255)',
            'rgb(201, 203, 207)'
          ]
          var calculatedBackgroundColor = [];
          var calculatedBorderColor = [];

          for (var i = 0; i < round; i++) {
            calculatedBackgroundColor = calculatedBackgroundColor.concat(backgroundColor)
            calculatedBorderColor = calculatedBorderColor.concat(borderColor);
          }
          for (var i = 0; i < remainder; i++) {
            calculatedBackgroundColor.push(backgroundColor[i]);
            calculatedBorderColor.push(borderColor[i]);
          }
          new Chart(canvas, {
            type: 'bar',
            data: {
              labels: labels,
              datasets: [{
                label: 'Bar Chart',
                data: data,
                backgroundColor: calculatedBackgroundColor,
                borderColor: calculatedBorderColor,
                borderWidth: 1
              }]
            },
            options: {
              maintainAspectRatio: false,
              scales: {
                y: {
                  beginAtZero: true
                }
              }
            }
          });
        }
        function set_weekStat(data) {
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
                value: data[1],
                name: 'Monday'
              },
              {
                value: data[2],
                name: 'Tuesday'
              },
              {
                value: data[3],
                name: 'Wednesday '
              },
              {
                value: data[4],
                name: 'Thursday '
              },
              {
                value: data[5],
                name: 'Friday '
              },
              {
                value: data[6],
                name: 'Saturaday'
              },
              {
                value: data[0],
                name: 'Sunday'
              }
              ]
            }]
          });
        }
        fromDateInput.addEventListener("change", function () {
          display();
        })
        toDateInput.addEventListener("change", function () {
          display();
        })
      });
    </script>

  </main>
  <!-- End Content -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <?php
  include "non-function/library_js.php"
    ?>

</body>

</html>
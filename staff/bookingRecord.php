<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>


  <?php
  include "non-function/library_css.php"
    ?>
  <style>
    .sortable,
    .page-item {
      cursor: pointer;
    }
  </style>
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


            <!-- Modal -->
            <div class="modal fade" id="childrenModal" tabindex="-1" role="dialog" aria-labelledby="childrenModalrTitle"
              aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="childrenModalTitle">Manage Children <span id="childrenTitle"></span>
                    </h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <button class="btn btn-dark " id="btnAddChildren">
                      Add</button>
                    <form class="border p-2 m-2" id="frmAddChildren" style="display:none">
                      <div class="input-group mb-3 mt-3">

                        <input type="text" class="form-control" placeholder="First Name" name="firstName" id="firstName"
                          required />
                        <input type="text" class="form-control" placeholder="Last Name" name="lastName" id="lastName"
                          required />
                      </div>
                      <div class="input-group mb-3 mt-3">
                        <input type="number" class="form-control" name="age" id="age" placeholder="age" />

                        <select class="form-select" name="gender" id="gender">
                          <option value="M">M</option>
                          <option value="F">F</option>
                        </select>
                      </div>
                      <div class="input-group mb-3 mt-3">

                        <input type="text" class="form-control" placeholder="Contact" id="contact_phone"
                          name="contact_phone" required />
                      </div>
                      <textarea rows="5" class="form-control" placeholder="Special Need" name="specialNeed"
                        id="specialNeed"></textarea><br />
                      <button class="btn btn-primary">Add</button>
                      <button class="btn btn-primary" id="btnCancelAddStudent">Add</button>
                    </form><br />
                    <button class="btn btn-dark" id="btnDeleteCheckedChildren">Delete</button>

                    <div class='table-responsive'>
                      <div>Session Available: <span id="displayAvailableNumber"></span></div>
                      <div>Total Children Number of this booking: <span id="displayTotalChildrenNumber">120</span></div>
                      <table class="table table-striped">
                        <thead>
                          <th></th>
                          <th>Name</th>
                          <!--   <th>Contact Phone</th>-->

                          <th>Age</th>
                          <th>Gender</th>
                          <th>Special Need</th>
                          <th>Watch Id</th>

                        </thead>
                        <tbody id="childrenData">

                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="btnUpdateBookingChildren">Save changes</button>
                  </div>
                </div>
              </div>
            </div>

            <div class="col">
              <div class='table-responsive'>
                <table class='table '>
                  <thead class='thead-dark'>
                    <tr>
                      <th class="sortable " data-attribute='p.bookingId' scope='col'>ID</th>
                      <th class="sortable" scope='col' data-attribute='events.start'>Date</th>
                      <th class="sortable" scope='col' data-attribute='p.email'>Email</th>
                      <th class="" scope='col'>Phone</th>
                      <th scope='col'>Time Slot</th>
                      <th class="sortable" scope='col' data-attribute='p.number'>Children</th>
                      <th class="sortable" scope='col' data-attribute='p.bookingStatus'>Booking Status</th>
                      <th class="" scope='col' data-attribute='p.paymentStatus'>Payment Status</th>

                      <th scope='col'>
                        <center>View Receipt</center>
                      </th>
                      <th scope='col'>
                        <center>Manage</center>
                      </th>
                      <th scope='col'>
                        <center>Check In/Out</center>
                      </th>
                    </tr>
                  </thead>
                  <tbody id='myTable'>

                  </tbody>
                </table>
                <nav id="page" aria-label="...">
                  <ul class="pagination justify-content-center" id="pages">

                  </ul>

                </nav>
                <!-- Default Table -->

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
          <h5 class="modal-title" id="title">Manage Booking <span id="titleBookingId"></span></h5>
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
              <div>
                <div class="row">
                  <div class="col">
                    <label for="select_status">Booking Status </label>

                    <select class="form-select" aria-label="Default select example" id="select_status" name="status">
                      <option value="Waiting Approve">Waiting Approve</option>
                      <option value="Approved">Approved</option>
                      <option value="Rejected">Rejected</option>
                      <option value="Completed">Completed</option>
                      <option value="Cancelled">Cancelled</option>

                    </select>
                  </div>
                  <div class="col">
                    <label for="select_payment_status">Payment Status </label>
                    <select class="form-select" aria-label="Default select example" id="select_payment_status"
                      name="paymentStatus">
                      <option value="F">Not Paid</option>
                      <option value="T">Paid</option>
                    </select>
                  </div>
                </div><br />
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
            </div>
          </form>
        </div>
      </div>
    </div>


  </div>


  <script>

    $(document).ready(function () {
      /************************************************* table seperate page ************************************************/
      var row_each_page = 8;
      var page = 1;
      var search_bar = document.getElementById("myInput");
      var keyword = search_bar.value;
      var order_by = "p.bookingId";
      var order_sequences = { "p.bookingId": "DESC", "events.start": "DESC", "p.email": "DESC", 'p.bookingStatus': "DESC", "p.number": "ASC" }
      var order_sequence = order_sequences[order_by];


      /* ChildrenModal*/

      var frmAddChildren = document.getElementById("frmAddChildren");
      var btnCancelAddStudent = document.getElementById("btnCancelAddStudent");
      var btnAddChildren = document.getElementById("btnAddChildren")
      var btnDeleteCheckedChildren = document.getElementById("btnDeleteCheckedChildren")
      var btnUpdateBookingChildren = document.getElementById("btnUpdateBookingChildren")
      //childrenModal End

      function createElementToRow(row, type, textContent) {
        var td = document.createElement(type);
        td.textContent = textContent;
        row.append(td);
        return td;
      }

      get_bookings();
      function get_bookings() {
        var formData = new FormData();
        formData.append("keyword", keyword);
        formData.append("row_each_page", row_each_page);
        formData.append("page", page);
        formData.append("order_by", order_by);
        formData.append("order_sequence", order_sequence)
        fetch("./function/getBookingRecord.php", {
          method: "POST",
          body: formData
        }).then(function (response) {
          return response.json();
          /*if (response.ok) {
              return response.json(); // Assuming the response is in JSON format
          } else {
              throw new Error("HTTP status code: " + response.status);
          }*/
        }).then(function (data) {
          display_booking_data(data)
        }).catch(function (error) {
          console.error(error);
        });
      }


      //display table
      function display_booking_data(booking_data) {
        console.log(booking_data)
        var tbody = document.getElementById("myTable");
        tbody.innerHTML = "";
        var index = page * row_each_page + 1
        booking_data.slice(0, -1).map(function (booking) {
          const { number, bookingId, email, bookingStatus, freeback, rating, receiptPath, start, end, phone1, phone2, isPaid } = booking;

          const date = start && start.split(' ')[0];
          const start_time = start && start.split(' ')[1];
          const end_time = end && end.split(' ')[1];
          var row = document.createElement("tr");
          row.classList.add("align-middle")


          let tdIndex = createElementToRow(row, "th", bookingId);
          var td_booking_date = createElementToRow(row, "td", date);
          var tdEmail = createElementToRow(row, "td", email);
          var tdPhone = createElementToRow(row, "td", phone1 === null || phone1 === "" ? phone2 : phone1);
          var tdTimeSlot = createElementToRow(row, "td", start_time + "-" + end_time);
          var tdChildrenNumber = createElementToRow(row, "td", null);

          //setting button to display data from booking_children
          var btnDisplayChildren = document.createElement("button");
          btnDisplayChildren.value = bookingId;
          btnDisplayChildren.classList = "btn btn-outline-primary m-1"
          btnDisplayChildren.setAttribute("data-bs-toggle", "modal")
          btnDisplayChildren.setAttribute("data-bs-target", "#childrenModal")
          btnDisplayChildren.setAttribute("data-status", bookingStatus)
          btnDisplayChildren.textContent = number
          btnDisplayChildren.style.width = "60px"

          tdChildrenNumber.value = bookingId;
          tdChildrenNumber.append(btnDisplayChildren)


          var tdStatus = document.createElement("td");
          var tdPaymentStatus = document.createElement("td");

          var tdViewReceipt = document.createElement("td");
          var tdManage = document.createElement("td");
          var tdCheckInOut = document.createElement("td");
          tdPaymentStatus.classList = "text-center"
          tdPaymentStatus.textContent = isPaid === "T" ? "Paid" : "Not Paid";
          dom_status = null;
          if (bookingStatus == "Rejected") {
            dom_status = "<a class='badge rounded-pill bg-danger text-white w-100'>Rejected</a>";
          } else if (bookingStatus == "Cancelled") {
            dom_status = "<a class='badge rounded-pill bg-danger text-white w-100'>Cancelled</a>";
          } else if (bookingStatus == "Waiting Payment") {
            dom_status = "<a class='badge rounded-pill bg-warning text-dark w-100'>Waiting Payment</a>";
          } else if (bookingStatus == "Completed") {
            dom_status = "<a class='badge rounded-pill bg-info text-dark w-100'>Completed</a>";
          } else if (bookingStatus == "Approved") {
            dom_status = "<a class='badge rounded-pill bg-success text-white w-100'>Approved</a>";
          } else if (bookingStatus == "Waiting Approve") {
            dom_status = "<a class='badge rounded-pill bg-secondary text-white w-100'>Waiting Approve</a>";
          } else if (bookingStatus == "Checked In") {
            dom_status = "<a class='badge rounded-pill bg-primary text-white w-100'>Checked In</a>";
          }
          tdStatus.classList = "justify-content-center h-100"
          tdStatus.innerHTML = dom_status;

          if (bookingStatus === "Approved") {
            tdCheckInOut.innerHTML = `<center><form action='function/handleCheckInChildren.php' method='POST'><input type='hidden' name='bookingId' value='${bookingId}' />
          <button type="submit" class="bi bi-box-arrow-in-right btn btn-success " ${bookingStatus !== "Approved" ? "disabled" : ""}></button></form></center>`;
          } else if (bookingStatus === "Checked In") {
            tdCheckInOut.innerHTML = `<center><form action='function/handleCheckOutByBookingId.php' method='POST'><input type='hidden' name='bookingId' value='${bookingId}' />
          <button type="submit" class="bi bi-box-arrow-in-right btn btn-success " ${bookingStatus !== "Checked In" ? "disabled" : ""}></button></form></center>`;
          } else{
            tdCheckInOut.innerHTML= "<center>N/A</center>";
          }

          var tds = [tdStatus, tdPaymentStatus, tdViewReceipt, tdManage, tdCheckInOut]
          tds.forEach((td) => {
            row.append(td);
          })


          // console.log(receiptPath)
          tdViewReceipt.innerHTML = ` <th>              
                <center><button type='button' id='view_Receipt' class='btn btn-link' data-bs-toggle='modal' data-bs-target='#viewReceipt' name='${receiptPath}' ${receiptPath === null ? "disabled" : ""}><i class='bi bi-eye-fill'> </i></button></center>
                </th>`
          tdManage.innerHTML = `       
              <th>              
                <center><button type='button'  class='btn btn-link modify_booking' id="modify_booking" data-bs-toggle='modal' data-bs-target='#modifyBooking' value='${bookingId}' ><i class='bi bi-pencil-square'> </i></button></center>
              </th>
              <input type='hidden' name='bookingId' value='${bookingId}' />`


          tbody.append(row);



          /***************************************************** modal *********************************************************/
          /* $("#myInput").on("keyup", function () {
             var value = $(this).val().toLowerCase();
             $("#myTable tr").filter(function () {
               $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
             });
           });*/
          $("button#view_Receipt").click(function () {
            //alert($(this).attr('name'));
            $("input").val("");
            $("#img_viewReceipt").attr('src', '../' + $(this).attr('name'));
          });

          $("#submit").click(function () {
            $("#submit").html("<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>");
          });
        })





        $(".modify_booking").click(function () {
          console.log(this.value)
          $.ajax({
            url: "./function/getBookingData.php?bookingId=" + this.value,
            method: "GET",
            dataType: "json",
            success: function (res) {
              //console.log(res);
              console.log(res)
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
              document.getElementById("titleBookingId").textContent = res[0].bookingId;
              document.getElementById("bookingId").value = res[0].bookingId;
              var formattedDate = [tempDate.getFullYear(), tempDate.getMonth() + 1, tempDate.getDate()].join('-');
              //console.log(formattedDate);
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
              console.log(res[0].bookingStatus)
              $('#select_status').val(res[0].bookingStatus).change();

              $('#select_payment_status').val(res[0].IsPaid).change();
              //console.log("res" + res[0]);
            },
            error: function (err) {

            },
          });

        })
        /**********************page_item_******************** */
        function create_page_item(index) {
          var page_item = document.createElement("li");

          page_item.textContent = index;

          page_item.classList = "page-item page-link text-center"

          if (index === page) {
            page_item.classList.add("active")
          }
          page_item.addEventListener("click", function (event) {
            if (!isNaN(parseInt(event.target.textContent)))
              page = parseInt(event.target.textContent);
            get_bookings();
          })
          page_item.style = "width:50px";
          return page_item;
        }
        const { total_number } = booking_data[booking_data.length - 1]; // Access the last object in the array, which is COUNT(*)
        var pages_num = Math.ceil(total_number / row_each_page);
        //console.log(total_number + "/" + row_each_page + "=" + pages_num)
        var pages = document.getElementById("pages");

        pages.innerHTML = ""
        //pages_num = pages_num - (pages_num | 0) > 0 ? (pages_num + 1) | 0 : pages_num | 0;

        var previous = document.createElement("li");
        previous.classList = "page-item page-link text-center"
        previous.style = "width:50px";
        previous.innerHTML = "&laquo;"
        previous.addEventListener("click", function () {
          if (page !== 1) {
            page--;
            get_bookings();
          }

        })
        pages.append(previous);


        if (pages_num >= 10) {
          for (var p = page + 9 > pages_num ? pages_num - 9 : page === 1 ? page : page - 1; p < (page + 9 >= pages_num ? pages_num : (page === 1 ? page + 9 : page + 9 - 1)); p++) {
            pages.append(create_page_item(p));
          }
          if (page + 9 < pages_num) {
            var choosePage = create_page_item("...");
            pages.append(choosePage);
            choosePage.addEventListener("click", function () {
              // $("#setPage").modal("show")
            })
          }
          pages.append(create_page_item(pages_num));
        } else {
          for (let p = 1; p <= pages_num; p++) {
            pages.append(create_page_item(p));
          }
        }
        var next = document.createElement("li");
        next.classList = "page-item page-link text-center";
        next.innerHTML = "&raquo;"
        next.style = "width:50px";
        next.addEventListener("click", function () {
          if (page !== pages_num) {
            page++;
            get_bookings();
          }
        })
        pages.append(next);



        search_bar.addEventListener("input", function (event) {
          page = 1;
          keyword = event.target.value;
          get_bookings();
        })



        /*document.querySelector("tbody").addEventListener("click", function (event) {
          console.log(event.target)
          if (event.target.closest(".btn")) {
            alert('test');
          }
        });*/




      }
      document.querySelectorAll(".sortable").forEach(function (dom) {
        dom.addEventListener("click", function (event) {
          console.log("click")
          order_by = event.target.getAttribute("data-attribute");
          order_sequences[order_by] = order_sequences[order_by] === "ASC" ? "DESC" : "ASC";
          order_sequence = order_sequences[order_by];
          page = 1;
          get_bookings();
        })
      })

      //~~~~~~~childrenMOdal details~~~~~~~~~~~

      $("#childrenModal").on("show.bs.modal", function (e) {
        let availableNumber = 0;
        let bookingId = e.relatedTarget.value;
        let title = document.getElementById("childrenTitle");
        let idToBeDeleted = [];
        let childrenToBeAdded = [];
        let status = e.relatedTarget.getAttribute("data-status");
        let isUpdating = false;
        btnAddChildren.style.display = status === "Completed" || status === "Approved" ? "none" : "block"
        btnDeleteCheckedChildren.style.display = status === "Completed" || status === "Approved" ? "none" : "block"

        title.textContent = bookingId;
        get_bookingChildren_data(bookingId);
        get_availableNumber(bookingId);
        function get_availableNumber(bookingId) {
          fetch(`./function/get_availableNumber.php?bookingId=${bookingId}`)
            .then((res) => res.text())
            .then((data) => {
              availableNumber = data;
            }).catch(e => console.log(e))
        }
        function get_bookingChildren_data(bookingId) {
          fetch(`./function/get_bookingChildren.php?bookingId=${bookingId}`)
            .then((res) => res.json())
            .then((data) => {
              console.log(data)
              display_bookingChildren_data(data);
            }).catch(e => console.log(e))
        }

        function display_bookingChildren_data(data) {
          let childrenData = data
          console.log(data.length)
          childrenData.sort((a, b) => {
            if (a.lastName.toLowerCase() !== b.lastName.toLowerCase()) {
              return a.lastName.toLowerCase().localeCompare(b.lastName.toLowerCase());
            } else {
              return a.firstName.toLowerCase().localeCompare(b.firstName.toLowerCase());
            }
          })

          let tbody = document.getElementById("childrenData");
          let display_total_number = document.getElementById("displayTotalChildrenNumber")
          let displayAvailableNumber = document.getElementById("displayAvailableNumber");
          displayAvailableNumber.textContent = availableNumber;
          display_total_number.textContent = childrenData.length;
          tbody.innerHTML = "";

          for (var child of childrenData) {
            let id = child.id;
            let name = child.lastName + " " + child.firstName;
            //            var phone = child.contact_phone;
            let age = child.age;
            let gender = child.gender;
            let specialNeed = child.specialNeed === null ? "N/A" : child.specialNeed;
            let watchId = child.watchId === null ? "Not Assigned" : child.watchId;

            let row = document.createElement("tr");
            let tdCheckBox = document.createElement("td")
            let tdWatchId = document.createElement("td");
            tdWatchId.textContent = watchId;
            if (status === "Waiting Approve") {
              let checkbox = document.createElement("input");
              checkbox.setAttribute("type", "checkbox")
              checkbox.value = id;
              tdCheckBox.append(checkbox)
            }
            let tdName = document.createElement("td");
            let tdAge = document.createElement("td");
            let tdGender = document.createElement("td");
            let tdSpecialNeed = document.createElement("td");
            //var tdPhone = document.createElement("td");

            let tds = [tdCheckBox, tdName, tdAge, tdGender, tdSpecialNeed, tdWatchId];
            tds.forEach((td) => {
              row.append(td);
            })
            tbody.append(row)
            tdName.textContent = name;
            tdAge.textContent = age;
            tdGender.textContent = gender;
            tdSpecialNeed.textContent = specialNeed;
            //  console.log(phone)
            // tdPhone.textContent = phone;
          }

          function handleBtnAddChildren() {
            if (availableNumber - 1 < 0) {
              alert("Maximum has been reached")
            } else {
              frmAddChildren.style.display = "block"
            }
          }
          btnAddChildren.addEventListener("click", handleBtnAddChildren)

          btnUpdateBookingChildren.addEventListener("click", () => { handleUpdateBookingChildren(childrenToBeAdded, idToBeDeleted) })

          frmAddChildren.addEventListener("submit", handleFrmAddChildren)

          btnDeleteCheckedChildren.addEventListener("click", handleDeleteCheckedChildren)

          function handleFrmAddChildren(e) {
            e.preventDefault();

            if (this.checkValidity()) {
              var formData = new FormData(this);
              var newChildData = {
                "id": (formData.get("firstName") + formData.get("lastName") + Date.now()).replace(" ", ""),
                "firstName": formData.get("firstName"),
                "lastName": formData.get("lastName"),
                "specialNeed": formData.get("specialNeed"),
                "gender": formData.get("gender"),
                "age": formData.get("age"),
                "contact_phone": formData.get("contact_phone")
              }
              childrenData.push(newChildData)
              childrenToBeAdded.push(newChildData);
              this.reset();
              this.style.display = "none"
              display_bookingChildren_data(childrenData);
            }
          }
          function handleDeleteCheckedChildren(e) {
            tbody.querySelectorAll("input[type='checkbox']:checked").forEach(checkbox => {
              if (childrenToBeAdded.find((child) => child.id === checkbox.value) === undefined) {
                idToBeDeleted.push(checkbox.value)
                availableNumber++;
                var index = childrenData.findIndex(data => data.id === checkbox.value);
                childrenData.splice(index, 1);
              }

            })
            removeAllEventListeners();
            display_bookingChildren_data(childrenData);

          }
          function handleUpdateBookingChildren() {
            if (!isUpdating) {
              isUpdating = true;
              var formData = new FormData();
              formData.append("childrenToBeAdded", JSON.stringify(childrenToBeAdded))
              formData.append("idToBeDeleted", JSON.stringify(idToBeDeleted));
              formData.append("bookingId", bookingId);

              fetch("./function/update_bookingChildren.php", {
                method: "POST",
                body: formData
              })
                .then(res => res.text())
                .then((data) => {
                  console.log(data);
                  isUpdating = false;
                  $("#childrenModal").modal("hide");
                  get_bookings()
                })
            }
          }
          function removeAllEventListeners() {
            frmAddChildren.removeEventListener("submit", handleFrmAddChildren)
            btnAddChildren.removeEventListener("click", handleBtnAddChildren)
            btnUpdateBookingChildren.removeEventListener("click", () => { handleUpdateBookingChildren(childrenToBeAdded, idToBeDeleted) });
            btnDeleteCheckedChildren.removeEventListener("click", handleDeleteCheckedChildren);
          }
          $("#childrenModal").on("hide.bs.modal", function (e) {
            var frmAddChildren = document.getElementById("frmAddChildren");
            frmAddChildren.style.display = "none";
            removeAllEventListeners();
          })
        }
      })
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
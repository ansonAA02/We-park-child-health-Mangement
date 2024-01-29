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
            <h1 style="max-width: 1500px;margin: 0 auto;">Comment Management</h1>
        </div><!-- End Page Title -->

        <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
            <div class="card-body" style="background-color: white;">
                <h5 class="card-title"></h5>

                <section class="section dashboard">
                    <div class="row">

                        <div class="col">
                            <input class="form-control" id="myInput" type="text" placeholder="Search.."><br>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col">
                            <div class='table-responsive'>
                                <table class='table'>
                                    <thead class='thead-dark'>
                                        <tr>
                                            <th scope='col'> <input class="form-check-input" type="checkbox" disabled />
                                            </th>
                                            <th class="sortable" data-attribute='bookingId' scope='col'>ID</th>
                                            <th class="sortable" scope='col' data-attribute='events.start'>Date</th>
                                            <!-- <th class="sortable" scope='col' data-attribute='booking.email'>Email</th>-->
                                            <th class="" scope='col' data-attribute='p.email'>User</th>

                                            <th class="text-wrap" scope='col'>Time Slot</th>
                                            <th class="" scope='col' data-attribute=''>Children</th>
                                            <th class="sortable" scope='col' data-attribute="rating">
                                                Rating(5)
                                            </th>

                                            <th scope='col' class="sortable" data-attribute="freeback"
                                                style="width:20%">Feedback</th>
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



    <script>
        $(document).ready(function () {
            /************************************************* table seperate page ************************************************/
            var row_each_page = 8;
            var page = 1;
            var search_bar = document.getElementById("myInput");
            var keyword = search_bar.value;
            var order_by = "bookingId";
            var order_sequences = { "bookingId": "DESC", "events.start": "DESC", "booking.email": "DESC", 'p.bookingStatus': "DESC", "rating": "DESC", "freeback": "DESC" }
            var order_sequence = order_sequences[order_by];



            get_comments();
            function get_comments() {
                var formData = new FormData();
                formData.append("keyword", keyword);
                formData.append("row_each_page", row_each_page);
                formData.append("page", page);
                formData.append("order_by", order_by);
                formData.append("order_sequence", order_sequence)
                fetch("./function/get_comments.php", {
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
                    const { number, bookingId, email, bookingStatus, freeback, rating, receiptPath, start, end, username, isShowFeedback } = booking;
                    const date = start && start.split(' ')[0];
                    const start_time = start && start.split(' ')[1];
                    const end_time = end && end.split(' ')[1];
                    var row = document.createElement("tr");
                    row.classList = "align-middle"
                    function createElementToRow(type, textContent) {
                        var td = document.createElement(type);
                        td.textContent = textContent;
                        row.append(td);
                        return td;
                    }
                    var tdSelect = document.createElement("td");
                    var rowCheckbox = document.createElement("input")
                    rowCheckbox.value = bookingId;
                    rowCheckbox.classList = "form-check-input";
                    rowCheckbox.type = "checkbox";
                    if (isShowFeedback === "T") {
                        rowCheckbox.setAttribute("checked", "checked")
                    }
                    rowCheckbox.addEventListener("change", function () {
                        if (isShowFeedback === "F") {
                            if (confirm(`Feeback:${freeback} will be shown. Are you sure?`)) {
                                showComment(rowCheckbox);
                            } else {
                                rowCheckbox.checked = true;
                            }
                        } else if (isShowFeedback === "T") {
                            if (confirm(`Feeback:${freeback} will be unshown. Are you sure?`)) {
                                unShowComment(rowCheckbox);
                            } else {
                                rowCheckbox.checked = false;
                            }
                        }
                    })
                    tdSelect.append(rowCheckbox)
                    row.appendChild(tdSelect)
                    var tdIndex = createElementToRow("th", bookingId);
                    var td_booking_date = createElementToRow("td", date);
                    //var tdEmail = createElementToRow("td", email);
                    var tdUser = createElementToRow("td", username);
                    var tdTimeSlot = createElementToRow("td", start_time + "-" + end_time);
                    var tdChildrenNumber = createElementToRow("td", number);
                    var tdRating = createElementToRow("td", rating);
                    var tdComments = createElementToRow("td", freeback);
                    tbody.append(row);
                })

                /**********************page_item_******************** */

                const { total_number } = booking_data[booking_data.length - 1]; // Access the last object in the array, which is COUNT(*)
                var pages_num = parseInt(total_number) / row_each_page;
                var pages = document.getElementById("pages");

                pages.innerHTML = ""
                pages_num = pages_num - (pages_num | 0) > 0 ? (pages_num + 1) | 0 : pages_num | 0;

                var previous = document.createElement("li");
                previous.classList = "page-item page-link text-center"
                previous.style = "width:50px";
                previous.innerHTML = "&laquo;"
                previous.addEventListener("click", function () {
                    if (page !== 1) {
                        page--;
                        get_comments();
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
                        get_comments();
                    }
                })
                pages.append(next);
            }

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
                    get_comments();
                })
                page_item.style = "width:50px";
                return page_item;
            }
            search_bar.addEventListener("input", function (event) {
                page = 1;
                keyword = event.target.value;
                get_comments();
            })

            document.querySelectorAll(".sortable").forEach(function (dom) {
                dom.addEventListener("click", function (event) {
                    console.log("click")
                    order_by = event.target.getAttribute("data-attribute");
                    order_sequences[order_by] = order_sequences[order_by] === "ASC" ? "DESC" : "ASC";
                    order_sequence = order_sequences[order_by];
                    page = 1;
                    get_comments();
                })
            })

            function showComment(checkbox) {

                var bookingId = checkbox.value;
                fetch("./function/show_comment.php?bookingId=" + bookingId, {
                    method: "GET",
                }).then(function (response) {
                    return response.text();

                }).then(function (data) {
                    get_comments();

                }).catch(function (error) {
                    console.error(error);

                });
            }
            function unShowComment(checkbox) {
                var bookingId = checkbox.value;
                fetch("./function/unshow_comment.php?bookingId=" + bookingId, {
                    method: "GET",
                }).then(function (response) {
                    return response.text();

                }).then(function (data) {
                    get_comments();

                }).catch(function (error) {
                    console.error(error);

                });
            }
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
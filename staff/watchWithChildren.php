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
    <script>
        const updateChildrenLocation = async () => {
            await fetch("function/update_location_by_rssi.php")
        }
        setInterval(updateChildrenLocation, 1000);
    </script>
    <?php
    include "function/check_login.php";
    include "non-function/header.php";
    include "non-function/sidebar.php";

    //$test = $_SERVER['SCRIPT_NAME'];
    //echo "<script>alert('$test')</script>";
    ?>

    <style>
        /* 创建包装整个表格的 div */
        .table-container {
            background-color: #fff;
            /* 背景颜色 */

            padding: 20px;
            /* 内边距 */
            margin: 0 auto;
            /* 居中 */
            max-width: 1500px;
            /* 最大宽度 */
            margin-right: 250px;
            /* 向右移动 50px */



        }

        .heartBeatText {
            border: none;
            outline: none;
            width: 30px;
            font-weight: bold;
        }


        .formList {
            background-color: #fff;
            /* 背景颜色 */

            padding: 20px;
            /* 内边距 */
            margin: 0 auto;
            /* 居中 */
            max-width: 1800px;
            /* 最大宽度 */
            /* 向右移动 50px */

            max-height: 800px;
            /* 超過 500px 高度時出現滾動條 */
            overflow: auto;
            /* 添加滾動 */

        }

        .formList th {
            position: sticky;
            top: -20px;
            background-color: white;
        }



        th,
        td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;

        }

        .viewDetail {
            background-color: #D06EFD;
            background-color: rgb(13, 110, 253);
            /* RGB 颜色值 */
            color: #fff;
            /* 文本颜色，白色或其他适合的颜色 */
            padding: 10px 20px;
            /* 按钮内边距，可根据需要调整 */
            border: none;
            /* 去掉按钮边框 */
            border-radius: 5px;
            /* 圆角按钮 */
            cursor: pointer;
            /* 鼠标悬停时显示手型光标 */

        }


        .searchButton {
            background-color: #6efd88;
            /* 十六进制颜色值 */
            background-color: rgb(13, 110, 253);
            /* RGB 颜色值 */
            color: #fff;
            /* 文本颜色，白色或其他适合的颜色 */
            padding: 10px 20px;
            /* 按钮内边距，可根据需要调整 */
            border: none;
            /* 去掉按钮边框 */
            border-radius: 5px;
            /* 圆角按钮 */
            cursor: pointer;
            /* 鼠标悬停时显示手型光标 */
            width: 200px;
            /* 按钮寬度 */
            height: 50px;
            /* 按钮高度 */
            margin: 0 auto;
            text-align: center;
            display: block;

        }

        .hidden {
            display: none;
        }

        .show {
            display: block;
        }

        /*Form*/
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 10001;
            pointer-events: auto;
        }



        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 20px;
            z-index: 10001;
            border-radius: 10px;
        }

        .close-addFoodbtn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 40px;
            /* 放大字體大小 */
            cursor: pointer;
            /* 添加鼠標指示器 */

        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 10002;
            display: none;
        }

        .loading-spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 2s linear infinite;
        }

        .sortingPointer {
            cursor: pointer;
        }

        .editButton {
            float: right;

            background-color: #D06EFD;
            background-color: rgb(13, 110, 253);
            color: #fff;

            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 200px;
            height: 40px;
        }


        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .no-scroll {
            overflow: hidden;
        }
    </style>
    <script>
        $(document).ready(function () {



            $('#assignChildren').on('change', function () {
                var input = this.value;
                var datalistOptions = $('#children option'); // 使用 jQuery 選擇器
                var correspondingLabel = '';
                var isFind = false;
                datalistOptions.each(function () {
                    if (input === $(this).val()) {
                        isFind = true;
                        correspondingLabel = $(this).attr('label');
                        $("#assignChildrenDetail").val(correspondingLabel);
                        return false; // exit the loop if value found
                    }
                });

                console.log(isFind);
                console.log(input);

                if (!isFind) {
                    // If the input is not a valid option, clear the input
                    this.value = '';
                    alert("The children is invalid, please select it on the list.");
                }
            });

            $('#modifyChildren').on('change', function () {
                var input = this.value;
                var datalistOptions = $('#children option'); // 使用 jQuery 選擇器
                var correspondingLabel = '';

                var isFind = false;
                datalistOptions.each(function () {
                    if (input === $(this).val()) {
                        isFind = true;
                        correspondingLabel = $(this).attr('label');
                        $("#modifyChildrenDetail").val(correspondingLabel);
                        return false; // exit the loop if value found
                    }
                });

                console.log(isFind);
                console.log(input);

                if (!isFind) {
                    // If the input is not a valid option, clear the input
                    this.value = '';
                    alert("The children is invalid, please select it on the list.");
                }
            });

            $('#assignWatch').on('change', function () {
                var input = this.value;
                var datalistOptions = $('#watch option'); // 使用 jQuery 選擇器
                var correspondingLabel = '';

                var isFind = false;
                datalistOptions.each(function () {
                    if (input === $(this).val()) {
                        isFind = true;
                        correspondingLabel = $(this).attr('label');
                        $("#assignWatchDetail").val(correspondingLabel);
                        return false; // exit the loop if value found
                    }
                });

                console.log(isFind);
                console.log(input);

                if (!isFind) {
                    // If the input is not a valid option, clear the input
                    this.value = '';
                    alert("The watch is invalid, please select it on the list.");
                }
            });

            $('#modifyWatch').on('change', function () {
                var input = this.value;
                var datalistOptions = $('#watch option'); // 使用 jQuery 選擇器
                var correspondingLabel = '';

                var isFind = false;
                datalistOptions.each(function () {
                    if (input === $(this).val()) {
                        isFind = true;
                        correspondingLabel = $(this).attr('label');
                        $("#modifyWatchDetail").val(correspondingLabel);
                        return false; // exit the loop if value found
                    }
                });

                console.log(isFind);
                console.log(input);

                if (!isFind) {
                    // If the input is not a valid option, clear the input
                    this.value = '';
                    alert("The children is invalid, please select it on the list.");
                }
            });




            $("#formRecord").on('click', '.modify', function () {
                //console.log($(this).attr('name'));          
<<<<<<< HEAD
                childrenWatchID = $(this).val();
=======
                var childrenWatchID = $(this).val();
>>>>>>> dc5e8db6dfaccb8289071e15ba828d0d86f0e317
                $.ajax({
                    url: "./function/getEditChildrenDetail.php?childrenId=" + childrenWatchID,
                    method: "GET",
                    dataType: "json",
                    success: function (res) {
<<<<<<< HEAD
                        console.log(res);
                        $('input').val("");
=======
                        console.log(res+"  "+childrenWatchID);
                       
>>>>>>> dc5e8db6dfaccb8289071e15ba828d0d86f0e317
                        $('#mwcHide').val(childrenWatchID);
                        $('#modifyChildren').val(res[0].childrenID);
                        $('#modifyWatch').val(res[0].watchID);
                        $('#modifyLowestHeartBeat').val(res[0].lowestHeartBeat);
                        $('#modifyHighHeartBeat').val(res[0].highestHeartBeat);

                        var isFind = false;

                        console.log(res[0].childrenID);
                        $("#modifyChildrenDetail").val("AA");

                        datalistOptions = $('#childrenCheck option');
                        datalistOptions.each(function () {
                            if ($('#modifyChildren').val() === $(this).val()) {
                                isFind = true;
                                correspondingLabel = $(this).attr('label');
                                $("#modifyChildrenDetail").val(correspondingLabel);
                                return false; // exit the loop if value found
                            }
                        });




                        datalistOptions = $('#watchCheck option');
                        datalistOptions.each(function () {
                            if ($('#modifyWatch').val() === $(this).val()) {
                                isFind = true;
                                correspondingLabel = $(this).attr('label');
                                $("#modifyWatchDetail").val(correspondingLabel);
                                return false; // exit the loop if value found
                            }
                        });




                    },
                    error: function (err) {
                        console.log(err);
                    },
                });
            });

            $("#search").on("input", function () {

                var inputValue = $(this).val();
                //update index
                var dataToSend = {
                    keyword: inputValue,
                };
                $.ajax({
                    type: "POST",
                    url: "function/handleViewAssignWatch.php",
                    data: dataToSend,
                    dataType: "json",
                    success: function (data) {
                        var totalRecords = data.length; // 
                        var recordsPerPage = 8; //
                        var totalPages = totalRecords / 8; // 
                        console.log("Error: AA" + data.length);
                        $("#formRecord tbody").empty();

                        var pagesHTML =
                            '<ul class="pagination justify-content-center" id="pages">' +
                            '<li class="page-item page-link" id="last">«</li>';

                        for (var i = 0; i < totalPages; i++) {
                            if (i == 0) {
                                pagesHTML +=
                                    '<li class="pageNum page-item page-link text-center active" style="width: 50px;" value="' +
                                    i + '">' + (i + 1) + '</li>';
                            } else {
                                pagesHTML +=
                                    '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' +
                                    i + '">' + (i + 1) + '</li>';
                            }
                        }

                        pagesHTML += '<li class="page-item page-link" id="next"  value="' + (
                            totalPages + 1) + '">»</li>' +
                            '</ul>';
                        $('#page').html(pagesHTML);
                        var count = 0;
                        $.each(data, function (index, row) {
                            if (row.watchName && row.lastName && row.firstName && row
                                .matchWithChildrenTime && row.lowestHeartBeat && row
                                    .highestHeartBeat && row.locationName && row
                                    .watchChildrenID) {

                                var newRowHtml = "<tr>" +
                                    "<td style='vertical-align: middle;'><b>" + row
                                        .watchName + "</b></td>" +
                                    "<td style='vertical-align: middle;'><b>" + (row
                                        .lastName + " " + row.firstName) + "</b></td>" +
                                    "<td style='vertical-align: middle;'><b>" + row
                                        .matchWithChildrenTime + "</b></td>" +
                                    "<td style='vertical-align: middle;'><b>" + row
                                        .lowestHeartBeat + " - " + row.highestHeartBeat +
                                    "</b></td>" +
                                    "<td><b><input type='text' class='heartBeatText' data-watch-id='" + row.watchChildrenID + "' id='H" + row.watchID + "' max='" + row.highestHeartBeat + "' min='" + row.lowestHeartBeat + "'> bpm</b></td>" +


                                    "<td style='vertical-align: middle;'><b>" + row
                                        .locationName + "</b></td>" +
                                    "<td><button type='button' value='" + row
                                        .watchChildrenID +
<<<<<<< HEAD
                                    "' class='modify btn btn-primary' data-bs-toggle='modal' data-bs-target='#modifyWatchChildren' style='background-color: #6efd88;background-color: rgb(13, 110, 253); color: #fff; border: none; padding: 10px 20px; border-radius: 5px;'>Modify</button></td>" +
=======
                                    "' class='modify btn btn-primary' data-bs-toggle='modal' data-bs-target='#modifyWatchChildren' >Modify</button></td>" +
>>>>>>> dc5e8db6dfaccb8289071e15ba828d0d86f0e317
                                    "<td>" +
                                    "<form id='checkoutID" + row.watchChildrenID + "' action='function/handleCheckOutChildrenPerOne.php' method='post'>" +
                                    "<input type='hidden' name='checkOutWatchID' value='" + row.watchChildrenID + "' />" +
                                    "<button type='button' class='btn btn-warning' onclick='checkoutChildPerOne(\"" + row.watchChildrenID + "\",\"" + row.lastName + row.firstName + "\")'><i class='bi bi-door-open-fill'></i></button>" +
                                    "</form>" +
                                    "</td>" +
                                    +"</tr>";
                                $("#formRecord").append(newRowHtml);
                                count++;
                            }
                            if (count == 8) {
                                return false;
                            }
                        });


                    },
                    error: function (xhr, status, error) {
                        console.error("Error: " + error);
                    }


                });
            });
            var currentPage = 0;
            $("#page").on('click', '.pageNum', function () {
                var otherValue = $(this).val();
                currentPage = otherValue;
                handleSearchOrClick($("#search").val(), otherValue);

                $('.pageNum').removeClass('active');
                $(this).addClass('active');
            });
            $('#page').on('click', '#last', function () {
                var max = $("#next").val();
                var lastIndex = parseInt(currentPage) - 1;
                if (lastIndex >= 0) {
                    handleSearchOrClick($("#search").val(), lastIndex);
                    currentPage = lastIndex;
                    $('#pages li').removeClass('active');
                    $('#pages li.pageNum').eq(lastIndex).addClass('active');
                }


            });
            $('#page').on('click', '#next', function () {
                //currentPage =getCurrentPageIndex();
                var nextIndex = (parseInt(currentPage) + 1);

                if (nextIndex < $(this).val()) {

                    handleSearchOrClick($("#search").val(), nextIndex);
                    currentPage = nextIndex;
                    $('#pages li').removeClass('active');
                    $('#pages li.pageNum').eq(currentPage).addClass('active');
                }
            });

            function handleSearchOrClick(value, pageNum) {

                var inputValue = value;
                var pageNum = pageNum;
                var dataToSend = {
                    keyword: inputValue,
                    pageNum: pageNum
                };

                $.ajax({
                    type: "POST",
                    url: "function/handleViewAssignWatchForPage.php",
                    data: dataToSend,
                    dataType: "json",
                    success: function (data) {
                        $("#formRecord tbody").empty();

                        var count = 0;
                        var low = pageNum * 8;
                        var high = low + 8;
                        $.each(data, function (index, row) {
                            if (row.watchName && row.lastName && row.firstName && row
                                .matchWithChildrenTime && row.lowestHeartBeat && row
                                    .highestHeartBeat && row.locationName && row
                                    .watchChildrenID && low <= count) {

                                var newRowHtml = "<tr>" +
                                    "<td style='vertical-align: middle;'><b>" + row
                                        .watchName + "</b></td>" +
                                    "<td style='vertical-align: middle;'><b>" + (row
                                        .lastName + " " + row.firstName) + "</b></td>" +
                                    "<td style='vertical-align: middle;'><b>" + row
                                        .matchWithChildrenTime + "</b></td>" +
                                    "<td style='vertical-align: middle;'><b>" + row
                                        .lowestHeartBeat + " - " + row.highestHeartBeat +
                                    "</b></td>" +
                                    "<td><b><input type='text' class='heartBeatText' data-watch-id='" + row.watchChildrenID + "' id='H" + row.watchID + "' max='" + row.highestHeartBeat + "' min='" + row.lowestHeartBeat + "'> bpm</b></td>" +


                                    "<td style='vertical-align: middle;'><b>" + row
                                        .locationName + "</b></td>"

                                    +
<<<<<<< HEAD
                                    "<td><button type='button' value='" + row
                                        .watchChildrenID +
=======
                                    "<td><button type='button' value='" + row.watchChildrenID +
>>>>>>> dc5e8db6dfaccb8289071e15ba828d0d86f0e317
                                    "' class='modify btn btn-primary' data-bs-toggle='modal' data-bs-target='#modifyWatchChildren' style='background-color: #6efd88;background-color: rgb(13, 110, 253); color: #fff; border: none; padding: 10px 20px; border-radius: 5px;'>Modify</button></td>" +
                                    "<td>" +
                                    "<form id='checkoutID" + row.watchChildrenID + "' action='function/handleCheckOutChildrenPerOne.php' method='post'>" +
                                    "<input type='hidden' name='checkOutWatchID' value='" + row.watchChildrenID + "' />" +
                                    "<button type='button' class='btn btn-warning' onclick='checkoutChildPerOne(\"" + row.watchChildrenID + "\",\"" + row.lastName + row.firstName + "\")'><i class='bi bi-door-open-fill'></i></button>" +
                                    "</form>" +
                                    "</td>" + "</tr>";
                                $("#formRecord tbody").append(newRowHtml);
                            }
                            count++;
                            if (count == high) {
                                return false;
                            }
                        });




                    },
                    error: function (xhr, status, error) {
                        console.error("Error: " + error);
                    }
                });


<<<<<<< HEAD
            }
        });


=======
            }
        });
        //control connect text
        window.onbeforeunload = function () {
            var status = document.getElementById('connectStatus').textContent;
            localStorage.setItem('connectStatus', status);
        };
        document.addEventListener('DOMContentLoaded', function () {
            var status = localStorage.getItem('connectStatus');
            if (status) {
                document.getElementById('connectStatus').textContent = status;
            }
        });

>>>>>>> dc5e8db6dfaccb8289071e15ba828d0d86f0e317
    </script>

    <?php
    include "non-function/library_css.php"
        ?>
    <?php
    include "function/watchHandleForHeartBeat.php"
        ?>
    <!-- Content -->
    <main id="main" class="main">
        <div id="loading-overlay" class="loading-overlay">
            <div class="loading-spinner"></div>
        </div>
        <div id="overlay" class="overlay"></div>
        <div class="pagetitle">
            <h1 style="max-width: 1500px;margin: 0 auto;">Watch & Children</h1>
        </div><!-- End Page Title -->


        <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
            <div class="card-body" style="background-color: white;">
                <br>
                <h4 id="connectStatusHeader">Connect Status:<span id="connectStatus">OFF</span></h4>
                <div class="container">
                    <div class="row justify-content-end mt-3">
                        <div class="col-auto">
                            <button type="button" class="btn btn-primary editButton" data-bs-toggle="modal"
                                data-bs-target="#verticalycentered">Add Children</button>
                        </div>

                        <div class="col-auto">
                            <button type="button" class="btn btn-primary editButton" data-bs-toggle="modal"
                                data-bs-target="#addWatchChildren">Assign Watch</button>
                        </div>
                        <div class="col-auto">
                            <button id="runPythonScript" class="btn btn-success">Connect</button>
                        </div>
                        <div class="col-auto">
                            <button id="stopPythonScript" class="btn btn-danger">Stop Connect</button>
                        </div>
                    </div>
                </div>

                <script>
                    document.getElementById('runPythonScript').addEventListener('click', function () {
                        var xhr = new XMLHttpRequest();
                        xhr.open('GET', 'function/callHeatBeatPython.php', true);
                        document.getElementById('connectStatus').textContent = 'ON';

                        xhr.onload = function () {
                            if (xhr.status === 200) {
                                var response = JSON.parse(xhr.responseText);
                                if (response.error) {
                                    console.error(response.error);

                                } else {
                                    console.log('Python Output:', response.output);

                                }
                            } else {
                                console.error('Request failed.  Returned status of ' + xhr.status);
                            }
                        };
                        xhr.send();
                    });

                    document.getElementById('stopPythonScript').addEventListener('click', function () {
                        var xhr = new XMLHttpRequest();
                        xhr.open('GET', 'function/stopCallHeartBeatPython.php', true);
                        document.getElementById('connectStatus').textContent = 'OFF';

                        xhr.onload = function () {
                            if (xhr.status === 200) {
                                try {
                                    var response = JSON.parse(xhr.responseText);
                                    if (response.success) {
                                        console.log(response.message);

                                    } else {
                                        console.error(response.message);
                                    }
                                } catch (e) {
                                    console.error('Error parsing response as JSON:', xhr.responseText);
                                }
                            } else {
                                console.error('Request failed. Returned status of ' + xhr.status);
                            }
                        };
                        xhr.onerror = function () {
                            console.error('Network error occurred during the request.');
                        };
                        xhr.send();
                    });
                    function checkoutChildPerOne(id, name) {
                        var confirmation = confirm("Do you want to check out " + name + "?");
                        if (confirmation) {
                            var form = document.getElementById('checkoutID' + id);
                            if (form) {
                                form.submit();
                            } else {
                                console.error('Form not found');
                            }
                        }
                    }

<<<<<<< HEAD
=======


>>>>>>> dc5e8db6dfaccb8289071e15ba828d0d86f0e317
                </script>

                <h5 class="card-title"></h5>

                <section class="section dashboard">
                    <div class="col">
                        <input class="form-control" id="search" type="text" placeholder="Search..."><br>
                    </div>
                    <div class="row">

                        <div class="col">
                            <div class='table-responsive formList'>

                                <table class='table' id="formRecord">
                                    <thead>
                                        <tr>
                                            <th class="sortingPointer" data-column="training_application_id"
                                                scope='col'>
                                                Watch ID</th>
                                            <th class="sortingPointer" scope='col' data-column="training_type">Children
                                                Name
                                            </th>
                                            <th class="" data-column="school_mail" scope='col'>Match Time</th>
                                            <th class="sortingPointer" scope='col' data-column="contact_person">
                                                Lowest-Highest Heart
                                                Rate</th>
                                            <th class="sortingPointer" scope='col' data-column="contact_person">
                                                Heart Rate</th>
                                            <th class="sortingPointer" scope='col' data-column="application_status">
                                                Location
                                            </th>
                                            <th class="sortingPointer" scope='col' data-column="application_status">
                                                Modify
                                            </th>
                                            <th class="sortingPointer" scope='col' data-column="application_status">
                                                Check-Out
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $searchKeyword = "";
                                        if (isset($_POST["searchText"])) {
                                            $searchKeyword = $_POST["searchText"];
                                        }

                                        $sql = "SELECT * FROM watchchildren";
                                        $result = $conn->query($sql);
                                        $counter = 0;
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {

                                                $watchsql = "SELECT * FROM watch WHERE watchID = '" . $row['watchID'] . "'";
                                                $watchresult = $conn->query($watchsql);
                                                $watchName = $watchresult->fetch_assoc();

                                                $childrensql = "SELECT * FROM children WHERE id = '$row[childrenID]' ";
                                                $childrenresult = $conn->query($childrensql);
                                                $children = $childrenresult->fetch_assoc();

                                                echo "<tr>";
                                                echo "<td style='vertical-align: middle;'><b>" . $watchName['watchName'] . "</b></td>";
                                                echo "<td style='vertical-align: middle;'><b>" . ($children['lastName'] . $children['firstName']) . "</b></td>";
                                                echo "<td style='vertical-align: middle;'><b>" . $row['matchWithChildrenTime'] . "</b></td>";
                                                echo "<td style='vertical-align: middle;'><b>" . $row['lowestHeartBeat'] . " - " . $row['highestHeartBeat'] . "</b></td>";
                                                echo "<td style='vertical-align: middle;'><b><input type=text class= heartBeatText 
                      data-watch-id='{$row['watchChildrenID']}' id=H" . $watchName['MacAddress'] . " max=" . $row['highestHeartBeat'] . " min=" . $row['lowestHeartBeat'] . " >bpm</b></td>";

<<<<<<< HEAD
                                                echo "<td style='vertical-align: middle;'><b id='L" . $watchName['MacAddress'] . "'>" . $row['locationName'] . "</b></td>";
                                                echo "<td><button type='button' value=$row[watchChildrenID] class='modify btn btn-primary' data-bs-toggle='modal' data-bs-target='#modifyWatchChildren'
=======
                                                echo "<td style='vertical-align: middle;'><b>" . $row['locationName'] . "</b></td>";
                                                echo "<td><button type='button' value='$row[watchChildrenID]' class='modify btn btn-primary' data-bs-toggle='modal' data-bs-target='#modifyWatchChildren'
>>>>>>> dc5e8db6dfaccb8289071e15ba828d0d86f0e317
                      >Modify</button></td>";
                                                echo "<td>
                      <form id=checkoutID" . $row['watchChildrenID'] . " action=function/handleCheckOutChildrenPerOne.php method=post>
                        <input type=hidden name=checkOutWatchID value=" . $row['watchChildrenID'] . " />
                        
                      </form>
                      <button type='button' class='btn btn-warning' onclick='checkoutChildPerOne(\"" . $row['watchChildrenID'] . "\",\"" . $children['lastName'] . $children['firstName'] . "\")'><i class='bi bi-door-open-fill'></i></button></td>";
                                                echo "</tr>";
                                                $counter = $counter + 1;
                                                if ($counter == 8) {
                                                    break;
                                                }
                                            }
                                        } else {
                                            echo "0 results";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php
                            $sql = "SELECT COUNT(*) as total FROM watchchildren"; // 获取总记录数
                            $result = $conn->query($sql);
                            $row = $result->fetch_assoc();
                            $totalRecords = $row['total'];

                            $recordsPerPage = 8; // 每页显示的记录数
                            $totalPages = ceil($totalRecords / $recordsPerPage); // 计算总页数
                            
                            // 输出动态生成的页码
                            echo '<nav id="page" aria-label="...">
            <ul class="pagination justify-content-center" id="pages">
            <li class="page-item page-link" id="last">«</li>';
                            for ($i = 0; $i < $totalPages; $i++) {
                                if ($i == 0) {
                                    echo '<li class="pageNum page-item page-link text-center active" style="width: 50px;" value="' . $i . '">' . $i + 1 . '</li>';
                                } else {
                                    echo '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' . $i . '">' . $i + 1 . '</li>';
                                }
                            }

                            echo '<li class="page-item page-link" id="next" value="' . $totalPages . ' ">»</li>

            </ul>
            </nav>';
                            //echo $_SESSION['ApllicationFormSorting'][0];\
                            

                            ?>
                        </div>


                </section>

            </div>

        </div>
        <div class="modal fade" id="verticalycentered" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Child</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="function/addChild.php" method="POST">
                            <div class="modal-body">

                                <div class="form-group mb-3">
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" id="phoneNumber" name="phoneNumber"
                                        placeholder="55268292" pattern="^\d{8}"
                                        title="Please input the phone in correct pattern eg:5526 8292" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="example@example.com"
                                        pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                                        title="Please input a valid email address, e.g., example@example.com" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        placeholder="First Name" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        placeholder="Last Name" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Age</label>
                                    <input type="number" class="form-control" id="age" name="age" placeholder="Age"
                                        min="2" max="100" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Gender</label>
                                    <div>
                                        <select class="form-select" style="width:150px;" name="gender" id="gender2">
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>

                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="specialNeed">Special Need</label>
                                    <textarea id="specialNeed" class="form-control" name="specialNeed" cols="40"
                                        rows="5"></textarea>
                                </div>

                            </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Add New Child</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addWatchChildren" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Assign Watch</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="function/handleAssignWatch.php" method="POST">
                            <div class="modal-body">
                                <label for="fruit">Choose a child:</label>
                                <input id="assignChildren" list="children" class="form-control" name="assignChild"
                                    name="child" placeholder="HONG xincong or 54230256">
                                <input id="assignChildrenDetail" type="text" class="form-control" readonly
                                    style="background-color: #f2f2f2; color: #555; border: 1px solid #ddd;">

                                <div class="form-group mb-3">
                                    <label for="fruit">Choose a watch:</label>
                                    <input list="watch" class="form-control" id="assignWatch" name="assignWatch"
                                        placeholder="MM AA CC DD">
                                    <input id="assignWatchDetail" type="text" class="form-control" readonly
                                        style="background-color: #f2f2f2; color: #555; border: 1px solid #ddd;">

                                </div>
                                <div class="form-group mb-3">
                                    <label for="fruit">Lowest Heart Rate:</label>
                                    <input type="number" class="form-control" id="assignLowestHeartBeat"
                                        name="assignLowestHeartBeat" placeholder="60" value="60" min="60" max="100"
                                        required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="fruit">Highest Heart Rate:</label>
                                    <input type="number" class="form-control" id="assignHighHeartBeat"
                                        name="assignHighHeartBeat" placeholder="100" value="100" min="60" max="100"
                                        required>
                                </div>
                                <datalist id="children">
                                    <?php
                                    $sql = "SELECT * FROM children c
                                    WHERE NOT EXISTS (
                                        SELECT 1 FROM watchChildren wc
                                        WHERE wc.childrenID = c.id
                                    )";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {

                                            echo '<option value="' . $row['id'] . '" label="Name: ' . $row['lastName'] . " " . $row['firstName'] . "  Phone: " . $row['contact_phone'] . '">';

                                        }
                                    }
                                    ?>
                                </datalist>

                                <datalist id="childrenCheck">
                                    <?php
                                    $sql = "SELECT * FROM children";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {

                                            echo '<option value="' . $row['id'] . '" label="Name: ' . $row['lastName'] . " " . $row['firstName'] . "  Phone: " . $row['contact_phone'] . '">';

                                        }
                                    }
                                    ?>
                                </datalist>

                                <datalist id="watch">
                                    <?php

                                    $sql = "SELECT * FROM watch
                                    WHERE status = 'activate'";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {

                                            echo '<option value="' . $row['watchID'] . '" label="Watch Name:' . $row['watchName'] . '">';

                                        }
                                    }
                                    ?>
                                </datalist>

                                <datalist id="watchCheck">
                                    <?php

                                    $sql = "SELECT * FROM watch";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {

                                            echo '<option value="' . $row['watchID'] . '" label="Watch Name:' . $row['watchName'] . '">';

                                        }
                                    }
                                    ?>
                                </datalist>


                            </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Assign Watch</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modifyWatchChildren" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modify Watch & Child</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="function/handleModifyAssignWatch.php" method="POST">
                            <div class="modal-body">
                                <label for="fruit">Choose a child:</label>
                                <input id="modifyChildren" list="children" class="form-control" name="massignChild"
                                    placeholder="HONG xincong or 54230256">
                                <input id="modifyChildrenDetail" type="text" class="form-control" readonly
                                    style="background-color: #f2f2f2; color: #555; border: 1px solid #ddd;">

                                <div class="form-group mb-3">
                                    <label for="modifyWatch">Choose a watch:</label>
                                    <input list="watch" class="form-control" id="modifyWatch" name="massignWatch"
                                        placeholder="MM AA CC DD">
                                    <input id="modifyWatchDetail" type="text" class="form-control" readonly
                                        style="background-color: #f2f2f2; color: #555; border: 1px solid #ddd;">

                                </div>
                                <div class="form-group mb-3">
                                    <label for="modifyLowestHeartBeat">Lowest Heart Rate:</label>
                                    <input type="number" class="form-control" id="modifyLowestHeartBeat"
                                        name="massignLowestHeartBeat" placeholder="60" value="60" min="60" max="100"
                                        required>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="modifyHighHeartBeat">Highest Heart Rate:</label>
                                    <input type="number" class="form-control" id="modifyHighHeartBeat"
                                        name="massignHighHeartBeat" placeholder="100" value="100" min="60" max="100"
                                        required>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="mwcHide" name="mwcHide">
                        <button class="btn btn-primary" type="submit">Modify</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </main>



    <!-- End Content -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>
    <?php
    include "non-function/library_js.php";
    ?>
<<<<<<< HEAD
    <script>
=======
>>>>>>> dc5e8db6dfaccb8289071e15ba828d0d86f0e317

        const fetch_watch_location = async () => {
            try {
                const response = await fetch("./function/get_watchChildren.php");
                if (response.ok) {
                    const data = await response.json();
                    changeLocation(data);
                } else {
                    // Handle the error if the response is not OK
                    console.error("Error:", response.status);
                }
            } catch (error) {
                // Handle any network or fetch-related errors
                console.error("Error:", error);
            }
        };

        const changeLocation = async (data) => {

            console.log(data)
            data.forEach((watchData) => {
                console.log(watchData)
                let element = document.getElementById("L" + watchData.MacAddress);
                console.log(element)
                if (element !== null) {
                    element.textContent = watchData.locationName;
                }
            })
        };

        setInterval(fetch_watch_location, 1000);
    </script>

</body>

</html>
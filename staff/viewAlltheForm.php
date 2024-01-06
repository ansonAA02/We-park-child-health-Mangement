<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>WePark</title>


    <!-- Calendar CSS -->
    <!-- Bootstrap core CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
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
    <link href="assets/css/dashboard.css" rel="stylesheet">
    <link href="assets/css/rating.css" rel="stylesheet">

    <?php
    include 'non-function/library_css.php';
    ?>


    <script>

    </script>
</head>

<body>
    <?php
    include "function/check_login.php";
    include 'non-function/header.php';
    include 'non-function/sidebar.php';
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

            max-height: 500px;
            /* 超過 500px 高度時出現滾動條 */
            overflow: auto;
            /* 添加滾動 */

        }

        .formList th {
            position: sticky;
            top: -20px;
            background-color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .viewDetail {
            background-color: #D06EFD;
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

        }

        .searchButton {
            background-color: #D06EFD;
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

        }

        .viewDetail:hover {
            background-color: #0B5ED7;
            /* 悬停时的蓝色 */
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
            z-index: 9999;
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
            var formType;


            $(".viewDetail").click(function () {

                var formid = $(this).val();
                formType = formid;
                $("body").addClass("no-scroll");
                $("#" + formid).css('display', 'block');
                var overlay = document.getElementById("overlay");
                overlay.style.display = "block";
                overlay.addEventListener("click", function (event) {
                    event.stopPropagation();
                });
            });

            $(".updateForm").click(function () {
                $("body").addClass("no-scroll");
                $("#" + formType).css('display', 'none');
                $(".overlay").css('display', 'none');
                var overlay = $("#loading-overlay");
                overlay.css("display", "block");

                overlay.click(function (event) {
                    event.stopPropagation();
                });
            });

            $(".overlay").click(function () {
                $("#" + formType).css('display', 'none');
                $(this).css('display', 'none');
                $("body").removeClass("no-scroll");
            });

            $(".close-btn").click(function () {
                var param1 = $(this).data('param1');
                $("#" + param1).css('display', 'none');
                $(".overlay").css('display', 'none');
                $("body").removeClass("no-scroll");
            })

            $(".close-addFoodbtn").click(function () {
                var param1 = $(this).data('param1');
                $("#" + param1).css('display', 'none');
                $(".overlay").css('display', 'none');
                $("body").removeClass("no-scroll");
            })

            $("#search").on("input", function () {
                var inputValue = $(this).val();
            });


            $("#search").on("input", function () {
                var inputValue = $(this).val();
                handleSearchOrClick(inputValue, 0);
                //update index
                var dataToSend = {
                    keyword: inputValue,
                };
                $.ajax({
                    type: "POST",
                    url: "function/handleViewApplicationPageNum.php",
                    data: dataToSend,
                    dataType: "json",
                    success: function (data) {
                        var totalRecords = data.length;; // 
                        var recordsPerPage = 10; //
                        var totalPages = totalRecords / 10; // 

                        // 

                        var pagesHTML = '<ul class="pagination justify-content-center" id="pages">' +
                            '<li class="page-item page-link">«</li>';

                        for (var i = 0; i < totalPages; i++) {
                            pagesHTML += '<li class="pageNum page-item" style="width: 50px;" value="' + i + '">' + (i + 1) + '</li>';
                        }

                        pagesHTML += '<li class="page-item page-link">»</li>' +
                            '</ul>';

                        // 将生成的页码添加到页面中
                        $('#page').html(pagesHTML);

                        $(".pageNum").click(function () {
                            var otherValue = $(this).val();
                            handleSearchOrClick($("#search").val(), otherValue);
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error("Error: " + error);
                    }
                });
            });

            $(".pageNum").click(function () {
                var otherValue = $(this).val();
                handleSearchOrClick($("#search").val(), otherValue);
            });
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
                url: "function/handleViewApplication.php",
                data: dataToSend,
                dataType: "json",
                success: function (data) {
                    $("#formRecord").html(""); // 清空表格内容
                    $("#formRecord").html("<tr><td colspan='8'>" + data.length + "</td></tr>");
                    if (data.length === 0 || Object.keys(data[0]).length === 0) {
                        $("#formRecord").html("<tr><td colspan='8'>No related record</td></tr>");
                    } else {
                        $("#formRecord").append("<tr><th>Training Application ID</th>" +
                            "<th>Training Type</th>" +
                            "<th>School Name</th>" +
                            "<th>School Email</th>" +
                            "<th>Contact Person</th>" +
                            "<th>Contact Phone</th>" +
                            "<th>Application Status</th>" +
                            "<th>Detail</th></tr>");

                        $.each(data, function (index, row) {

                            var newRow = "<tr>";
                            newRow += "<td>" + (row.training_application_id ? row.training_application_id : '') + "</td>";
                            newRow += "<td>" + (row.training_type ? row.training_type : '') + "</td>";
                            newRow += "<td>" + (row.school_name ? row.school_name : '') + "</td>";
                            newRow += "<td>" + (row.school_mail ? row.school_mail : '') + "</td>";
                            newRow += "<td>" + (row.contact_person ? row.contact_person : '') + "</td>";
                            newRow += "<td>" + (row.contact_phone ? row.contact_phone : '') + "</td>";
                            newRow += "<td>" + (row.application_status ? row.application_status : '') + "</td>";
                            newRow += "<td><button class='viewDetail' value='" + (row.training_application_id ? row.training_application_id : '') + "'> Detail</button></td>";
                            newRow += "</tr>";
                            $("#formRecord").append(newRow);


                        });
                        var formType;
                        // 添加click事件监听器
                        $(".viewDetail").click(function () {
                            var formid = $(this).val();
                            formType = formid;
                            $("body").addClass("no-scroll");
                            $("#" + formid).css('display', 'block');
                            var overlay = document.getElementById("overlay");
                            overlay.style.display = "block";
                            overlay.addEventListener("click", function (event) {
                                event.stopPropagation();
                            });
                        });
                        $(".overlay").click(function () {
                            $("#" + formType).css('display', 'none');
                            $(this).css('display', 'none');
                            $("body").removeClass("no-scroll");
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error: " + error);
                }
            });


        }
    </script>
    <br><br><br>
    <!-- 使用包装整个表格的 div -->
    <div class="pagetitle" style=" margin-left: 300px;">
        <h1 style="max-width: 1500px;margin: 0 auto;">Application Form</h1>
    </div>
    <div id="loading-overlay" class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>
    <div id="overlay" class="overlay"></div>
    <div class="table-container">

        <center>
            <form action="viewAlltheForm.php" method="post">


                <input class="form-control" id="search" type="text" placeholder="Search.."><br>

            </form>
            <?php
            $sql = "SELECT COUNT(*) as total FROM training_application"; // 获取总记录数
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            $totalRecords = $row['total'];

            $recordsPerPage = 10; // 每页显示的记录数
            $totalPages = ceil($totalRecords / $recordsPerPage); // 计算总页数
            
            // 输出动态生成的页码
            echo '<nav id="page" aria-label="...">
            <ul class="pagination justify-content-center" id="pages">
            <li class="page-item page-link">«</li>';
            for ($i = 0; $i < $totalPages; $i++) {
                echo '<li class="pageNum" class="page-item" style="width: 50px;" value="' . $i . '">' . $i + 1 . '</li>';
            }
            echo '<li class="page-item page-link">»</li>
            </ul>
            </nav>';
            ?>

            <div class="formList">
                <table id="formRecord">

                    <tr>
                        <th>Training Application ID</th>
                        <th>Training Type</th>
                        <th>School Name</th>
                        <th>School Email</th>
                        <th>Contact Person</th>
                        <th>Contact Phone</th>
                        <th>Application Status</th>
                        <th>Detail</th>

                    </tr>

                    <?php
                    $searchKeyword = "";
                    if (isset($_POST["searchText"])) {
                        $searchKeyword = $_POST["searchText"];
                    }

                    $sql = "SELECT * FROM training_application";
                    $result = $conn->query($sql);
                    $counter = 0;
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['training_application_id'] . "</td>";
                            echo "<td>" . $row['training_type'] . "</td>";
                            echo "<td>" . $row['school_name'] . "</td>";
                            echo "<td>" . $row['school_mail'] . "</td>";
                            echo "<td>" . $row['contact_person'] . "</td>";
                            echo "<td>" . $row['contact_phone'] . "</td>";
                            echo "<td>" . $row['application_status'] . "</td>";
                            echo "<td><button class='viewDetail' value=" . $row['training_application_id'] . ">Detail</button></td>";
                            echo "</tr>";
                            $counter = $counter + 1;
                            if ($counter == 10) {
                                break;
                            }
                        }
                    } else {
                        echo "0 results";
                    }
                    ?>

                </table>
            </div>
    </div>

    </center>

    <!--Form -->
    <?php
    $sql = "SELECT * FROM training_application";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            if ($row['training_type'] == "t") {
                echo '<div id="' . $row['training_application_id'] . '" class="popup justify-content-center">';
                echo '    <span class="close-addFoodbtn" data-param1="' . $row['training_application_id'] . '">&times;</span>';

                ?>
                <form name="teacher_application" action="function/updateApplicationForm.php" method="POST"
                    class="g-3 needs-validation row" novalidate>
                    <h5 class="card-title text-center fs-4">教師遊戲培訓申請</h5>
                    <h5 class="card-title text-center fs-4">
                        <?php echo $row['training_application_id']; ?>
                    </h5>
                    <div class="col-12"> <label for="school_name">學校名稱</label>
                        <input type="text" class="form-control" name="school_name" id="school_name" placeholder=""
                            value="<?php echo $row['school_name']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入學校名稱
                        </div>
                    </div>

                    <div class="col-12 form-group">
                        <label for="school_mail" class="form-label">學校電郵</label>
                        <input type="email" class="form-control" name="school_mail" id="school_mail"
                            value="<?php echo $row['school_mail']; ?>" placeholder="example@gmail.com" required>
                        <div class="invalid-feedback">
                            電郵格式不正確
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_person">聯絡人 </label>
                        <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder="陳先生, 陳小姐"
                            value="<?php echo $row['contact_person']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入聯絡人
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_phone">聯絡電話 </label>
                        <input type="text" class="form-control " name="contact_phone" id="contact_phone" placeholder="12345678"
                            value="<?php echo $row['contact_phone']; ?>" pattern="\d{8}" required>
                        <div class="invalid-feedback">
                            請輸入香港的電話號碼
                        </div>
                    </div>
                    <div class="col-12 form-group">
                        <label for="venue">地點 </label>
                        <input type="text" class="form-control" name="venue" id="venue" placeholder="香港專業教育學院 沙田分校 幼兒教育中心"
                            value="<?php echo $row['venue']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入地點
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="training_date">日期 </label>
                        <input type="date" class="form-control" name="training_date" id="training_date" min=""
                            value="<?php echo $row['training_date']; ?>" placeholder="香港專業教育學院 沙田分校" required>
                        <div class="invalid-feedback">
                            請輸入日期
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="start_time">開始時間 </label>
                        <input type="time" class="form-control" name="start_time" id="start_time"
                            value="<?php echo $row['training_start_time']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入早於結束時間的開始時間
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="end_time">結束時間 </label>
                        <input type="time" class="form-control" name="end_time" id="end_time"
                            value="<?php echo $row['training_end_time']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入晚於開始時間的結束時間
                        </div>
                    </div>


                    <div class="col-6 form-group">
                        <label for="no_of_people">教師人數 </label>
                        <input class="form-control" type="number" name="no_of_people" id="no_of_people" min="1"
                            value="<?php echo $row['number_of_people']; ?>" required />
                        <div class="invalid-feedback">
                            請輸入有效人數
                        </div>
                    </div>
                    <div class="form-group" id="program_group">
                        <label>欲參與培訓項目 (可選多於一項)</label><br>
                        <?php

                        $jsonData = $row['training_programs'];
                        $selectedGames = json_decode($jsonData);


                        $availableGames = ["自由遊戲", "角落遊戲", "建構遊戲", "大自然遊戲", "遊戲評估"];

                        foreach ($availableGames as $game) {
                            $isChecked = in_array($game, $selectedGames) ? 'checked' : '';

                            echo '<div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="programs[]" value="' . $game . '" id="' . $game . '" ' . $isChecked . '>
                                    <label class="form-check-label" for="' . $game . '">' . $game . '</label>
                                </div>';
                        }
                        ?>

                    </div>
                    <select name="status" class="form-control" style="width:560px;">
                        <option value="submitted" <?php if ($row['application_status'] === 'submitted')
                            echo ' selected'; ?>>
                            Submit</option>
                        <option value="approved" <?php if ($row['application_status'] === 'approved')
                            echo ' selected'; ?>>Approve
                        </option>
                        <option value="rejected" <?php if ($row['application_status'] === 'rejected')
                            echo ' selected'; ?>>Reject
                        </option>
                        <option value="cancelled" <?php if ($row['application_status'] === 'cancelled')
                            echo ' selected'; ?>>Cancel
                        </option>
                    </select>
                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />

                    <input type="hidden" name="trainType" value="<?php echo $row['training_type']; ?>" />
                    <input type="hidden" name="application_datetime" value="<?php echo $row['application_datetime']; ?>" />

                    <button class="updateForm btn btn-primary col-12 mt-3" type="submit">更新</button>

                    </div>
                </form>
                </div>


                <?php
            }

            if ($row['training_type'] == "p") {
                echo '<div id="' . $row['training_application_id'] . '" class="popup justify-content-center">';
                echo '    <span class="close-addFoodbtn" data-param1="' . $row['training_application_id'] . '">&times;</span>';

                ?>
                <form name="parent_application" action="function/updateApplicationForm.php" method="POST"
                    class="g-3 needs-validation row" novalidate>
                    <h5 class="card-title text-center fs-4">家長培訓申請</h5>
                    <h5 class="card-title text-center fs-4">
                        <?php echo $row['training_application_id']; ?>
                    </h5>
                    <div class="col-12"> <label for="school_name">學校名稱</label>
                        <input type="text" class="form-control" name="school_name" id="school_name" placeholder=""
                            value="<?php echo $row['school_name']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入學校名稱
                        </div>
                    </div>

                    <div class="col-12 form-group">
                        <label for="school_mail" class="form-label">學校電郵</label>
                        <input type="email" class="form-control" name="school_mail" id="school_mail"
                            value="<?php echo $row['school_mail']; ?>" placeholder="example@gmail.com" required>
                        <div class="invalid-feedback">
                            電郵格式不正確
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_person">聯絡人 </label>
                        <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder="陳先生, 陳小姐"
                            value="<?php echo $row['contact_person']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入聯絡人
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_phone">聯絡電話 </label>
                        <input type="text" class="form-control " name="contact_phone" id="contact_phone" placeholder="12345678"
                            value="<?php echo $row['contact_phone']; ?>" pattern="\d{8}" required>
                        <div class="invalid-feedback">
                            請輸入香港的電話號碼
                        </div>
                    </div>
                    <div class="col-12 form-group">
                        <label for="venue">地點 </label>
                        <input type="text" class="form-control" name="venue" id="venue" placeholder="香港專業教育學院 沙田分校 幼兒教育中心"
                            value="<?php echo $row['venue']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入地點
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="training_date">日期 </label>
                        <input type="date" class="form-control" name="training_date" id="training_date" min=""
                            value="<?php echo $row['training_date']; ?>" placeholder="香港專業教育學院 沙田分校" required>
                        <div class="invalid-feedback">
                            請輸入日期
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="start_time">開始時間 </label>
                        <input type="time" class="form-control" name="start_time" id="start_time"
                            value="<?php echo $row['training_start_time']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入早於結束時間的開始時間
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="end_time">結束時間 </label>
                        <input type="time" class="form-control" name="end_time" id="end_time"
                            value="<?php echo $row['training_end_time']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入晚於開始時間的結束時間
                        </div>
                    </div>

                    <div class="col-6 form-group">
                        <label for="grade">家長所屬級別 </label>
                        <select class="form-select" id="grade" name="grade" required>
                            <option value="幼兒班">幼兒班</option>
                            <option value="低班">低班</option>
                            <option value="高班">高班</option>

                        </select>
                        <div class="invalid-feedback">
                            請輸入選擇家長所屬級別
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="no_of_people">家長人數 </label>
                        <input class="form-control" type="number" name="no_of_people" id="no_of_people" min="1"
                            value="<?php echo $row['number_of_people']; ?>" required />
                        <div class="invalid-feedback">
                            請輸入有效人數
                        </div>
                    </div>
                    <div class="form-group" id="program_group">
                        <label>欲參與培訓項目 (可選多於一項)</label><br>
                        <?php
                        // 假设你有以下 JSON 数据
                        $jsonData = $row['training_programs'];
                        $selectedPrograms = json_decode($jsonData);

                        // 可选的培训项目
                        $availablePrograms = [
                            "家長自由遊戲講座",
                            "家長自由遊戲工作坊",
                            "家長理財遊戲工作坊"
                        ];

                        // 动态生成复选框
            
                        foreach ($availablePrograms as $program) {
                            $isChecked = in_array($program, $selectedPrograms) ? 'checked' : '';

                            echo '<div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="programs[]" value="' . $program . '" id="' . $program . '" ' . $isChecked . '>
                                    <label class="form-check-label" for="' . $program . '">' . $program . '</label>
                                </div>';
                        }
                        ?>
                    </div>
                    <select name="status" class="form-control" style="width:560px;">
                        <option value="submitted" <?php if ($row['application_status'] === 'submitted')
                            echo ' selected'; ?>>
                            Submit</option>
                        <option value="approved" <?php if ($row['application_status'] === 'approved')
                            echo ' selected'; ?>>Approve
                        </option>
                        <option value="rejected" <?php if ($row['application_status'] === 'rejected')
                            echo ' selected'; ?>>Reject
                        </option>
                        <option value="cancelled" <?php if ($row['application_status'] === 'cancelled')
                            echo ' selected'; ?>>Cancel
                        </option>
                    </select>

                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />

                    <input type="hidden" name="trainType" value="<?php echo $row['training_type']; ?>" />
                    <input type="hidden" name="application_datetime" value="<?php echo $row['application_datetime']; ?>" />

                    <button class="updateForm btn btn-primary col-12 mt-3" type="submit">更新</button>

                    </div>
                </form>
                </div>


                <?php
            }

            if ($row['training_type'] == "c") {
                echo '<div id="' . $row['training_application_id'] . '" class="popup justify-content-center">';
                echo '    <span class="close-addFoodbtn" data-param1="' . $row['training_application_id'] . '">&times;</span>';

                ?>
                <form name="teacher_application" action="function/updateApplicationForm.php" method="POST"
                    class="g-3 needs-validation row" novalidate>
                    <h5 class="card-title text-center fs-4">本地社區及海外遊戲交流申請</h5>
                    <h5 class="card-title text-center fs-4">
                        <?php echo $row['training_application_id']; ?>
                    </h5>
                    <div class="col-12"> <label for="school_name">學校名稱</label>
                        <input type="text" class="form-control" name="school_name" id="school_name" placeholder=""
                            value="<?php echo $row['school_name']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入學校/團體名稱
                        </div>
                    </div>

                    <div class="col-12 form-group">
                        <label for="school_mail" class="form-label">學校電郵</label>
                        <input type="email" class="form-control" name="school_mail" id="school_mail"
                            value="<?php echo $row['school_mail']; ?>" placeholder="example@gmail.com" required>
                        <div class="invalid-feedback">
                            電郵格式不正確
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_person">聯絡人 </label>
                        <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder="陳先生, 陳小姐"
                            value="<?php echo $row['contact_person']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入聯絡人
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_phone">聯絡電話 </label>
                        <input type="text" class="form-control " name="contact_phone" id="contact_phone" placeholder="12345678"
                            value="<?php echo $row['contact_phone']; ?>" pattern="\d{8}" required>
                        <div class="invalid-feedback">
                            請輸入香港的電話號碼
                        </div>
                    </div>
                    <div class="col-12 form-group">
                        <label for="venue">地點 </label>
                        <input type="text" class="form-control" name="venue" id="venue" placeholder="香港專業教育學院 沙田分校 幼兒教育中心"
                            value="<?php echo $row['venue']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入地點
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="training_date">日期 </label>
                        <input type="date" class="form-control" name="training_date" id="training_date" min=""
                            value="<?php echo $row['training_date']; ?>" placeholder="香港專業教育學院 沙田分校" required>
                        <div class="invalid-feedback">
                            請輸入日期
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="start_time">開始時間 </label>
                        <input type="time" class="form-control" name="start_time" id="start_time"
                            value="<?php echo $row['training_start_time']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入早於結束時間的開始時間
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="end_time">結束時間 </label>
                        <input type="time" class="form-control" name="end_time" id="end_time"
                            value="<?php echo $row['training_end_time']; ?>" required>
                        <div class="invalid-feedback">
                            請輸入晚於開始時間的結束時間
                        </div>
                    </div>


                    <div class="col-6 form-group">
                        <label for="no_of_people">人數 </label>
                        <input class="form-control" type="number" name="no_of_people" id="no_of_people" min="1"
                            value="<?php echo $row['number_of_people']; ?>" required />
                        <div class="invalid-feedback">
                            請輸入有效人數
                        </div>
                    </div>
                    <div class="form-group" id="program_group">
                        <label>欲參與培訓項目 (可選多於一項)</label><br>
                        <?php

                        $jsonData = $row['training_programs'];
                        $selectedGames = json_decode($jsonData);


                        $availableGames = ["本地學校互訪", "到訪國內學校", "到訪海外學校", "實時網上海外或國內遊戲專家交流"];

                        foreach ($availableGames as $game) {
                            $isChecked = in_array($game, $selectedGames) ? 'checked' : '';

                            echo '<div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="programs[]" value="' . $game . '" id="' . $game . '" ' . $isChecked . '>
                                    <label class="form-check-label" for="' . $game . '">' . $game . '</label>
                                </div>';
                        }
                        ?>

                    </div>
                    <select name="status" class="form-control" style="width:560px;">
                        <option value="submitted" <?php if ($row['application_status'] === 'submitted')
                            echo ' selected'; ?>>
                            Submit</option>
                        <option value="approved" <?php if ($row['application_status'] === 'approved')
                            echo ' selected'; ?>>Approve
                        </option>
                        <option value="rejected" <?php if ($row['application_status'] === 'rejected')
                            echo ' selected'; ?>>Reject
                        </option>
                        <option value="cancelled" <?php if ($row['application_status'] === 'cancelled')
                            echo ' selected'; ?>>Cancel
                        </option>
                    </select>
                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />

                    <input type="hidden" name="trainType" value="<?php echo $row['training_type']; ?>" />
                    <input type="hidden" name="application_datetime" value="<?php echo $row['application_datetime']; ?>" />

                    <<<<<<< HEAD <button class="updateForm btn btn-primary col-12 mt-3" type="submit">更新</button>
                        =======
                        <button class="btn btn-primary col-12 mt-3" type="submit">更新</button>
                        >>>>>>> c86612ada59fc6d472344f3381efbbc4606e0d4f

                        </div>
                </form>
                </div>
                <?php
            }

        }
    }

    ?>

</body>
<script src="../form_validation.js"></script>

</html>
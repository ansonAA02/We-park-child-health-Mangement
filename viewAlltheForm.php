<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>WePark</title>
    <script src="form_validation.js"></script>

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

    <?php
    $_SESSION['ApllicationFormSorting'] = ["training_application_id", "DESC"];
    $orderByColumn = isset($_SESSION['ApllicationFormSorting'][0]) ? $_SESSION['ApllicationFormSorting'][0] : ''; // 檢查並獲取排序的欄位名稱
    $orderByDirection = isset($_SESSION['ApllicationFormSorting'][1]) ? $_SESSION['ApllicationFormSorting'][1] : ''; // 檢查並獲取排序的方向
    


    $teacherFormEnglish = array(
        'title' => "Teacher game training application",
        'schoolName' => 'School Name',
        'schoolMail' => 'School Mail',
        'contactPerson' => 'Contact Person',
        'contactPhone' => "Contact Phone",
        'address' => "Address",
        'date' => "Date",
        'startTime' => "Start Time",
        'endTime' => "End Time",
        'teacherNumber' => "Number of teacher",
        'Want to participate in training programs (choose more than one)' => "Want to participate in training programs (choose more than one)",
        'update' => "Update",
        'free play'=>"free play",
        'corner game'=>"corner game",
        'construction game'=>"construction game",
        'nature games'=>'nature games',
        'game evaluation'=>'game evaluation',


        'please input school name'=>"Please input school name",
        'incorrect email format' =>"Incorrect email format",
        'please input the contact person'=>"Please input the contact perosn",
        'please input HK formate'=>'Please input HK formate',
        'please input address'=>'Please input address',
        'please input date' =>"Please input date",
        'please enter a start time before the end time'=>'Please enter a start time before the end time',
        'Please enter an end time that is later than the start time'=>'Please enter an end time that is later than the start time',
        'please enter valid number of people'=>"Please enter valid number of people"

    );

    $teacherFormChinese = array(
        'title' => "教師遊戲培訓申請",
        'schoolName' => '學校名稱',
        'schoolMail' => '學校電郵',
        'contactPerson' => '聯絡人',
        'contactPhone' => "聯絡電話",
        'address' => "地點",
        'date' => "日期",
        'startTime' => "開始時間",
        'endTime' => "結束時間",
        'teacherNumber' => "教師人數",
        'Want to participate in training programs (choose more than one)' => "欲參與培訓項目 (可選多於一項)",
        'update' => "更新",
        'free play'=>"自由遊戲",
        'corner game'=>"角落遊戲",
        'construction game'=>"建構遊戲",
        'nature games'=>'大自然遊戲',
        'game evaluation'=>'遊戲評估',


        'please input school name'=>"請輸入學校名稱",
        'incorrect email format' =>"電郵格式不正確",
        'please input the contact person'=>"請輸入聯絡人",
        'please input HK formate'=>'請輸入香港的電話號碼',
        'please input address'=>'請輸入地點',
        'please input date' =>"請輸入日期",
        'please enter a start time before the end time'=>'請輸入早於結束時間的開始時間',
        'Please enter an end time that is later than the start time'=>'請輸入晚於開始時間的結束時間',
        'please enter valid number of people'=>"請輸入有效人數"

    );
    $teacherForm = $teacherFormEnglish; //default
    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
        $teacherForm = $teacherFormEnglish;
       
    }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
        $teacherForm = $teacherFormChinese;
    }

   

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

        .cancel {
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

        .grey-button {

            background-color: #ccc;

            color: #555;
            border: none;

            padding: 10px 20px;

            border-radius: 5px;

            cursor: not-allowed;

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

        .viewDetail:hover,
        .cancel:hover {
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

        .grey-button {
            font-size: 15px;
            background-color: #ccc;

            color: #555;
            border: none;

            padding: 10px 20px;

            border-radius: 5px;

            cursor: not-allowed;

        }
    </style>
    <script>
        $(document).ready(function () {
            var formType;
            $(".viewDetail").click(function () {

                var formid = $(this).val();
                formType = formid;
                $("body").addClass("no-scroll");
                $("#" + formType).css('display', 'block');
                var overlay = document.getElementById("overlay");
                overlay.style.display = "block";
                overlay.addEventListener("click", function (event) {
                    event.stopPropagation();
                });
            });

            /*$(".updateForm").on('click', function () {
                $("body").addClass("no-scroll");
             
                
                $(".overlay").css('display', 'none');
                var overlay = $("#loading-overlay");
                overlay.css("display", "block");

                overlay.click(function (event) {
                    event.stopPropagation();
                });
            });*/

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

            var currentPage = 0;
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
                            '<li class="page-item page-link" id="last">«</li>';

                        for (var i = 0; i < totalPages; i++) {
                            if (i == 0) {
                                pagesHTML += '<li class="pageNum page-item page-link text-center active" style="width: 50px;" value="' + i + '">' + (i + 1) + '</li>';
                            } else {
                                pagesHTML += '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' + i + '">' + (i + 1) + '</li>';
                            }
                        }

                        pagesHTML += '<li class="page-item page-link" id="next">»</li>' +
                            '</ul>';

                        // 将生成的页码添加到页面中
                        $('#page').html(pagesHTML);
                        currentPage = 0;
                        $(".pageNum").click(function () {
                            var otherValue = $(this).val();
                            currentPage = otherValue;
                            handleSearchOrClick($("#search").val(), otherValue);
                        });

                        $("#last").click(function () {
                            var lastIndex = parseInt(currentPage) - 1;
                            if (lastIndex >= 0) {
                                handleSearchOrClick($("#search").val(), lastIndex);
                                currentPage = lastIndex;
                                $('#pages li').removeClass('active');
                                $('#pages li.pageNum').eq(lastIndex).addClass('active');
                            }

                        });

                        $("#next").click(function () {
                            var nextIndex = parseInt(currentPage) + 1;
                            if (nextIndex < totalPages) {
                                handleSearchOrClick($("#search").val(), nextIndex);
                                currentPage = nextIndex;
                            }
                            $('#pages li').removeClass('active');
                            $('#pages li.pageNum').eq(nextIndex).addClass('active');

                        });

                        $(".pageNum").click(function () {
                            var otherValue = $(this).val();
                            currentPage = otherValue;
                            handleSearchOrClick($("#search").val(), otherValue);

                            $('.pageNum').removeClass('active');
                            $(this).addClass('active');
                        });

                    },
                    error: function (xhr, status, error) {
                        console.error("Error: " + error);
                    }
                });
            });

            $("#page").on('click', '.pageNum', function () {
                var otherValue = $(this).val();
                currentPage = otherValue;
                handleSearchOrClick($("#search").val(), otherValue);

                $('.pageNum').removeClass('active');
                $(this).addClass('active');
            });

            $('#page').on('click', '#last', function () {
                var lastIndex = parseInt(currentPage) - 1;
                if (lastIndex >= 0) {
                    handleSearchOrClick($("#search").val(), lastIndex);
                    currentPage = lastIndex;
                    $('#pages li').removeClass('active');
                    $('#pages li.pageNum').eq(lastIndex).addClass('active');
                }

            });
            $('#page').on('click', '#next', function () {
                var nextIndex = parseInt(currentPage) + 1;
                if (nextIndex < $(this).val()) {
                    handleSearchOrClick($("#search").val(), nextIndex);
                    currentPage = nextIndex;
                    $('#pages li').removeClass('active');
                    $('#pages li.pageNum').eq(nextIndex).addClass('active');
                }

            });

            $("#formRecord th").on('click', function () {
                var column = $(this).data("column");

                // 使用 AJAX 發送資料到 PHP 檔案
                $.ajax({
                    url: 'function/handleClientApplicationSorting.php',
                    method: 'POST',
                    data: { columnData: column }, // 將資料作為物件傳遞
                    success: function (response) {
                        console.log('Data sent successfully.');
                        // 此處可以處理從 PHP 回傳的任何回應
                        console.log('Response from PHP:', response);
                    },
                    error: function (xhr, status, error) {
                        console.error('Error sending data:', error);
                    }
                });

                handleSearchOrClick($("#search").val(), 0);
                currentPage = 0;
                $('#pages li').removeClass('active');
                $('#pages li.pageNum').eq(currentPage).addClass('active');
            });


        });

        function submitForm(cancelid) {
            let formattedId = cancelid;
            console.log(cancelid);
            if (confirm("Do you want to cancel the booking " + cancelid + " ?")) {
                document.getElementById('cancel' + cancelid).submit();
                var overlay = $("#loading-overlay");
                overlay.css("display", "block");
            }
        }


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
                    //$("#formRecord").html("<tr><td colspan='8'>" + data.length + "</td></tr>");
                    if (data.length === 0 || Object.keys(data[0]).length === 0) {

                    } else {
                        $("#formRecord").append("<tr><th class=sortingPointer scope='col' data-column=training_application_id>Training Application ID</th>" +
                            "<th class=sortingPointer scope='col' data-column=training_type >Training Type</th>" +
                            "<th class=sortingPointer scope='col' data-column=school_name >School Name</th>" +
                            "<th class=sortingPointer scope='col' data-column=contact_person >Contact Person</th>" +
                            "<th class=sortingPointer scope='col' data-column=contact_phone >Contact Phone</th>" +
                            "<th class=sortingPointer scope='col'  data-column=application_status>Application Status</th>" +
                            "<th >Detail</th><th >Cancel</th></tr>");

                        $.each(data, function (index, row) {
                            var newRow = "<tr>";
                            newRow += "<td><b>" + row.training_application_id + "</b></td>";
                            newRow += "<td>" + (row.training_type ? row.training_type : '') + "</td>";
                            newRow += "<td>" + (row.school_name ? row.school_name : '') + "</td>";

                            newRow += "<td>" + (row.contact_person ? row.contact_person : '') + "</td>";
                            newRow += "<td>" + (row.contact_phone ? row.contact_phone : '') + "</td>";
                            newRow += "<td>" + (row.application_status ? row.application_status : '') + "</td>";
                            newRow += "<td><form></form><button class='viewDetail' value='" + (row.training_application_id ? row.training_application_id : '') + "' style='background-color: #6efd88;background-color: rgb(13, 110, 253); color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'> Detail</button></td>";
                            if (row.application_status == "submitted") {
                                var idWithoutEncoding = row.training_application_id; // 不使用 encodeURIComponent
                                newRow += "<td>";
                                newRow += "<form id='cancel" + row.training_application_id + "' action='function/cancelApplicationForm.php' method='post'>";
                                newRow += "<input type='hidden' name='cancel' value='\"" + idWithoutEncoding + "\"'>";
                                newRow += "</form>";
                                newRow += "<button onclick='submitForm(\"" + idWithoutEncoding + "\")' style='background-color: #6efd88;background-color: rgb(13, 110, 253); color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;' " + (row.application_status !== 'submitted' ? 'disabled' : '') + ">Cancel</button>";
                                newRow += "</td>";
                            } else {
                                var idWithoutEncoding = row.training_application_id; // 不使用 encodeURIComponent
                                newRow += "<td>";
                                newRow += "<form id='cancel" + row.training_application_id + "' action='function/cancelApplicationForm.php' method='post'>";
                                newRow += "<input type='hidden' name='cancel' value='\"" + idWithoutEncoding + "\"'>";
                                newRow += "</form>";
                                newRow += "<button onclick='submitForm(\"" + idWithoutEncoding + "\')' style='background-color: #ccc; color: #555; border: none; padding: 10px 20px; border-radius: 5px; cursor: not-allowed;'" + (row.application_status !== 'submitted' ? 'disabled' : '') + ">Cancel</button>";
                                newRow += "</td>";
                            }

                            newRow += "</tr>";
                            $("#formRecord").append(newRow);




                        });
                        //var formType;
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

                        $("#formRecord th").on('click', function () {
                            var column = $(this).data("column");

                            // 使用 AJAX 發送資料到 PHP 檔案
                            $.ajax({
                                url: 'function/handleClientApplicationSorting.php',
                                method: 'POST',
                                data: { columnData: column }, // 將資料作為物件傳遞
                                success: function (response) {
                                    console.log('Data sent successfully.');
                                    // 此處可以處理從 PHP 回傳的任何回應
                                    console.log('Response from PHP:', response);
                                },
                                error: function (xhr, status, error) {
                                    console.error('Error sending data:', error);
                                }
                            });

                            handleSearchOrClick($("#search").val(), 0);
                            currentPage = 0;
                            $('#pages li').removeClass('active');
                            $('#pages li.pageNum').eq(currentPage).addClass('active');
                        });

                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error: " + error);
                }
            });


        }

    </script>
    <!-- Content -->
    <main id="main" class="main">
        <div id="loading-overlay" class="loading-overlay">
            <div class="loading-spinner"></div>
        </div>
        <div id="overlay" class="overlay"></div>
        <div class="pagetitle">
            <h1 style="max-width: 1500px;margin: 0 auto;">Training From</h1>
        </div><!-- End Page Title -->

        <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
            <div class="card-body" style="background-color: white;">
                <h5 class="card-title">Form Record</h5>

                <section class="section dashboard">
                    <div class="row">

                        <div class="col">
                            <input class="form-control" id="search" type="text" placeholder="Search.."><br>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col">
                            <div class='table-responsive formList'>
                                <table class='table' id="formRecord">

                                    <tr>
                                        <th class="sortingPointer" data-column="training_application_id" scope='col'>
                                            Training
                                            Application
                                            ID</th>
                                        <th class="sortingPointer" scope='col' data-column="training_type">Training Type
                                        </th>
                                        <th class="sortingPointer" scope='col' data-column="school_name">School Name
                                        </th>
                                        <th class="sortingPointer" scope='col' data-column="contact_person">Contact
                                            Person</th>
                                        <th class="sortingPointer" scope='col' data-column="contact_phone">Contact Phone
                                        </th>
                                        <th class="sortingPointer" scope='col' data-column="application_status">
                                            Application Status</th>
                                        <th class="sortingPointer" scope='col'>Detail</th>
                                        <th class="sortingPointer" scope='col'>Cancel</th>
                                    </tr>
                                    <?php
                                    $searchKeyword = "";
                                    if (isset($_POST["searchText"])) {
                                        $searchKeyword = $_POST["searchText"];
                                    }

                                    $sql = "SELECT * FROM training_application  
                                            WHERE
                                            school_mail LIKE '%" . $_SESSION['email'] . "%'
                                            ORDER BY $orderByColumn $orderByDirection";

                                    $result = $conn->query($sql);
                                    $counter = 0;
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {

                                            $id = htmlspecialchars($row['training_application_id'], ENT_QUOTES);
                                            $encoded_id = json_encode($id);
                                            echo "<tr>";
                                            echo "<td style='vertical-align: middle; height: 80px;'><b>" . $id . "</b></td>";
                                            echo "<td style='vertical-align: middle;'>" . $row['training_type'] . "</td>";
                                            echo "<td style='vertical-align: middle;'>" . $row['school_name'] . "</td>";
                                            echo "<td style='vertical-align: middle;'>" . $row['contact_person'] . "</td>";
                                            echo "<td style='vertical-align: middle;'>" . $row['contact_phone'] . "</td>";
                                            echo "<td style='vertical-align: middle;'>" . $row['application_status'] . "</td>";
                                            echo "<td style='vertical-align: middle;'><form></form><button class='viewDetail' value=" . $encoded_id . ">Detail</button></td>";


                                            if ($row['application_status'] === 'submitted') {
                                                $buttonClass = 'cancel';
                                            } else {
                                                $buttonClass = 'grey-button';
                                            }
                                            echo "<td style='vertical-align: middle;'>
                                <form id='cancel" . $id . "' action='function/cancelApplicationForm.php' method='post'>
                                    <input type='hidden' name='cancel' value='" . $encoded_id . "'>
                                </form>
                                <input type='button' onClick='submitForm(" . $encoded_id . ")' value='Cancel' class='" . $buttonClass . "' " . ($row['application_status'] !== 'submitted' ? 'disabled' : '') . ">
                            </td>";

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
                            <?php
                            $sqlNum = "SELECT COUNT(*) as total FROM training_application WHERE school_mail LIKE '%" . $_SESSION['email'] . "%'";
                            // 获取总记录数
                            $result = $conn->query($sqlNum);
                            $row = $result->fetch_assoc();
                            $totalRecords = $row['total'];

                            $recordsPerPage = 10; // 每页显示的记录数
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
                            ?>
                        </div>

                </section>

            </div>

        </div>
    </main>

    <?php
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            if ($row['training_type'] == "t") {
                echo '<div id="' . $row['training_application_id'] . '" class="popup justify-content-center">';
                echo '    <span class="close-addFoodbtn" data-param1="' . $row['training_application_id'] . '">&times;</span>';

                ?>
                <form name="teacher_application" action="function/updateApplicationForm.php" method="POST"
                    class="g-3 needs-validation row" novalidate>
                    <h5 class="card-title text-center fs-4"><?php echo $teacherForm['title'];?></h5>
                    <h5 class="card-title text-center fs-4">
                        <?php echo $row['training_application_id']; ?>
                    </h5>
                    <div class="col-12"> <label for="school_name"><?php echo $teacherForm['schoolName'];?></label>
                        <input type="text" class="form-control" name="school_name" id="school_name" placeholder=""
                            value="<?php echo $row['school_name']; ?>" required>
                        <div class="invalid-feedback">
                        <?php echo $teacherForm['please input school name'];?>
                        </div>
                    </div>

                    <div class="col-12 form-group">
                        <label for="school_mail" class="form-label"><?php echo $teacherForm['schoolMail'];?></label>
                        <input type="email" class="form-control" name="school_mail" id="school_mail"
                            value="<?php echo $row['school_mail']; ?>" placeholder="example@gmail.com" required>
                        <div class="invalid-feedback">
                        <?php echo $teacherForm['incorrect email format'];?>
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_person"><?php echo $teacherForm['contactPerson'];?> </label>
                        <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder="陳先生, 陳小姐"
                            value="<?php echo $row['contact_person']; ?>" required>
                        <div class="invalid-feedback">
                        <?php echo $teacherForm['please input the contact person'];?>
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_phone"><?php echo $teacherForm['contactPhone'];?> </label>
                        <input type="text" class="form-control " name="contact_phone" id="contact_phone" placeholder="12345678"
                            value="<?php echo $row['contact_phone']; ?>" pattern="\d{8}" required>
                        <div class="invalid-feedback">
                             <?php echo $teacherForm['please input HK formate'];?>
                        </div>
                    </div>
                    <div class="col-12 form-group">
                        <label for="venue"><?php echo $teacherForm['address'];?> </label>
                        <input type="text" class="form-control" name="venue" id="venue" placeholder="香港專業教育學院 沙田分校 幼兒教育中心"
                            value="<?php echo $row['venue']; ?>" required>
                        <div class="invalid-feedback">
                        <?php echo $teacherForm['please input address'];?>
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="training_date"><?php echo $teacherForm['date'];?> </label>
                        <input type="date" class="form-control" name="training_date" id="training_date" min=""
                            value="<?php echo $row['training_date']; ?>" placeholder="香港專業教育學院 沙田分校" required>
                        <div class="invalid-feedback">
                        <?php echo $teacherForm['please input date'];?>
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="start_time"><?php echo $teacherForm['startTime'];?> </label>
                        <input type="time" class="form-control" name="start_time" id="start_time"
                            value="<?php echo $row['training_start_time']; ?>" required>
                        <div class="invalid-feedback">
                          <?php echo $teacherForm['please enter a start time before the end time'];?>
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="end_time"><?php echo $teacherForm['endTime'];?> </label>
                        <input type="time" class="form-control" name="end_time" id="end_time"
                            value="<?php echo $row['training_end_time']; ?>" required>
                        <div class="invalid-feedback">
                        <?php echo $teacherForm['Please enter an end time that is later than the start time'];?>
                        </div>
                    </div>


                    <div class="col-6 form-group">
                        <label for="no_of_people"><?php echo $teacherForm['teacherNumber'];?> </label>
                        <input class="form-control" type="number" name="no_of_people" id="no_of_people" min="1"
                            value="<?php echo $row['number_of_people']; ?>" required />
                        <div class="invalid-feedback">
                        <?php echo $teacherForm['please enter valid number of people'];?>
                        </div>
                    </div>
                    <div class="form-group" id="program_group">
                        <label><?php echo $teacherForm['Want to participate in training programs (choose more than one)'];?></label><br>
                        <?php

                        $jsonData = $row['training_programs'];
                        $selectedGames = json_decode($jsonData);


                        $availableGames = ["自由遊戲", "角落遊戲", "建構遊戲", "大自然遊戲", "遊戲評估"];
                        $showLanguage = [$teacherForm['free play'],$teacherForm['corner game'],$teacherForm['construction game'],
                        $teacherForm['nature games'],$teacherForm['game evaluation']];
                        $languageIndex=0;
                        foreach ($availableGames as $game) {
                            $isChecked = in_array($game, $selectedGames) ? 'checked' : '';

                            echo '<div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="programs[]" value="' . $game . '" id="' . $game . '" ' . $isChecked . '>
                                    <label class="form-check-label" for="' . $game . '">' .    $showLanguage[$languageIndex] . '</label>
                                </div>';
                                $languageIndex=$languageIndex+1;
                        }


                        if ($row['application_status'] === 'approved') {
                            $buttonStyle = "background-color: #ccc; color: #555; cursor: not-allowed;";
                        } else {
                            $buttonStyle = "";
                        }
                        ?>

                    </div>
                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />

                    <input type="hidden" name="trainType" value="<?php echo $row['training_type']; ?>" />
                    <input type="hidden" name="application_datetime" value="<?php echo $row['application_datetime']; ?>" />

                    <button style="<?php echo $buttonStyle; ?>" class="updateForm btn btn-primary col-12 mt-3" type="submit" <?php echo ($row['application_status'] === 'approved') ? 'disabled' : ''; ?>><?php echo $teacherForm['update'];?> </button>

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

                        if ($row['application_status'] === 'approved') {
                            $buttonStyle = "background-color: #ccc; color: #555; cursor: not-allowed;";
                        } else {
                            $buttonStyle = "";
                        }

                        ?>
                    </div>


                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />

                    <input type="hidden" name="trainType" value="<?php echo $row['training_type']; ?>" />
                    <input type="hidden" name="application_datetime" value="<?php echo $row['application_datetime']; ?>" />

                    <button style="<?php echo $buttonStyle; ?>" class="updateForm btn btn-primary col-12 mt-3" type="submit" <?php echo ($row['application_status'] === 'approved') ? 'disabled' : ''; ?>>更新</button>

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
                        if ($row['application_status'] === 'approved') {
                            $buttonStyle = "background-color: #ccc; color: #555; cursor: not-allowed;";
                        } else {
                            $buttonStyle = "";
                        }
                        ?>

                    </div>

                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />

                    <input type="hidden" name="trainType" value="<?php echo $row['training_type']; ?>" />
                    <input type="hidden" name="application_datetime" value="<?php echo $row['application_datetime']; ?>" />

                    <button style="<?php echo $buttonStyle; ?>" class="updateForm btn btn-primary col-12 mt-3" type="submit" <?php echo ($row['application_status'] === 'approved') ? 'disabled' : ''; ?>>更新</button>


                    </div>
                </form>
                </div>
                <?php
            }
        }
    }

    ?>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <?php
    include "non-function/library_js.php";
    ?>


</body>

</html>
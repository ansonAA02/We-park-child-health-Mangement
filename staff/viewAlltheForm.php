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

        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;

        }



        .no-scroll {
            overflow: hidden;
        }
    </style>
    <script>
        $(document).ready(function () {
            $(".overlay").click(function () {
                $("#" + formType).css('display', 'none');
                $(this).css('display', 'none');
                $("body").removeClass("no-scroll");
            });


            $(".viewDetail").click(function () {
                var formid = $(this).val();
                $("body").addClass("no-scroll");
                $("#" + formid).css('display', 'block');
                var overlay = document.getElementById("overlay");
                overlay.style.display = "block";
                overlay.addEventListener("click", function (event) {
                    event.stopPropagation();
                });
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

                var dataToSend = {
                    keyword: inputValue
                };

                $.ajax({
                    type: "POST", // 使用 POST 请求
                    url: "function/handleViewApplication.php",
                    data: dataToSend,
                    dataType: "json", // 声明预期的响应数据类型为 JSON
                    success: function (data) {
                        $("#formTable").html("");

                        $.each(data, function (index, row) {
                            // 将每行数据插入表格
                            var newRow = "<tr>";
                            newRow += "<td>" + row.training_application_id + "</td>";
                            newRow += "<td>" + row.training_type + "</td>";
                            newRow += "<td>" + row.school_name + "</td>";
                            newRow += "<td>" + row.school_mail + "</td>";
                            newRow += "<td>" + row.contact_person + "</td>";
                            newRow += "<td>" + row.contact_phone + "</td>";
                            newRow += "<td>" + row.application_status + "</td>";
                            newRow += "<td><button class='viewDetail' value='" + row.training_application_id + "'>View Detail</button></td>";
                            newRow += "</tr>"
                            $("#formTable").append(newRow);

                            $(".viewDetail").click(function () {
                                var formid = $(this).val();
                                $("body").addClass("no-scroll");
                                $("#" + formid).css('display', 'block');
                                var overlay = document.getElementById("overlay");
                                overlay.style.display = "block";
                                overlay.addEventListener("click", function (event) {
                                    event.stopPropagation();
                                });
                            });
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error("Error: " + error);
                    }
                });

            });


        });
    </script>
    <br><br><br>
    <!-- 使用包装整个表格的 div -->
    <div class="pagetitle" style=" margin-left: 300px;">
        <h1 style="max-width: 1500px;margin: 0 auto;">Application Form</h1>
    </div>
    <div id="overlay" class="overlay"></div>
    <div class="table-container">

        <center>
            <table>
                <tr>
                    <td colspan="8"> <input type=text id="search" class=form-control value="" placeholder="search..">
                    </td>
                </tr>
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
                $sql1 = "SELECT COUNT(training_application_id) as c FROM training_application";
                $result1 = mysqli_query($conn, $sql1);
                $data = mysqli_fetch_assoc($result1);
                $count = $data['c'];
                $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;


                $num = 8;

                $total = ceil($count / $num);
                if ($page <= 1) {
                    $page = 1;
                }
                if ($page >= $total) {
                    $page = $total;
                }
                $offset = ($page - 1) * $num;
                $offset = $offset < 0 ? 0 : $offset;
                $sql = "SELECT * FROM training_application LIMIT $offset, $num";
                $result = $conn->query($sql);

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
                        echo "<td><button class='viewDetail' value=" . $row['training_application_id'] . ">View Detail</button></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "0 results";
                }
                ?>
                <tr id="formTable">
                </tr>
            </table>
            <?php
            echo '<center><tr><td colspan="5"><a href="viewAllthrForm.php?page=1" class="btn btn-primary">
                <i class="bi bi-chevron-bar-left"></i></a>  <a href="viewAlltheForm.php?page=' . ($page - 1) . '" class="btn btn-primary">
                <i class="bi bi-chevron-left"></i></a>   <a href="viewAlltheForm.php?page=' . ($page + 1) . '" class="btn btn-primary">
                <i class="bi bi-chevron-right"></i></a>  <a href="viewAlltheForm.php?page=' . $total . '" class="btn btn-primary">
                <i class="bi bi-chevron-bar-right"></i></a></td></tr></center>';
            echo "<center>Current Page: $page   Total Pages: $total<center>";
            ?>
    </div>

    </center>

    <!--Form -->
    <?php
    $sql = "SELECT * FROM training_application";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            if ($row['training_type'] == "T") {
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
                            Submitted</option>
                        <option value="approved" <?php if ($row['application_status'] === 'approved')
                            echo ' selected'; ?>>Approve
                        </option>
                        <option value="rejected" <?php if ($row['application_status'] === 'rejected')
                            echo ' selected'; ?>>Reject
                        </option>
                    </select>
                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />
                    <button class="btn btn-primary col-12 mt-3" type="submit">更新</button>

                    </div>
                </form>
                </div>


                <?php
            }

            if ($row['training_type'] == "P") {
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
                            Submitted</option>
                        <option value="approved" <?php if ($row['application_status'] === 'approved')
                            echo ' selected'; ?>>Approve
                        </option>
                        <option value="rejected" <?php if ($row['application_status'] === 'rejected')
                            echo ' selected'; ?>>Reject
                        </option>
                    </select>

                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />
                    <button class="btn btn-primary col-12 mt-3" type="submit">更新</button>

                    </div>
                </form>
                </div>


                <?php
            }

            if ($row['training_type'] == "C") {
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
                            Submitted</option>
                        <option value="approved" <?php if ($row['application_status'] === 'approved')
                            echo ' selected'; ?>>Approve
                        </option>
                        <option value="rejected" <?php if ($row['application_status'] === 'rejected')
                            echo ' selected'; ?>>Reject
                        </option>
                    </select>
                    <input type="hidden" name="form" value="teacher_application" />
                    <input type="hidden" name="applicationId" value="<?php echo $row['training_application_id']; ?>" />
                    <button class="btn btn-primary col-12 mt-3" type="submit">更新</button>

                    </div>
                </form>
                </div>
                <?php
            }

        }
    }

    ?>
    <script src="../form_validation.js"></script>
    <script>
        $(document).ready(function () {
            $(".viewDetail").click(function () {
                var formid = $(this).val();
                $("body").addClass("no-scroll");
                $("#" + formid).css('display', 'block');
                var overlay = document.getElementById("overlay");
                overlay.style.display = "block";
                overlay.addEventListener("click", function (event) {
                    event.stopPropagation();
                });
            });
        });
    </script>
</body>

</html>
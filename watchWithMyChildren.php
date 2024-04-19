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
            width: 60px;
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

            $("#formRecord").on('click', '.modify', function () {
                //console.log($(this).attr('name'));          
                childrenWatchID = $(this).val();
                $.ajax({
                    url: "./function/getEditWatchChildrenHeartRate.php?childrenId=" + childrenWatchID,
                    method: "GET",
                    dataType: "json",
                    success: function (res) {
                        console.log(res);
                        $('input').val("");
                        $('#mwcHide').val(childrenWatchID);
                        $('#modifyLowestHeartBeat').val(res[0].lowestHeartBeat);
                        $('#modifyHighHeartBeat').val(res[0].highestHeartBeat);
                    },
                    error: function (err) {
                        console.log(err);
                    },
                });
            });
            
            function getAccidentChildren() {
                $.ajax({
                    type: "POST",
                    url: "function/handlegetMyChildrentHeartRate.php",
                    success: function (data) {
                        console.log("get data:", data);
                        var showHeartBeatAccidentInput = document.getElementById("showHeartBeatAccident");
                        var mainElement = document.getElementById("heatBeatAccidentBlock");

                        $.each(data, function (index, row) {
                            var heartBeatId = '#H' + row.watchID;
                            var lcaotionId = '#L' + row.watchID;
                            $(lcaotionId).html(row.locationName);

                            $(heartBeatId).val(row.heartBeat+"bpm");
                            console.log(heartBeatId + "  " + row.heartBeat+" "+row.locationName);
                        });
                        if (data.length > 0) {
                            //document.getElementById('alertButton').click(); // 'myButton' 是按钮的 ID
                        }

                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.error("Fail" + errorThrown);
                    }
                });
            }
            setInterval(getAccidentChildren, 3000);
        });


    </script>

    <?php
    include "non-function/library_css.php"
        ?>

    <!-- Content -->
    <main id="main" class="main">
        <div id="loading-overlay" class="loading-overlay">
            <div class="loading-spinner"></div>
        </div>
        <div id="overlay" class="overlay"></div>
        <div class="pagetitle">
            <h1 style="max-width: 1500px;margin: 0 auto;">My Children In Park</h1>
        </div><!-- End Page Title -->


        <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
            <div class="card-body" style="background-color: white;">
                <br>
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

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $searchKeyword = "";
                                        if (isset($_POST["searchText"])) {
                                            $searchKeyword = $_POST["searchText"];
                                        }

                                        $sql = "SELECT * FROM watchchildren 
                                        INNER JOIN children ON children.id = watchchildren.childrenID
                                        WHERE children.email = '$_SESSION[email]'";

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
                      data-watch-id='{$row['watchChildrenID']}' id=H" . $watchName['watchID'] . " max=" . $row['highestHeartBeat'] . " min=" . $row['lowestHeartBeat'] . " value='".$row['heartBeat']."bpm'></b></td>";

                                                echo "<td style='vertical-align: middle;'><b><span id=L".$watchName['watchID'] .">" . $row['locationName'] . "</span></b></td>";
                                                echo "<td><button type='button' value=$row[watchChildrenID] class='modify btn btn-primary' data-bs-toggle='modal' data-bs-target='#modifyWatchChildren'
                      >Modify</button></td>";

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


        <div class="modal fade" id="modifyWatchChildren" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modify Watch & Child</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="function/handleParentUpdateChildrenHeartRate.php" method="POST">
                            <div class="modal-body">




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


</body>

</html>
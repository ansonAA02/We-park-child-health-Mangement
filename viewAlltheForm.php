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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Upload Excel CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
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
        $(document).ready(function() {
            $(".overlay").click(function() {
                $("#" + formType).css('display', 'none');
                $(this).css('display', 'none');
                $("body").removeClass("no-scroll");
            });


            $(".viewDetail").click(function() {
                var formid = $(this).val();
                $("body").addClass("no-scroll");
                $("#" + formid).css('display', 'block');
                var overlay = document.getElementById("overlay");
                overlay.style.display = "block";
                overlay.addEventListener("click", function(event) {
                    event.stopPropagation();
                });
            });

            $(".close-btn").click(function() {
                var param1 = $(this).data('param1');
                $("#" + param1).css('display', 'none');
                $(".overlay").css('display', 'none');
                $("body").removeClass("no-scroll");
            })

            $(".close-addFoodbtn").click(function() {
                var param1 = $(this).data('param1');
                $("#" + param1).css('display', 'none');
                $(".overlay").css('display', 'none');
                $("body").removeClass("no-scroll");
            })

        });
    </script>
    <br><br><br>
    <!-- 使用包装整个表格的 div -->
    <div class="pagetitle " style=" margin-left: 300px;">
        <h1 style="max-width: 1500px;margin: 0 auto;">Application Form</h1>
    </div>
    <div id="overlay" class="overlay"></div>
    <div class="table-container">

        <center>
            <table>
                <tr>
                    <th>Training Application ID</th>
                    <th>Training Type</th>
                    <th>School Name</th>
                    <th>School Email</th>
                    <th>Contact Person</th>
                    <th>Contact Phone</th>
                    <th>Application Status</th>
                    <th>Detail</th>
                    <th> <input type="submit" id="addFoodButton" class="add-button" name="add" value="Add"></th>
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
                $result = mysqli_query($conn, $sql);
                if ($result->num_rows > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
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
                echo '</table>';
                echo '<center><tr><td colspan="5"><a href="viewAlltheForm.php?page=1" class="btn btn-primary"><i class="bi bi-chevron-bar-left"></i></a>  <a href="viewAlltheForm.php?page=' . ($page - 1) . '" class="btn btn-primary"><i class="bi bi-chevron-left"></i></a>   <a href="viewAlltheForm.php?page=' . ($page + 1) . '" class="btn btn-primary"><i class="bi bi-chevron-right"></i></a>  <a href="viewAlltheForm.php?page=' . $total . '" class="btn btn-primary"><i class="bi bi-chevron-bar-right"></i></a></td></tr></center>';
                echo  "<center>Current Page: $page   Total Pages: $total<center>";
                ?>



    </div>

    </center>

    <!--Form -->
    <?php
    $sql = "SELECT * FROM training_application";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {


            echo '<div id="' . $row['training_application_id'] . '" class="popup">';
            echo '    <span class="close-addFoodbtn" data-param1="addFood">&times;</span>';
            echo '    <form action="RestaurantManagement.php" method="POST">';

            echo '    </form>';
            echo '</div>';
        }
    }

    ?>

</body>

</html>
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

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h1 {}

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
            margin-right: 250px; /* 向右移动 50px */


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

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <?php
    include "function/check_login.php";
    include 'non-function/header.php';
    include 'non-function/sidebar.php';
    ?>
    

        <br><br><br>
        <!-- 使用包装整个表格的 div -->
        <div class="pagetitle" style=" margin-left: 300px;">
                <h1 style="max-width: 1500px;margin: 0 auto;">Application Form</h1>
        </div>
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
                </tr>

                <?php
                // 连接到数据库
                $hostname = "127.0.0.1";
                $username = "root";
                $pwd = "";
                $db = "fyp";
                $conn = mysqli_connect($hostname, $username, $pwd, $db)
                    or die(mysqli_connect_error());

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // 查询数据库中的数据
                $sql = "SELECT * FROM training_application";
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
                        echo "</tr>";
                    }
                } else {
                    echo "0 results";
                }
                ?>

            </table>
        </div>
    </center>
</body>

</html>
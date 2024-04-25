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

  <?php
  $_SESSION['WatchFormSorting'] = ["watchID", "DESC"];
  $orderByColumn = isset($_SESSION['WatchFormSorting'][0]) ? $_SESSION['WatchFormSorting'][0] : ''; // 檢查並獲取排序的欄位名稱
  $orderByDirection = isset($_SESSION['WatchFormSorting'][1]) ? $_SESSION['WatchFormSorting'][1] : ''; // 檢查並獲取排序的方向
  $trainingTypeTranslate = array(
    "c" => "Communication Training",
    "t" => "Teacher Training",
    "p" => "Parent Training"
  );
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
      /* 靠右浮動 */
      /* 或者使用 flexbox 屬性 */
      /* display: flex; */
      /* justify-content: flex-end; */
      /* 你可以根據需求選擇使用 float 或 flexbox */

      background-color: #D06EFD;
      background-color: rgb(13, 110, 253);
      /* 十六进制颜色值 */
      color: #fff;
      /* 文本颜色，白色或其他适合的颜色 */

      /* 按钮内边距，可根据需要调整 */
      border: none;
      /* 去掉按钮边框 */
      border-radius: 5px;
      /* 圆角按钮 */
      cursor: pointer;
      /* 鼠标悬停时显示手型光标 */
      width: 200px;
      height: 40px;
      /*bottom: 200px;*/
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
    $(document).ready(function() {
      var formType;
      var pageIndexforSorting = setCurrentPages($("#page").html());
      var forNextIndex = false;
      //var currentPage = setCurrentPageIndex(0);
      $(".viewDetail").click(function() {

        var formid = $(this).val();
        formType = formid;
        $("body").addClass("no-scroll");
        $("#" + formid).css('display', 'block');
        var overlay = document.getElementById("overlay");
        overlay.style.display = "block";
        overlay.addEventListener("click", function(event) {
          event.stopPropagation();
        });
      });

      $(".updateForm").on('click', function() {
        var form = $(this).closest('form')[0];

        if (form.checkValidity()) {
          console.log('yes');
          $("body").addClass("no-scroll");


          $(".overlay").css('display', 'none');
          var overlay = $("#loading-overlay");
          overlay.css("display", "block");

          overlay.click(function(event) {
            event.stopPropagation();
          });
        } else {

          console.log('no');
        }
      });

      $(".overlay").click(function() {
        $("#" + formType).css('display', 'none');
        $(this).css('display', 'none');
        $("body").removeClass("no-scroll");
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

      $("#search").on("input", function() {
        var inputValue = $(this).val();
      });

      var currentPage = 0;
      var totalPages = 0;
      var pageIndexforSorting = "";
      $("#search").on("input", function() {
        var inputValue = $(this).val();
        handleSearchOrClick(inputValue, 0);
        //update index
        var dataToSend = {
          keyword: inputValue,
        };
        $.ajax({
          type: "POST",
          url: "function/handleViewWatchPageNum.php",
          data: dataToSend,
          dataType: "json",
          success: function(data) {
            var totalRecords = data.length;; // 
            var recordsPerPage = 10;
            var totalPages =totalRecords / recordsPerPage;

            /* console.log(totalPages);
             console.log(77777777777777);*/
            // 
            if (isNaN(totalPages)) {
              pageIndexforSorting = $("#page").html();
              $('#page').html("No related record");

            } else {
              var pagesHTML = '<ul class="pagination justify-content-center" id="pages">' +
                '<li class="page-item page-link" id="last">«</li>';

              for (var i = 0; i < totalPages; i++) {
                if (i == totalPages) {
                  break;
                }
                if (i == 0) {
                  pagesHTML += '<li class="pageNum page-item page-link text-center active" style="width: 50px;" value="' + i + '">' + (i + 1) + '</li>';
                } else {
                  pagesHTML += '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' + i + '">' + (i + 1) + '</li>';
                }


              }

              if (totalPages > 3) {
                pagesHTML += '<li class="page-item page-link">...</li>';
                pagesHTML += '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' + (totalPages - 1) + '">' + (totalPages) + '</li>';
              }
              pagesHTML += '<li class="page-item page-link" id="next" value="' + totalPages + '">»</li>' +
                '</ul>';
              pageIndexforSorting = pagesHTML;
              setCurrentPages(pagesHTML);
              setCurrentPageIndex(0);
              //console.log(pageIndexforSorting);
              // 将生成的页码添加到页面中
              $('#page').html(pagesHTML);

            }

          },
          error: function(xhr, status, error) {
            console.error("Error: " + error);
          }
        });
      });


      $('#page').on('click', '#last', function() {
        var max = $("#next").val();
        var lastIndex = parseInt(currentPage) - 1;
        if (lastIndex >= 0) {
          handleSearchOrClick($("#search").val(), lastIndex);
          currentPage = lastIndex;
          $('#pages li').removeClass('active');
          $('#pages li.pageNum').eq(lastIndex).addClass('active');
        }
        if (lastIndex > 1) {
          generatePagination(lastIndex, max);
        }

        if (lastIndex > 1) {
          $('#pages li').removeClass('active');
          $('#pages li.pageNum').eq(2).addClass('active');
        }

      });
      $('#page').on('click', '#next', function() {
        //currentPage =getCurrentPageIndex();
        var nextIndex = parseInt(currentPage) + 1;
        console.log(nextIndex);
        if (nextIndex < $(this).val()) {
          handleSearchOrClick($("#search").val(), nextIndex);
          currentPage = nextIndex;
          $('#pages li').removeClass('active');
          $('#pages li.pageNum').eq(currentPage).addClass('active');
          if (nextIndex > 2 && nextIndex <= $(this).val()) {
            generatePagination(nextIndex, $(this).val());
          }
        }

        var elements = $('#pages li.pageNum');

        for (var i = 0; i < elements.length; i++) {
          var value = $(elements[i]).attr('value');
          if (value == nextIndex) {
            $(elements[i]).addClass('active');
          } else {
            $(elements[i]).removeClass('active');
          }
        }





      });

      $("#page").on('click', '.pageNum', function() {
        var max = $("#next").val();
        var otherValue = $(this).val();
        currentPage = otherValue;
        handleSearchOrClick($("#search").val(), otherValue);


        if (currentPage <= max && currentPage >= 1) {
          if (currentPage == max) {
            generatePagination(currentPage, max);
          } else {
            generatePagination(currentPage + 1, max);
          }
          $('.pageNum').removeClass('active');
          $('#pages li.pageNum').eq(1).addClass('active');
        }
        if (currentPage == max - 1) {
          $('.pageNum').removeClass('active');
          $('#pages li.pageNum').eq(2).addClass('active');
        }

        if (currentPage == 0) {
          $('.pageNum').removeClass('active');
          $('#pages li.pageNum').eq(0).addClass('active');
        }
      });

      $("#formRecord th").on('click', function() {

        var column = $(this).data("column");
        setCurrentPageIndex(0);
        currentPage = 0;
        console.log(getCurrentPageIndex());
        // 使用 AJAX 發送資料到 PHP 檔案
        $.ajax({
          url: 'function/handleWatchSorting.php',
          method: 'POST',
          data: {
            columnData: column
          }, // 將資料作為物件傳遞
          success: function(response) {
            console.log('Data sent successfully.');
            // 此處可以處理從 PHP 回傳的任何回應
            console.log('Response from PHP:', response);
            //console.log(pageIndexforSorting);
          },
          error: function(xhr, status, error) {
            console.error('Error sending data:', error);
          }
        });

        handleSearchOrClick($("#search").val(), 0);
        $('#page').html(getCurrentPages());
        //console.log(getCurrentPages());
        //currentPage = 0;
        setCurrentPageIndex(0);
        $('#pages li').removeClass('active');
        $('#pages li.pageNum').eq(currentPage).addClass('active');
      });

      $("#editVerfyEmailButton").click(function() {
        var formid = "editVerfyEmail";
        formType = formid;
        $("body").addClass("no-scroll");
        $("#" + formid).css('display', 'block');
        var overlay = document.getElementById("overlay");
        overlay.style.display = "block";
        overlay.addEventListener("click", function(event) {
          event.stopPropagation();
        });
      });

      $(".close-btn-EditVerifyEmail").click(function() {
        var param1 = "editVerfyEmail";
        $("#" + param1).css('display', 'none');
        $(".overlay").css('display', 'none');
        $("body").removeClass("no-scroll");
      })

    });

    function setCurrentPages(html) {
      pageIndexforSorting = html;
    }

    function getCurrentPages() {
      return pageIndexforSorting;
    }

    function setCurrentPageIndex(current) {
      currentPage = current;
    }

    function getCurrentPageIndex() {
      //currentPage = currentPage;
      return currentPage;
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
        url: "function/handleViewWatch.php",
        data: dataToSend,
        dataType: "json",
        success: function(data) {
          $("#formRecord").html(""); // 清空表格内容
          //$("#formRecord").html("<tr><td colspan='8'>" + data.length + "</td></tr>");
          if (data.length === 0 || Object.keys(data[0]).length === 0) {

          } else {


            $("#formRecord").append("<tr><th class=sortingPointer scope='col' data-column=Watch_ID>Watch ID</th>" +
              "<th class=sortingPointer scope='col' data-column=Watch_Name >Watch Name</th>" +
              "<th class=sortingPointer scope='col' data-column=Status>Status</th>" +
              "<th class=sortingPointer scope='col' data-column=Model_Number >Model Number</th>" +
              "<th class=sortingPointer scope='col' data-column=Serial_Number >Serial Number</th>" +
              "<th class=sortingPointer scope='col' data-column=MacAddress >MacAddress</th>" +

              "<th >Detail</th><th >Delete</th></tr>");

            $.each(data, function(index, row) {

              var newRow = "<tr>";
              newRow += "<td><b>" + (row.watchID ? row.watchID : '') + "</b></td>";
              newRow += "<td>" + (row.watchName ? row.watchName : '') + "</td>";
              newRow += "<td>" + (row.status ? row.status : '') + "</td>";
              newRow += "<td>" + (row.modelNumber ? row.modelNumber : '') + "</td>";
              newRow += "<td>" + (row.serialNumber ? row.serialNumber : '') + "</td>";
              newRow += "<td>" + (row.MacAddress ? row.MacAddress : '') + "</td>";
              newRow += "<td><button class='viewDetail' value='" + (row.watchID ? row.watchID : '') + "' style='background-color: #6efd88;background-color: rgb(13, 110, 253); color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Detail</button></td>";
              newRow += "<td><button class='deleteWatch btn btn-danger' data-id='" + (row.watchID ? row.watchID : '') + "' style='background-color: red;background-color: red; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Delete</button></td>";

              newRow += "</tr>";
              $("#formRecord").append(newRow);


            });


            //var formType;
            // 添加click事件监听器
            $(".viewDetail").click(function() {
              var formid = $(this).val();
              formType = formid;
              $("body").addClass("no-scroll");
              $("#" + formid).css('display', 'block');
              var overlay = document.getElementById("overlay");
              overlay.style.display = "block";
              overlay.addEventListener("click", function(event) {
                event.stopPropagation();
              });
            });
            $(".overlay").click(function() {
              $("#" + formType).css('display', 'none');
              $(this).css('display', 'none');
              $("body").removeClass("no-scroll");
            });

            $("#formRecord th").on('click', function() {
              var column = $(this).data("column");
              setCurrentPageIndex(0);
              currentPage = 0;
              console.log(getCurrentPageIndex());
              // 使用 AJAX 發送資料到 PHP 檔案
              $.ajax({
                url: 'function/handleWatchSorting.php',
                method: 'POST',
                data: {
                  columnData: column
                }, // 將資料作為物件傳遞
                success: function(response) {
                  console.log('Data sent successfully.');
                  // 此處可以處理從 PHP 回傳的任何回應
                  //console.log('Response from PHP:', response);
                  //console.log(pageIndexforSorting);
                },
                error: function(xhr, status, error) {
                  console.error('Error sending data:', error);
                }
              });

              handleSearchOrClick($("#search").val(), 0);
              $('#page').html(pageIndexforSorting);

              currentPage = 0;
              $('#pages li').removeClass('active');
              $('#pages li.pageNum').eq(currentPage).addClass('active');
            });
          }


        },
        error: function(xhr, status, error) {
          console.error("Error: " + error);
        }
      });


    }

    function generatePagination(nextIndex, totalPages) {

      var pagesHTML = '<ul class="pagination justify-content-center" id="pages">' +
        '<li class="page-item page-link" id="last">«</li>';

      if (nextIndex < totalPages) {
        for (var i = nextIndex - 2; i < nextIndex + 1; i++) {

          pagesHTML += '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' + i + '">' + (i + 1) + '</li>';

        }
        $('#pages li').removeClass('active');
        $('#pages li.pageNum').eq(2).addClass('active');
      } else {
        for (var i = nextIndex - 3; i < nextIndex; i++) {
          pagesHTML += '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' + i + '">' + (i + 1) + '</li>';

        }
        $('#pages li').removeClass('active');
        $('#pages li.pageNum').eq(3).addClass('active');
      }



      if (nextIndex < totalPages - 1 && totalPages > 3) {
        pagesHTML += '<li class="page-item page-link">...</li>';
        pagesHTML += '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' + (totalPages - 1) + '">' + totalPages + '</li>';
      }


      pagesHTML += '<li class="page-item page-link" id="next" value="' + totalPages + '">»</li>' +
        '</ul>';

      // 將生成的分頁添加到頁面上
      $('#page').html(pagesHTML);

      // 更新選定頁面的樣式

    }
  </script>
  <!-- Content -->
  <main id="main" class="main">
    <div id="loading-overlay" class="loading-overlay">
      <div class="loading-spinner"></div>
    </div>
    <div id="overlay" class="overlay"></div>
    <div class="pagetitle">
      <h1 style="max-width: 1500px;margin: 0 auto;">Watch list</h1>
    </div><!-- End Page Title -->

    <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body" style="background-color: white;">
        <h5 class="card-title">All Watch Record</h5>

        <section class="section dashboard">
          <div class="row">

            <div class="col">
              <div class="row justify-content-end mt-3">

                <div class="col-auto">
                  <button id="scanBtn" class="btn btn-primary">Detect Devices</button>
                  <button id="closeBtn" class="btn btn-secondary " style="display:none;">Stop detect</button>
                </div>
              
              </div>

              <h5 class="mt-4">Detected Devices</h5> <!-- 添加标题 -->
              <ul id="devicesList" class="list-group"></ul>

              <input class="form-control" id="search" type="text" placeholder="Search.."><br>
            </div>

          </div>

          <div class="row">

            <div class="col">
              <div class='table-responsive formList'>
                <table class='table' id="formRecord">

                  <tr>
                    <th class="sortingPointer" data-column="watch_ID" scope='col'>
                      Watch ID</th>
                    <th class="sortingPointer" scope='col' data-column="Watch_Name">Watch Name</th>
                    <th class="sortingPointer" scope='col' data-column="Status">Status</th>
                    <th class="" data-column="Model_Number" scope='col'>Model Number</th>
                    <th class="sortingPointer" scope='col' data-column="Serial_Number">Serial Number</th>
                    <th class="sortingPointer" scope='col' data-column="Mac_Address">Mac Address</th>

                    <th class="sortingPointer" scope='col' data-column="application_status">Detail</th>
                    <th class="sortingPointer" scope='col' data-column="application_status">Delete</th>
                  </tr>
                  <?php
                  $searchKeyword = "";
                  if (isset($_POST["searchText"])) {
                    $searchKeyword = $_POST["searchText"];
                  }

                  $sql = "SELECT * FROM watch  ORDER BY $orderByColumn $orderByDirection";
                  $result = $conn->query($sql);
                  $counter = 0;
                  if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      echo "<tr>";
                      echo "<td style='vertical-align: middle;'><b>" . $row['watchID'] . "</b></td>";


                      echo "<td style='vertical-align: middle;'>" . $row['watchName'] . "</td>";
                      echo "<td style='vertical-align: middle;'>" . $row['status'] . "</td>";
                      echo "<td style='vertical-align: middle;'>" . $row['modelNumber'] . "</td>";
                      echo "<td style='vertical-align: middle;'>" . $row['serialNumber'] . "</td>";
                      echo "<td style='vertical-align: middle;'>" . $row['MacAddress'] . "</td>";
                      echo "<td style='vertical-align: middle;'><button class='viewDetail btn btn-info' value='" . $row['watchID'] . "'>Detail</button></td>";
                      echo "<td style='vertical-align: middle;'><button class='deleteWatch btn btn-danger' data-id='" . $row['watchID'] . "' style='background-color: red;background-color: red; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Delete</button></td>";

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
              $sql = "SELECT COUNT(*) as total FROM watch"; // 获取总记录数
              $result = $conn->query($sql);
              $row = $result->fetch_assoc();
              $totalRecords = $row['total'];

              $recordsPerPage = 10; // 每页显示的记录数
              $totalPages = ceil($totalRecords / $recordsPerPage); // 计算总页数

              // 输出动态生成的页码
              echo '<nav id="page" aria-label="...">
            <ul class="pagination justify-content-center" id="pages">
            <li class="page-item page-link" id="last">«</li>';
              for ($i = 0; $i <  $totalPages ; $i++) {
                if ($i == 0) {
                  echo '<li class="pageNum page-item page-link text-center active" style="width: 50px;" value="' . $i . '">' . $i + 1 . '</li>';
                } else {
                  echo '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' . $i . '">' . $i + 1 . '</li>';
                }
              }
              if ($totalPages > 3) {
                echo '<li class="page-item page-link" >...</li>';
                echo '<li class="pageNum page-item page-link text-center" style="width: 50px;" value="' . ($totalPages - 1) . '">' . $totalPages . '</li>';
              }
              echo '<li class="page-item page-link" id="next" value="' . $totalPages . ' ">»</li>

            </ul>
            </nav>';
              //echo $_SESSION['ApllicationFormSorting'][0];
              ?>
            </div>

        </section>

      </div>

    </div>
  </main>
  <!-- End Content -->

  <!--Form -->
  <?php
  $sql = "SELECT * FROM watch";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {


      echo '<div id="' . $row['watchID'] . '" class="popup justify-content-center">';
      echo '    <span class="close-addFoodbtn" data-param1="' . $row['watchID'] . '">&times;</span>';

  ?>
      <form name="WatchManagement" action="function/updateWatchForm.php" method="POST" class="g-3 needs-validation row" novalidate>
        <h5 class="card-title text-center fs-4">Watch Details</h5>
        <h5 class="card-title text-center fs-4">
          <?php echo $row['watchID']; ?>
        </h5>
        <div class="col-12"> <label for="Watch_Name">Watch Name</label>
          <input type="text" class="form-control" name="Watch_Name" id="Watch_Name" placeholder="" value="<?php echo $row['watchName']; ?>" required>
          <div class="invalid-feedback">Mo;
            請輸入手錶名字
          </div>
        </div>

        <div class="col-12 form-group">
          <label for="Model_Number" class="form-label">Model Number Number</label>
          <input type="text" class="form-control" name="Model_Number" id="Model_Number " value="<?php echo $row['modelNumber']; ?>" placeholder="" required>
          <div class="invalid-feedback">
            請輸入手錶型號
          </div>
        </div>
        <div class="col-12 form-group">
          <label for="Serial_Number">Serial Number</label>
          <input type="text" class="form-control" name="Serial_Number" id="Serial_Number" placeholder="" value="<?php echo $row['serialNumber']; ?>" required>
          <div class="invalid-feedback">
            請輸入序列號
          </div>
        </div>
        <div class="col-12 form-group">
          <label for="MacAddress">MacAddress</label>
          <input type="text" class="form-control" name="MacAddress" id="MacAddress" placeholder="" value="<?php echo $row['MacAddress']; ?>" readonly>
          <div class="invalid-feedback">
            請輸入MAC位址
          </div>
        </div>

        <input type="hidden" name="form" value="teacher_application" />
        <input type="hidden" name="watchId" value="<?php echo $row['watchID']; ?>" />
        <button class="updateForm btn btn-primary col-12 mt-3" type="submit">Update</button>

        </div>
      </form>
      </div>



      <div class="modal fade" id="verticalycentered" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Add New Watch</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="function/addWatch.php" method="POST">
                <div class="modal-body">


                  <input type="hidden" name="addwatch" value="addwatch" />

                  <div class="form-group mb-3">
                    <label>Watch Name</label>
                    <input type="text" class="form-control" id="Watch_Name_i" name="Watch_Name" placeholder="Watch Name" readonly>
                  </div>

                  <div class="form-group mb-3">
                    <label>Model Number</label>
                    <input type="text" class="form-control" id="Model_Number" name="Model_Number" placeholder="ASK-B19" required>
                  </div>

                  <div class="form-group mb-3">
                    <label>Serial Number</label>
                    <input type="text" class="form-control" id="Serial_Number" name="Serial_Number" placeholder="SMBTQ249981321" required>
                  </div>

                  <div class="form-group mb-3">
                    <label>MacAddress</label>
                    <input type="text" class="form-control" id="MacAddress_i" name="MacAddress" placeholder="56:78:...." min="2" max="100" readonly >
                  </div>


                </div>

            </div>
            <div class="modal-footer">
              <button class="btn btn-primary" type="submit">Add New Watch</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
            </form>
          </div>
        </div>
      </div>
      <script>
       
        document.getElementById('scanBtn').addEventListener('click', function() {
          var xhr = new XMLHttpRequest();
          xhr.open('GET', 'call_scan_devices.php', true);
          var list = document.getElementById('devicesList');
          var closeBtn = document.getElementById('closeBtn');
          list.innerHTML = '<li class="list-group-item">Loading...</li>';
          closeBtn.style.display = 'none'; // 隐藏关闭按钮

          xhr.onload = function() {
            console.log("Response:", this.responseText); // 打印原始响应内容

            if (this.status == 200) {
              try {
                var devices = JSON.parse(this.responseText);
                list.innerHTML = ''; // 清空现有的列表项

                // 为每个设备添加一个新列表项和添加按钮
                devices.forEach(function(device) {
                  var item = document.createElement('li');
                  item.className = 'list-group-item d-flex justify-content-between align-items-center';
                  item.innerHTML = `<div><strong>Name:</strong> ${device.name} <br> <strong>MAC:</strong> ${device.mac}</div>`;

                  var addButton = document.createElement('button');
                  addButton.className = 'btn btn-primary btn-sm';
                  addButton.textContent = 'Add new Watch';
                  addButton.onclick = function() {
                    var modal = new bootstrap.Modal(document.getElementById('verticalycentered'));
                    modal.show();
                    // 将设备名称和 MAC 地址填充到输入框
                    document.getElementById('Watch_Name_i').value = device.name;
                    document.getElementById('MacAddress_i').value = device.mac;
                  };

                  item.appendChild(addButton);
                  item.style.minHeight = '80px'; // 设置列表项的最小高度，确保布局的一致性
                  list.appendChild(item);
                });
                closeBtn.style.display = 'inline-block'; // 显示关闭按钮
              } catch (e) {
                console.error("Parsing error:", e);
                list.innerHTML = '<li class="list-group-item">Error parsing device list. Please try again.</li>';
              }
            } else {
              // 处理非 200 状态码的响应
              list.innerHTML = '<li class="list-group-item">Failed to load devices. Please try again.</li>';
            }
          };

          xhr.onerror = function() {
            // 处理请求错误
            list.innerHTML = '<li class="list-group-item">Request failed. Please check your network connection.</li>';
          };

          xhr.send();
        });

        document.getElementById('closeBtn').addEventListener('click', function() {
          document.getElementById('devicesList').innerHTML = ''; // 清空设备列表
          this.style.display = 'none'; // 隐藏关闭按钮
        });
        $(document).ready(function() {
          // 其他已有的 $(document).ready() 内的代码...

          // 解绑并重新绑定点击事件，以防止事件处理器被重复绑定
          $(document).off('click', '.deleteWatch').on('click', '.deleteWatch', function() {
            var watchId = $(this).data('id'); // 获取手表ID
            var row = $(this).closest('tr'); // 获取当前行

            // 只显示一次确认对话框
            if (confirm('Are you sure you want to delete this watch?')) {
              $.ajax({
                url: 'function/delete_Watch.php', // 处理删除逻辑的PHP文件路径
                type: 'POST',
                data: {
                  'watchId': watchId
                },
                success: function(response) {
                  // 根据响应判断是否成功删除
                  if (response == 'success') {
                    row.remove(); // 如果成功，移除行
                    alert('Watch deleted successfully.');
                  } else {
                    alert('Child is assigned with watch, cannot delete');
                  }
                }
              });
            }
          });
        });

        document.getElementById('stopPythonScript').addEventListener('click', function() {
          var xhr = new XMLHttpRequest();
          xhr.open('GET', 'function/stopPythonScript.php', true); // Modify this URL to your actual PHP script path that will handle stopping Python script

          xhr.onload = function() {
            if (xhr.status === 200) {
              // Handle a successful response from the server
              console.log('Python script stopped successfully.');
              alert('Connection has been successfully stopped.');
            } else {
              // Handle errors if the server response was not ok
              console.error('Failed to stop the Python script: ' + xhr.status);
            }
          };

          xhr.onerror = function() {
            // Handle network errors
            console.error('Network error trying to send request.');
          };

          xhr.send();
        });

      </script>

  <?php
    }
  }

  ?>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <?php
  include "non-function/library_js.php";
  ?>


</body>

</html>
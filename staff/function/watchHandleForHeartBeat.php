<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<body>
    <?php
    $macAddresses = array(); //
    $sql = "SELECT * FROM watchchildren";
    $result = $conn->query($sql);
    $counter = 0;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            $watchsql = "SELECT * FROM watch WHERE watchID = '" . $row['watchID'] . "'";
            $watchresult = $conn->query($watchsql);
            if ($watchresult && $watchresult->num_rows > 0) {
                $watchName = $watchresult->fetch_assoc();
                if (isset($watchName['MacAddress'])) {
                    $macAddresses[] = $watchName['MacAddress']; //MacAddress 
                }
            }
        }
    }
    ?>

    <!-- 显示心率数据的文本框 -->

    <input type="hidden" id="macArray" value="<?php echo htmlspecialchars(json_encode($macAddresses)); ?>">

    <script>
        $(document).ready(function () {
            $('.heartBeatText').on('change', function () {
                var id = $(this).attr('id');
                var value = parseFloat($(this).val());
                var min = parseFloat($(this).attr('min'));
                var max = parseFloat($(this).attr('max'));

                var watchChildrenId = $(this).data('watch-id');
                var message = "accident";
                if (value > max) {
                    message = "The heart rate is too hight, it is " + value;
                    //console.log(watchChildrenId + '输入框的 id: ' + id + ', 值: ' + value + " " + message);
                } else if (value < min) {
                    message = "The heart rate is too low, it is " + value;
                    //console.log(watchChildrenId + '输入框的 id: ' + id + ', 值: ' + value + " " + message);
                }

                if (value > max || value < min) {
                    $.ajax({
                        type: "POST",
                        url: "function/handleHeartBeatIrregular.php",
                        data: {
                            watchChildrenId: watchChildrenId,
                            message: message
                        },
                        success: function (response) {
                            //console.log("成功发送数据到 PHP 文件");
                            //console.log("PHP 文件返回的响应：" + response);
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            //console.error("发送数据到 PHP 文件失败：" + errorThrown);
                        }
                    });

                    getAccidentChildren();
                }


            });
        });

        // 发送 GET 请求并获取心率数据
        function fetchHeartRate() {
            const macArrayInput = document.getElementById('macArray');
            const macAddresses = JSON.parse(macArrayInput.value);

            macAddresses.forEach(mac => {
                const url = `http://127.0.0.1:5000/api/get_heart_rate/${mac}`;

                fetch(url)
                    .then(response => {
                        if (!response.ok) {
                            //throw new Error(`Failed to fetch heart rate data for ${mac}.`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data && data.heart_rate) {

                            const macAddress = data.mac_address;
                            var inputElement = document.getElementById("H" + macAddress);

                            const heartRate = Number(data.heart_rate);
                            if (typeof data.heart_rate === 'number') {
                                inputElement.value = `${heartRate}`;
                                inputElement.dispatchEvent(new Event('change'));
                            }

                            $.ajax({
                                type: "POST",
                                url: "function/handleUpdateHeartBeatInRealTime.php",
                                data: {
                                    macAdd: macAddress,
                                    heartBeat: data.heart_rate
                                },
                                success: function (response) {
                                    //console.log("成功发送数据到 PHP 文件");
                                    //console.log("PHP 文件返回的响应：" + response);
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    //console.error("发送数据到 PHP 文件失败：" + errorThrown);
                                }
                            });
                        } else {
                            //console.log(`无法获取设备 ${mac} 的心率数据`);
                        }
                    })
                    .catch(error => {
                        //console.error(error.message);
                    });
            });
        }

        setInterval(fetchHeartRate, 1000);


        function getAccidentChildren() {
            $.ajax({
                type: "POST",
                url: "function/getAccidentChildren.php",
                success: function (data) {
                    console.log("get data:", data);
                    var showHeartBeatAccidentInput = document.getElementById("showHeartBeatAccident");
                    var mainElement = document.getElementById("heatBeatAccidentBlock");

                    if (showHeartBeatAccidentInput && mainElement) {
                        if (data.length > 0) {
                            mainElement.style.display = "block";
                        } else {
                            mainElement.style.display = "none";
                        }
                    }


                    $('#heartBeatAccidentTable tbody').empty();
                    $.each(data, function (index, row) {
                        var emailFormID = "#Email" + row.watchChildrenID;


                        var html = "<tr>";
                        html += "<td><b>" + row.watchName + "</b></td>";
                        html += "<td><b>" + (row.lastName + row.firstName) + "</b></td>";
                        html += "<td><b>" + row.contact_phone + "</b></td>";
                        html += "<td><b>" + row.lowestHeartBeat + " - " + row.highestHeartBeat +
                            "</b></td>";
                        html += "<td><b>" + row.heartBeatAccidentTime + "</b></td>";
                        html += "<td><b>" + row.accidentMessage + " in " + row.locationName +
                            "</b></td>";

                        html += "<td>";
                        html += "<form id='handle" + row.watchChildrenID +
                            "' method='post' action='function/handleHandleHeartBeatSafe.php'>";
                        html += "<input type='hidden' name='watchChildrenIDForHandle' value='" + row
                            .watchChildrenID + "'/>";
                        html += "</form>";
                        html += "<button type='button' onclick=\"submitForm('" + row.watchChildrenID +
                            "', '" + row.lastName + row.firstName +
                            "')\" class='btn btn-primary' >Handled</button>";
                        html += "</td>";
                        html += "<td><button type='button' class='btn btn-primary' data-bs-toggle='modal' data-bs-target='" + emailFormID + "'>Email</button></td>";

                        html += "</tr>";

                        $('#heartBeatAccidentTable tbody').append(html);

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
        $(document).ready(function () {
            $("#searchForAccidentChild").on("input", function () {
                var inputValue = $(this).val();  // Get the value of the input field

                // Define the data to send
                var dataToSend = {
                    keyword: inputValue
                };

                // Execute AJAX POST request
                $.ajax({
                    type: "POST",
                    url: "function/getAccidentChildrenForChildren.php",
                    data: dataToSend,  // Data sent to the server
                    success: function (data) {
                        console.log("get data:", data);
                        var showHeartBeatAccidentInput = document.getElementById("showHeartBeatAccident");
                        var mainElement = document.getElementById("heatBeatAccidentBlock");

                        // Toggle the display based on data length
                        if (showHeartBeatAccidentInput && mainElement) {
                            mainElement.style.display = data.length > 0 ? "block" : "none";
                        }

                        // Clear and repopulate the table body
                        $('#heartBeatAccidentTable tbody').empty();
                        $.each(data, function (index, row) {
                            var emailFormID = "#Email" + row.watchChildrenID;
    
                            var html = "<tr>";
                            html += "<td><b>" + row.watchName + "</b></td>";
                            html += "<td><b>" + (row.lastName + row.firstName) + "</b></td>";
                            html += "<td><b>" + row.contact_phone + "</b></td>";
                            html += "<td><b>" + row.lowestHeartBeat + " - " + row.highestHeartBeat + "</b></td>";
                            html += "<td><b>" + row.heartBeatAccidentTime + "</b></td>";
                            html += "<td><b>" + row.accidentMessage + " in " + row.locationName + "</b></td>";
    
                            html += "<td>";
                            html += "<form id='handle" + row.watchChildrenID + "' method='post' action='function/handleHandleHeartBeatSafe.php'>";
                            html += "<input type='hidden' name='watchChildrenIDForHandle' value='" + row.watchChildrenID + "'/>";
                            html += "</form>";
                            html += "<button type='button' onclick=\"submitForm('" + row.watchChildrenID + "', '" + row.lastName + row.firstName + "')\" class='btn btn-primary'>Handled</button>";
                            html += "</td>";
                            html += "<td><button type='button' class='btn btn-primary' data-bs-toggle='modal' data-bs-target='" + emailFormID + "'>Email</button></td>";
    
                            html += "</tr>";
    
                            $('#heartBeatAccidentTable tbody').append(html);
                        });
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.error("Fail" + errorThrown);
                    }
                });
            });

        });








        document.addEventListener("DOMContentLoaded", function () {
            var showHeartBeatAccidentInput = document.getElementById("showHeartBeatAccident");
            var mainElement = document.getElementById("heatBeatAccidentBlock");

            if (showHeartBeatAccidentInput && mainElement) {
                if (parseInt(showHeartBeatAccidentInput.value) > 0) {
                    mainElement.style.display = "block";
                } else {
                    mainElement.style.display = "none";
                }
            }

        });

        function submitForm(handle, name) {
            let formattedId = handle;

            var name = name

            sentence = "Are you sure the child " + name + " stays safe?";

            console.log(handle);
            if (confirm(sentence)) {
                document.getElementById('handle' + handle).submit();

            }
        }

        function saveScrollPosition() {
            localStorage.setItem('scrollPosition', window.scrollY);
        }

        // Function to restore scroll position from local storage
        function restoreScrollPosition() {
            const scrollPosition = localStorage.getItem('scrollPosition');
            if (scrollPosition !== null) {
                window.scrollTo(0, parseInt(scrollPosition));
            }
        }

        function playAlertSound() {
            var context = new (window.AudioContext || window.webkitAudioContext)();
            var oscillator = context.createOscillator();
            var contextGain = context.createGain();

            oscillator.connect(contextGain);
            contextGain.connect(context.destination);

            oscillator.type = "square";
            oscillator.frequency.value = 1000;

            oscillator.start();
            contextGain.gain.exponentialRampToValueAtTime(0.00001, context.currentTime + 1); // 1秒后声音淡出

            setTimeout(function () {
                oscillator.stop();
            }, 1500);
        }

        // Save scroll position when user leaves the page
        window.addEventListener('beforeunload', saveScrollPosition);

        // Restore scroll position when the page is loaded
        window.addEventListener('load', restoreScrollPosition);


    </script>
    <div id="heatBeatAccidentBlock">
        <main id="main" class="main">
            <div id="loading-overlay" class="loading-overlay">
                <div class="loading-spinner"></div>
            </div>
            <div class="pagetitle">
                <h1 style="max-width: 1500px;margin: 0 auto;">Heart Beat Accident</h1>
            </div><!-- End Page Title -->
            <button id="alertButton" onclick="playAlertSound()" style="display: none;">Play Sound</button>

            <div id="overlay" class="overlay"></div>


            <div class="card table-responsive" style="max-width: 1500px;margin: 0 auto;">
                <div class="card-body" style="background-color:  #ffc0cb;">
                    <br>



                    <?php
                    $sql = "SELECT *
                   FROM watchchildren
                   INNER JOIN watch ON watchchildren.watchID = watch.watchID
                   INNER JOIN children ON watchchildren.childrenID = children.id
                   WHERE accidentMessage IS NOT NULL
                   ORDER BY heartBeatAccidentTime ASC";


                    $result = mysqli_query($conn, $sql);
                    if ($result) {

                        echo "<input type=hidden id=showHeartBeatAccident value=" . mysqli_num_rows($result) . ">";

                    }

                    ?>
                    <div class="col">
                        <input class="form-control" id="searchForAccidentChild" type="text" placeholder="Search..."><br>
                    </div>
                    <table id="heartBeatAccidentTable" class='table'>
                        <thead>
                            <tr>
                                <th>Watch ID</th>
                                <th>Children Name</th>
                                <th>Parent Contact</th>
                                <th>Lowest - Highest Heart Beat</th>
                                <th>Accident Time</th>
                                <th>Detail</th>
                                <th>Handled</th>
                                <th>Email</t>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                                $emialFormID = '#Email' . $row['watchChildrenID'];
                                echo "<tr>";
                                echo "<td><b>" . $row['watchName'] . "</b></td>";
                                echo "<td><b>" . ($row['lastName'] . $row['firstName']) . "</b></td>";
                                echo "<td><b>" . $row['contact_phone'] . "</b></td>";
                                echo "<td><b>" . $row['lowestHeartBeat'] . " - " . $row['highestHeartBeat'] . "</b></td>";
                                echo "<td><b>" . $row['heartBeatAccidentTime'] . "</b></td>";
                                echo "<td><b>" . $row['accidentMessage'] . " in " . $row['locationName'] . "</b></td>";
                                echo "<td>
                                    <form id='handle" . $row['watchChildrenID'] . "' method='post' action='function/handleHandleHeartBeatSafe.php'>
                                        <input type='hidden' name='watchChildrenIDForHandle' value='" . $row['watchChildrenID'] . "'/>
                                    </form>
                                    <button type='button' onclick=\"submitForm('" . $row['watchChildrenID'] . "', '" . $row['lastName'] . $row['firstName'] . "')\" class='btn btn-primary'>Handled</button>
                                </td>";
                                echo "<td><button type='button' class='btn btn-primary' data-bs-toggle='modal' data-bs-target='" . $emialFormID . "'>Email</button></td>";
                                echo "</tr>";

                            }
                            ?>
                        </tbody>
                    </table>





                </div>

            </div>
            <?php
            $sql = "SELECT *
            FROM watchchildren
            INNER JOIN watch ON watchchildren.watchID = watch.watchID
            INNER JOIN children ON watchchildren.childrenID = children.id
            WHERE accidentMessage IS NOT NULL
            ORDER BY heartBeatAccidentTime ASC";


            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $emialFormID = 'Email' . $row['watchChildrenID'];

                echo "<div class='modal fade' id='" . $emialFormID . "' tabindex='-1'>"
                    ?>
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Email Parent:<?php echo $row['email']; ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="function/handleHeartRateIssueEmail.php" method="POST">
                                <div class="modal-body">
                                    <textarea class="form-control"
                                        name="emailMessage">We are Wepark, <?php echo ($row['lastName'] . $row['firstName']); ?> has some health issue. <?php echo $row['accidentMessage'] . "."; ?></textarea>
                                </div>
                                <input type="hidden" name="parentEmail" value="<?php echo $row['email']; ?>">
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="mwcHide" name="mwcHide">
                            <input class="btn btn-primary" type="submit" value="Send">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                        </form>
                    </div>
                </div>
        </div>

        <?php
            }
            ?>



    </main>
    </div>

</body>




</html>
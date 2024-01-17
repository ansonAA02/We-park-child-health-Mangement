<?php
$barLanguageEnglish = array(
    "Dashboard" => "Dashboard",
    "News" => "News",
    "Booking" => "Booking",
    "BookingRecord" => "Booking Record",
    "Rating" => "Rating",
    "MyForm" => "Training & Communication"
);

$barLanguageChinese = array(

    "Dashboard" => "儀表板",
    "News" => "消息",
    "Booking" => "預約",
    "BookingRecord" => "預約記錄",
    "Rating" => "評分",
    "MyForm" => "培訓及交流申請"
);

if (!isset($_SESSION['Language'])) {
    $_SESSION['Language'] = "English";
}
$pageLanguage = $barLanguageEnglish;
if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
    $pageLanguage = $barLanguageEnglish;
} 
if (isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
    $pageLanguage = $barLanguageChinese;
}
print_r("<script>console.log('" . $_SESSION['Language']. "')</script>");

echo '
    <!--Sidebar-->
    <aside id="sidebar" class="sidebar">
    
        <ul class="sidebar-nav" id="sidebar-nav">
    
            <li class="nav-item">';
if ($_SERVER['SCRIPT_NAME'] == '/FYP-WePark/index.php') {
    echo ' <a class="nav-link" href="index.php">';
} else {
    echo '<a class="nav-link collapsed" href="index.php">';
}
echo "<i class='bi bi-grid'></i>
                    <span>$pageLanguage[Dashboard]</span>
                </a>
            </li>
    
            <li class=nav-item>";
if ($_SERVER['SCRIPT_NAME'] == '/FYP-WePark/article.php') {
    echo '   <a class="nav-link" href="article.php">';
} else {
    echo '  <a class="nav-link collapsed" href="article.php">';
}
echo "<i class='bi bi-newspaper'></i>
                    <span>$pageLanguage[News]</span>
                </a>
            </li>
    
            <li class='nav-item'>";
if ($_SERVER['SCRIPT_NAME'] == '/FYP-WePark/booking.php') {
    echo '<a class="nav-link" href="booking.php">';
} else {
    echo '<a class="nav-link collapsed" href="booking.php">';
}
echo "<i class='bi bi-calendar-event'></i>
                    <span>$pageLanguage[Booking]</span>
                </a>
            </li>
    
            <li class='nav-item'>";
if ($_SERVER['SCRIPT_NAME'] == '/FYP-WePark/bookingRecord.php') {
    echo '<a class="nav-link" href="bookingRecord.php">';
} else {
    echo '<a class="nav-link collapsed" href="bookingRecord.php">';
}
echo "<i class='bi bi-bookmark-check'></i>
                    <span>$pageLanguage[BookingRecord]</span>
                </a>
            </li>
    
            <li class='nav-item'>";
if ($_SERVER['SCRIPT_NAME'] == '/FYP-WePark/rating.php') {
    echo '<a class="nav-link" href="rating.php">';
} else {
    echo '<a class="nav-link collapsed" href="rating.php">';
}
echo "<i class='bi bi-star'></i>
                    <span>$pageLanguage[Rating]</span>
                </a>
            </li>

            <li class='nav-item'>";


if ($_SERVER['SCRIPT_NAME'] == '/FYP-WePark/viewAlltheForm.php') {
    echo '<a class="nav-link" href="rating.php">';
} else {
    echo '<a class="nav-link collapsed" href="viewAlltheForm.php">';
}
echo "<i class='bi bi-table'></i>
                    <span>$pageLanguage[MyForm]</span>
                </a>
            </li>
    
        </ul>
    
    </aside>
    <!-- End Sidebar-->
    ";

?>
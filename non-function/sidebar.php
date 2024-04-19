<?php
    echo '
    <!--Sidebar-->
    <aside id="sidebar" class="sidebar">
    
        <ul class="sidebar-nav" id="sidebar-nav">
    
            <li class="nav-item">'; 
            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/index.php'){
                echo ' <a class="nav-link" href="index.php">';
               }else{
                echo '<a class="nav-link collapsed" href="index.php">';
               }
                    echo'<i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
    
            <li class="nav-item">';
            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/article.php'){
                echo '   <a class="nav-link" href="article.php">';
               }else{
                echo '  <a class="nav-link collapsed" href="article.php">';
               }
                    echo '<i class="bi bi-newspaper"></i>
                    <span>News</span>
                </a>
            </li>
    
            <li class="nav-item">';
            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/booking.php'){
                echo '<a class="nav-link" href="booking.php">';
               }else{
                echo '<a class="nav-link collapsed" href="booking.php">';
               }
                    echo'<i class="bi bi-calendar-event"></i>
                    <span>Booking</span>
                </a>
            </li>
    
            <li class="nav-item">';
            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/bookingRecord.php'){
                echo '<a class="nav-link" href="bookingRecord.php">';
               }else{
                echo '<a class="nav-link collapsed" href="bookingRecord.php">';
               }
                 echo'<i class="bi bi-bookmark-check"></i>
                    <span>Booking Record</span>
                </a>
            </li>
    
            <li class="nav-item">';
            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/rating.php'){
                echo '<a class="nav-link" href="rating.php">';
               }else{
                echo '<a class="nav-link collapsed" href="rating.php">';
               }
                  echo'<i class="bi bi-star"></i>
                    <span>Rating</span>
                </a>
            </li>
            <li class="nav-item">';
            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/watchWithMyChildren.php'){
                echo '<a class="nav-link" href="watchWithMyChildren.php">';
               }else{
                echo '<a class="nav-link collapsed" href="watchWithMyChildren.php">';
               }
                  echo'<i class="bi bi-emoji-laughing"></i>
                    <span>Children In Park</span>
                </a>
            </li>
    
        </ul>
    
    </aside>
    <!-- End Sidebar-->
    ';

?>

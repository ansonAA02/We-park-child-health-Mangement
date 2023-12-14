<style>
  .pen-logo::before {
  content: '';
  position: absolute;
  top: 0;
  left: 100px;
  border-top: 10px solid transparent; /* 筆尖的上部分 */
  border-bottom: 10px solid transparent; /* 筆尖的下部分 */
  border-right: 20px solid #333; /* 筆尖的顏色和寬度 */
}
</style>
<?php
    echo '
    <!--Sidebar-->
    <aside id="sidebar" class="sidebar">
    
        <ul class="sidebar-nav" id="sidebar-nav">
    
            <li class="nav-item">';
            
            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/report.php'){
                echo ' <a class="nav-link" href="report.php">';
               }else{
                echo '<a class="nav-link collapsed" href="report.php">';
               }
                    echo'<i class="bi-graph-up-arrow"></i>
                    <span>Report</span>
                </a>
            </li>
    
            <li class="nav-item">';

            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/news.php'){
                echo '   <a class="nav-link" href="news.php">';
               }else{
                echo '  <a class="nav-link collapsed" href="news.php">';
               }

                    echo '<i class="bi bi-newspaper"></i>
                    <span>News</span>
                </a>
            </li>
    
            <li class="nav-item">';

            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/booking.php'){
                echo '<a class="nav-link" href="booking.php">';
               }else{
                echo '<a class="nav-link collapsed" href="booking.php">';
               }

                    echo'<i class="bi bi-calendar-event"></i>
                    <span>Booking</span>
                </a>
            </li>
    
            <li class="nav-item">';

            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/bookingRecord.php'){
                echo '<a class="nav-link" href="bookingRecord.php">';
               }else{
                echo '<a class="nav-link collapsed" href="bookingRecord.php">';
               }

                 echo'<i class="bi bi-bookmark-check"></i>
                    <span>Booking Record</span>
                </a>
            </li>

            
            <li class="nav-item">';

            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/map.php'){
                echo '<a class="nav-link" href="map.php">';
               }else{
                echo '<a class="nav-link collapsed" href="map.php">';
               }

                 echo'<i class="bi bi-geo-alt"></i>
                    <span>Map</span>
                </a>
            </li>
    
    
            <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">     
              <i class="bi bi-person-fill-gear"></i><span>Management</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="icons-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
              <li>';

              if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/staffManagement.php'){
                echo '<a href="staffManagement.php" class="active">';
               }else{
                echo '<a href="staffManagement.php">';
               }

               echo' <i class="bi bi-circle"></i><span>Staff Management</span>
                </a>
              </li>
              <li>';

              if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/userManagement.php'){
                echo ' <a href="userManagement.php" class="active">';
               }else{
                echo '<a href="userManagement.php">';
               }

              echo' <i class="bi bi-circle"></i><span>User Management</span>
                </a>
              </li>
              <li>';

              if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/organizationManagement.php'){
                echo '<a href="organizationManagement.php" class="active">';
               }else{
                echo '<a href="organizationManagement.php" >';
               }

              echo '<i class="bi bi-circle"></i><span>Organization Management</span>
              </a>
            </li>

            <!--new-->
            </ul>
            <li class="nav-item">';
            
            if($_SERVER['SCRIPT_NAME']=='/FYP-WePark/staff/viewAlltheForm.php'){
                echo ' <a class="nav-link" href="viewAlltheForm.php">';
               }else{
                echo '<a class="nav-link collapsed" href="viewAlltheForm.php">';
               }
                    echo'<i class="bi bi-table"></i>
                    <span>Application Form</span>
                </a>
            </li>
          </li><!-- End Icons Nav -->
        </ul>
    
    </aside>
    <!-- End Sidebar-->
    <script>
      var path = window.location.pathname;
      var page = path.split("/").pop();
      if(page == "staffManagement.php" || page == "userManagement.php" || page == "organizationManagement.php" ){
        $("#icons-nav").addClass("show");
      }    
    </script>
    ';
?>
<style>
    /* For screens with a maximum width of 1599px */
    @media only screen and (max-width: 1040px) {
      li {
        width: 100%;
      }
    }

    /* For screens with a minimum width of 1600px */
    @media only screen and (min-width: 1041px) {
      li {
        width: auto;
      }
    }
  </style>

<?php
  $email = $_SESSION['email'];
  $sql ="SELECT iconPath FROM `user` WHERE email='$email' ";
  $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
  while ($rc = mysqli_fetch_assoc($rs)) {
    $path = $rc['iconPath']==null?"./assets/img/icon.png":$rc['iconPath'];
  }
    echo '
    
    <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">  
    <i class="bi bi-list toggle-sidebar-btn"></i>
      <a href="report.php" class="logo d-flex align-items-center" style="text-decoration: none">
        <img src="../assets/img/logo.svg" alt="" height="40" width="40">
        <span class="d-none d-lg-block">WePark</span>
      </a>
    
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
      
        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <!--<img src="../assets/img/account2.jpg" alt="Profile" class="rounded-circle">-->
            <img src="'.$path.'" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">';
            echo $_SESSION['name'];
            echo '</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
            ';
            echo "<h6>" . $_SESSION['name'] . "</h6>";
            echo"<span>"
            . $_SESSION['type'] .
            "</span>";
            echo'</li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
            <a class="dropdown-item d-flex align-items-center" href="profile.php">
            <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="#" data-bs-toggle="modal" data-bs-target="#modalDialogScrollable">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="function/logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
                
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->
 
    ';

//Need Help Button
echo '
    <div class="modal fade" id="modalDialogScrollable" tabindex="-1" aria-hidden="true" style="dispageBookinglay: none;">
    <div class="modal-dialog modal-dialog-scrollable" style="min-width: 80%;">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">User guide</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div></br>
          
        <!-- Default Tabs -->
        <ul class="nav nav-tabs d-flex" id="myTab" role="tablist">

          <li class="nav-item flex-fill" role="presentation">
            <button class="nav-link w-100 active" id="new-tab" data-bs-toggle="tab" data-bs-target="#new" type="button" role="tab" aria-controls="new" aria-selected="true">New & Acticle</button>
          </li>

          <li class="nav-item flex-fill" role="presentation">
            <button class="nav-link w-100" id="timeslot-tab" data-bs-toggle="tab" data-bs-target="#timeslot" type="button" role="tab" aria-controls="timeslot" aria-selected="false" tabindex="-1">timeslot</button>
          </li>

          <li class="nav-item flex-fill" role="presentation">
            <button class="nav-link w-100" id="manageBooking-tab" data-bs-toggle="tab" data-bs-target="#manageBooking" type="button" role="tab" aria-controls="manageBooking" aria-selected="false" tabindex="-1">Manage Booking</button>
          </li>

          <li class="nav-item flex-fill" role="presentation">
          <button class="nav-link w-100" id="management-tab" data-bs-toggle="tab" data-bs-target="#management" type="button" role="tab" aria-controls="management" aria-selected="false" tabindex="-1">Account Management</button>
        </li>

        </ul>
        
        <div class="modal-body">
        <div class="tab-content pt-2" id="myTabContent">

          <div class="tab-pane fade active show" id="new" role="tabpanel" aria-labelledby="new-tab">
          <img src="../assets/img/new1.png" alt="" style="width: 100%;"/>
          <img src="../assets/img/new2.png" alt="" style="width: 100%;"/>
          </div>

          <div class="tab-pane fade" id="timeslot" role="tabpanel" aria-labelledby="timeslot-tab">
          <img src="../assets/img/timeslot1.png" alt="" style="width: 100%;"/>
          <img src="../assets/img/timeslot2.png" alt="" style="width: 100%;"/>
          <img src="../assets/img/timeslot3.png" alt="" style="width: 100%;"/>
          </div>

          <div class="tab-pane fade" id="manageBooking" role="tabpanel" aria-labelledby="manageBooking-tab">
          <img src="../assets/img/manageBooking1.png" alt="" style="width: 100%;"/>
          <img src="../assets/img/manageBooking2.png" alt="" style="width: 100%;"/>
          </div>

          <div class="tab-pane fade" id="management" role="tabpanel" aria-labelledby="management-tab">
          <img src="../assets/img/modifyStaff.png" alt="" style="width: 100%;"/>
          <img src="../assets/img/addStaff.png" alt="" style="width: 100%;"/>
          </div>

        </div><!-- End Default Tabs -->
     
          </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  ';
    //End Need Help Button

?>


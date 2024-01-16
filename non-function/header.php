<style>
	.barStyle {
		background-color: #81C443;
		margin: 10px;
		border-radius: 10px;
		width: 150px;
		text-align: center;
	}

	.language{
		cursor: pointer;
	}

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
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script>
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
  }
</script>
<script>
$(document).ready(function() {
$('.language').on('click', function() {
    var selectedLanguage = $(this).data('lang');
    
    $('#'+selectedLanguage).submit();
  });
});
</script>

<?php
echo '
		<header id="header" class="header fixed-top d-flex align-items-center">
	
		<div class="d-flex align-items-center justify-content-between">
		<i class="bi bi-list toggle-sidebar-btn"></i>
		  <a href="index.php" class="logo d-flex align-items-center" style="text-decoration: none">
			<img src="assets/img/logo.svg" alt="" height="40" width="40">
			<span class="d-none d-lg-block">WePark</span>
		  </a>  
		</div><!-- End Logo -->
		<!-- NEW -->
          <ul style="display:flex; list-style:none; margin: 10px;">
            <li id="bar" class="barStyle" style="background-color: #00BBFF;"><a href="childrens_experience_form.html" style="color: white;">兒童體驗</a></li>
            <li id="bar" class="barStyle"><a href="teacher_training_form.html" style="color: white;">老師培訓</a> </li>
            <li id="bar" class="barStyle"><a href="parent_training_form.html" style="color: white;">家長培訓</a></li>
            <li id="bar" class="barStyle"><a href="communication_application_form.html" style="color:white;">本地社區及海外交流</a></li>
            <!-- 添加其他导航链接 -->
          </ul>  
    <!-- NEW --> ';

				echo "<div style=display:flex;>
				<div><form id=chinese  action='function/handleLanguageSession.php' method=post>
				<input type=hidden name=language value=Chinese>
				<span class=language data-lang=chinese>中</span>
				<span></form>  |</div> 
				<div><form id=english  action='function/handleLanguageSession.php' method=post>
				<input type=hidden name=language value=English>
				<span class=language data-lang=english>English</span>
				<span></form></div>
				</div>";

				
if (isset($_SESSION['email'])) {

	$email = $_SESSION['email'];
	$sql = "SELECT type,iconPath FROM `user` WHERE email='$email' ";
	$rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
	while ($rc = mysqli_fetch_assoc($rs)) {
		$path = $rc['iconPath'] == null ? "./assets/img/icon.png" : $rc['iconPath'];
		$type = $rc['type'];
	}
	if ($_SESSION['email'] != "") {
		echo ' <nav class="header-nav ms-auto">
				<ul class="d-flex align-items-center">
				
				  <li class="nav-item dropdown pe-3">
		  
					<a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
					
					  <img src="' . $path . '" alt="Profile" class="rounded-circle" height="37px" width="37px" >
					  <span class="d-none d-md-block dropdown-toggle ps-2">';
		echo $_SESSION['name'];
		echo '</span>
					</a><!-- End Profile Iamge Icon -->
		  
					<ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
					  <li class="dropdown-header">
					  ';
		echo "<h6>" . $_SESSION['name'] . "</h6>";
		echo "<span>"
			. $_SESSION['type'] .
			"</span>";
		echo '</li>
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
			  </nav>';
	} else {
		echo ' <nav class="header-nav ms-auto">
				<ul class="d-flex align-items-center">
				  <li class="nav-item dropdown pe-3">
					<a class="btn" href="login.php">Login</a>
				  </li>
				</ul>
			  </nav>';
	}
} else {
	echo ' <nav class="header-nav ms-auto">
		  <ul class="d-flex align-items-center">
			<li class="nav-item dropdown pe-3">
			  <a class="btn" href="login.php">Login</a>
			</li>
		  </ul>
		</nav>';
}

echo '</header>';

//Need Help Button
echo '<div class="modal fade" id="modalDialogScrollable" tabindex="-1" aria-hidden="true" style="display: none;">
			<div class="modal-dialog modal-dialog-scrollable" style="min-width: 80%;">
			  <div class="modal-content">
				<div class="modal-header">
				  <h5 class="modal-title">User guide</h5>
				  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div></br>
				
					<!-- Default Tabs -->
					<ul class="nav nav-tabs d-flex" id="myTab" role="tablist">
					<li class="nav-item flex-fill" role="presentation">
						<button class="nav-link w-100 active" id="booking-tab" data-bs-toggle="tab" data-bs-target="#booking" type="button" role="tab" aria-controls="booking" aria-selected="true">Booking</button>
					</li>
					<li class="nav-item flex-fill" role="presentation">
						<button class="nav-link w-100" id="checkRecord-tab" data-bs-toggle="tab" data-bs-target="#checkRecord" type="button" role="tab" aria-controls="checkRecord" aria-selected="false" tabindex="-1">Check Booking Record & Payment</button>
					</li>
					<li class="nav-item flex-fill" role="presentation">
						<button class="nav-link w-100" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false" tabindex="-1">Modify Profile</button>
					</li>
					<li class="nav-item flex-fill" role="presentation">
					<button class="nav-link w-100" id="comment-tab" data-bs-toggle="tab" data-bs-target="#comment" type="button" role="tab" aria-controls="comment" aria-selected="false" tabindex="-1">Comment & Rating</button>
					</li>
					';

if ($type == "public_user") {
	echo
		' <li class="nav-item flex-fill" role="presentation">
											<button class="nav-link w-100" id="addchild-tab" data-bs-toggle="tab" data-bs-target="#addchild" type="button" role="tab" aria-controls="addchild" aria-selected="false" tabindex="-1">Add child</button>
											</li>
											';
}
echo '
						</ul>	
				<div class="modal-body">

				<div class="tab-content pt-2" id="myTabContent">
				<div class="tab-pane fade active show" id="booking" role="tabpanel" aria-labelledby="booking-tab" >';

if ($type == "public_user") {
	echo
		'<img src="assets/img/public_user_booking1.png" alt="" style="width: 100%;"/>
						<img src="assets/img/public_user_booking2.png" alt="" style="width: 100%;"/>
						<img src="assets/img/public_user_booking3.png" alt="" style="width: 100%;"/>
						';
} else if ($type == "organization") {
	echo
		'<img src="assets/img/organization_booking1.png" alt="" style="width: 100%;"/>
						<img src="assets/img/organization_booking2.png" alt="" style="width: 100%;"/>
						';
}

echo ' </div> 
					<div class="tab-content pt-2" id="myTabContent">
					  <div class="tab-pane fade" id="checkRecord" role="tabpanel" aria-labelledby="checkRecord-tab">
					  <div class="accordion" id="accordionExample">
					  <div class="accordion-item">
						  <h2 class="accordion-header" id="headingOne">
							  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
								  Check Booking Record
							  </button>
						  </h2>
						  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample" style="">
							  <div class="accordion-body">
								  <img src="assets/img/bookingRecord1.png" alt="" style="width: 100%;" />
								  <img src="assets/img/bookingRecord2.png" alt="" style="width: 100%;" />
							  </div>
						  </div>
					  </div>
				  
					  <div class="accordion-item">
						  <h2 class="accordion-header" id="headingTwo">
							  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
								  Payment
							  </button>
						  </h2>
						  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
							  <div class="accordion-body">
								  <img src="assets/img/payment1.png" alt="" style="width: 100%;" />
								  <img src="assets/img/payment2.png" alt="" style="width: 100%;" />
							  </div>
						  </div>
					  </div>
				  </div>

				  </div>
					  </div>
					  <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
					  <img src="assets/img/profile1.png" alt="" style="width: 100%;"/>
					  <img src="assets/img/profile2.png" alt="" style="width: 100%;"/>
					  </div>
					  <div class="tab-pane fade" id="addchild" role="tabpanel" aria-labelledby="addchild-tab">
					  <img src="assets/img/addchild.png" alt="" style="width: 100%;"/>
					  </div>    
					  <div class="tab-pane fade" id="comment" role="tabpanel" aria-labelledby="comment-tab">
					  	<img src="assets/img/comment1.png" alt="" style="width: 100%;"/>
						  <img src="assets/img/comment2.png" alt="" style="width: 100%;"/>
					  </div>
				  </div>';

echo '</div>	
				<div class="modal-footer">
				  	<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
			  </div>
			</div>
		  </div>';
//End Need Help Button
?>
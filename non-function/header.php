<style>
	.barStyle {
		background-color: #81C443;
		margin: 10px;
		border-radius: 10px;
		text-align: center;
		padding: 10px;
	}

	.language {
		cursor: pointer;
	}

	.mini {
		display: flex;
		list-style: none;
		margin: 10px;
	}

	.oneMenu {
		background-color: #81C443;
		margin: 10px;
		border-radius: 10px;
		text-align: center;
		padding: 10px;
		list-style: none;
		color: white;
		display: none;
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

	@media (max-width: 1500px) {
		.barStyle {}

		.mini {
			display: none;
			list-style: none;

		}

		.oneMenu {

			display: block;

		}


	}
</style>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script>
	function googleTranslateElementInit() {
		new google.translate.TranslateElement({
			pageLanguage2: 'en',
			layout: google.translate.TranslateElement.InlineLayout.SIMPLE
		}, 'google_translate_element');
	}
</script>
<script>
	window.onload = function() {
		var currentURL = window.location.href;
		var urlObject = new URL(currentURL);
		var pathname = urlObject.pathname;
		var fileName = pathname.split('/').pop();
		document.getElementById('changeChinese').value = fileName;
		document.getElementById('changeEnglish').value = fileName;
		console.log('Current file name:', fileName);
	}
	$(document).ready(function() {
		$('.language').on('click', function() {
			var selectedLanguage = $(this).data('lang');

			$('#' + selectedLanguage).submit();
		});
	});
</script>

<?php
$pageEnglish2 = array(
	"My Profile" => "My Profile",
	"Need Help" => "Need Help?",
	"Sign Out" => "Sign Out",
	"public_user" => "public user",

	"Booking" => "Booking",
	"Check Booking Record & Payment" => "Check Booking Record & Payment",
	"Modify Profile" => "Modify Profile",
	"Comment & Rating" => "Comment & Rating",
	"Add child" => "Add child",
	"Close" => "Close",
	"Userguide" => "User guide",
	"Login" => "Login",
	"organization" => "Organization",
	"Check Booking Record" => "Check Booking Record",
	"Payment" => "Payment",

	"Training Application" => "Training Application",

	"Children's experience" => "Children's experience",
	"Teacher Training" => "Teacher Training",
	"Parent Training" => "Parent Training",
	"Local community and overseas exchange" => "Local community and overseas exchange"
);

$pageTraditionalChinese2 = array(
	"My Profile" => "我的個人檔案",
	"Need Help" => "需要幫助",
	"Sign Out" => "登出",
	"public_user" => "公眾用戶",

	"Booking" => "預約",
	"Check Booking Record & Payment" => "查看預訂記錄和支付",
	"Modify Profile" => "修改個人檔案",
	"Comment & Rating" => "評論與評分",
	"Add child" => "新增孩童",
	"Close" => "關閉",
	"Userguide" => "用戶指南",
	"Login" => "登入",
	"organization" => "組織",
	"Check Booking Record" => "查看預約記錄",
	"Payment" => "付款",

	"Training Application" => "訓練申請",


	"Children's experience" => "兒童體驗",
	"Teacher Training" => "老師培訓",
	"Parent Training" => "家長培訓",
	"Local community and overseas exchange" => "本地社區及海外交流"


);

$pageLanguage2 = $pageEnglish2;
if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
	$pageLanguage2 = $pageEnglish2;
} else  if (isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
	$pageLanguage2 = $pageTraditionalChinese2;
}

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
			<ul class="oneMenu">
			<li id="bar">' . $pageLanguage2["Training Application"] . '</li>
			</ul>
          <ul class="mini">
            <li id="bar" class="barStyle" style="background-color: #00BBFF;"><a href="childrenExperience.php" style="color: white;">' . $pageLanguage2["Children's experience"] . '</a></li>
            <li id="bar" class="barStyle"><a href="teacher_training_form.php" style="color: white;">' . $pageLanguage2["Teacher Training"] . '</a> </li>
            <li id="bar" class="barStyle"><a href="parent_training_form.php" style="color: white;">' . $pageLanguage2["Parent Training"] . '</a></li>
            <li id="bar" class="barStyle"><a href="communication_application_form.php" style="color:white;">' . $pageLanguage2["Local community and overseas exchange"] . '</a></li>
            <!-- 添加其他导航链接 -->
          </ul>  
    <!-- NEW --> ';



echo "<div style=display:flex;>
				<div><form id=chinese  action='function/handleLanguageSession.php' method=post>
				<input type=hidden name=language value=Chinese>
				<input type=hidden id=changeChinese name=fileName>
				<span class=language data-lang=chinese>中</span>
				<span></form>  |</div> 
				<div><form id=english  action='function/handleLanguageSession.php' method=post>
				<input type=hidden name=language value=English>
				<input type=hidden id=changeEnglish name=fileName>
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
			. $pageLanguage2[$_SESSION['type']] .
			"</span>";
		echo '</li>
					  <li>
						<hr class="dropdown-divider">
					  </li>
		  
					  <li>
					  <a class="dropdown-item d-flex align-items-center" href="profile.php">
					  <i class="bi bi-person"></i>
						  <span>' . $pageLanguage2['My Profile'] . '</span>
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
						  <span>' . $pageLanguage2['Need Help'] . '</span>
						</a>
					  </li>
					  <li>
						<hr class="dropdown-divider">
					  </li>
		  
					  <li>
						<a class="dropdown-item d-flex align-items-center" href="function/logout.php">
						  <i class="bi bi-box-arrow-right"></i>
						  <span>' . $pageLanguage2['Sign Out'] . '</span>
						  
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
					<a class="btn" href="login.php">' . $pageLanguage2['Login'] . '</a>
				  </li>
				</ul>
			  </nav>';
	}
} else {
	echo ' <nav class="header-nav ms-auto">
		  <ul class="d-flex align-items-center">
			<li class="nav-item dropdown pe-3">
			  <a class="btn" href="login.php">' . $pageLanguage2['Login'] . '</a>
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
				  <h5 class="modal-title">' . $pageLanguage2['Userguide'] . '</h5>
				  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div></br>
				
					<!-- Default Tabs -->
					<ul class="nav nav-tabs d-flex" id="myTab" role="tablist">
					<li class="nav-item flex-fill" role="presentation">
						<button class="nav-link w-100 active" id="booking-tab" data-bs-toggle="tab" data-bs-target="#booking" type="button" role="tab" aria-controls="booking" aria-selected="true">' . $pageLanguage2['Booking'] . '</button>
					</li>
					<li class="nav-item flex-fill" role="presentation">
						<button class="nav-link w-100" id="checkRecord-tab" data-bs-toggle="tab" data-bs-target="#checkRecord" type="button" role="tab" aria-controls="checkRecord" aria-selected="false" tabindex="-1">' . $pageLanguage2['Check Booking Record & Payment'] . '</button>
					</li>
					<li class="nav-item flex-fill" role="presentation">
						<button class="nav-link w-100" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false" tabindex="-1">' . $pageLanguage2['Modify Profile'] . '</button>
					</li>
					<li class="nav-item flex-fill" role="presentation">
					<button class="nav-link w-100" id="comment-tab" data-bs-toggle="tab" data-bs-target="#comment" type="button" role="tab" aria-controls="comment" aria-selected="false" tabindex="-1">' . $pageLanguage2['Comment & Rating'] . '</button>
					</li>
					';

if ($type == "public_user") {
	echo
	' <li class="nav-item flex-fill" role="presentation">
											<button class="nav-link w-100" id="addchild-tab" data-bs-toggle="tab" data-bs-target="#addchild" type="button" role="tab" aria-controls="addchild" aria-selected="false" tabindex="-1">' . $pageLanguage2['Add child'] . '</button>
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
								  ' . $pageLanguage2['Check Booking Record'] . '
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
							  ' . $pageLanguage2['Payment'] . '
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
				  	<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">' . $pageLanguage2['Close'] . '</button>
				</div>
			  </div>
			</div>
		  </div>';
//End Need Help Button
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WePark</title>
    <link rel="icon" type="image/gif" href="assets/img/logo.svg">
    <link rel="stylesheet" href="./assets/vendor/bootstrap/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="./assets/vendor/bootstrap/js/bootstrap.min.js"> </script>



    <link rel="stylesheet" href="./assets/css/style.css">

    <style>
        body {
            background-image: url(assets/img/background.png);
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        label {
            font-size: 125%;
        }


        .modal {
            width: 500px;
            height: 500px;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }
    </style>

    <title>Wepark</title>

</head>

<body>
<?php
  session_start();
    $formLanguageEnglish = array(
        'titleTeacher' => "Teacher game training application",
        'titleParent' => "Parent training application",
        'titleComunication'=>'Local community and overseas game exchange application',

        'schoolName' => 'School Name',
        'schoolgroupname'=>'School/group name',
        'schoolMail' => 'School Mail',
        'contactPerson' => 'Contact Person',
        'contactPhone' => "Contact Phone",
        'address' => "Address",
        'date' => "Date",
        'startTime' => "Start Time",
        'endTime' => "End Time",
'Verification code'=>'Verification code',
        //teacher
        'teacherNumber' => "Number of teacher",
        'Want to participate in training programs (choose more than one)' => "Want to participate in training programs (choose more than one)",
        'update' => "Update",
        'free play'=>"free play",
        'corner game'=>"corner game",
        'construction game'=>"construction game",
        'nature games'=>'nature games',
        'game evaluation'=>'game evaluation',

        //parent
        'parent level'=>"Parent level",
        'number of parents'=>"Number of parents",
        'parents free play seminar'=>"Parents free play seminar",
        'free Play Workshop for Parents'=>"Free Play Workshop for Parents",
        'money Management Game Workshop for Parents'=>"Money Management Game Workshop for Parents",
        'kindergarten class'=>"Kindergarten class",
        'low class'=>'Low class',
        'high class'=>'High class',
        'Submit'=>'Submit',
        'Incorrect verification code'=>'Incorrect verification code',
        //communicate
        'number of people' =>'Number of people',
        'local school visits'=>'Local school visits',
        'visit domestic schools'=>'Visit domestic schools',
        'visit overseas schools'=>'Visit overseas schools',
        'real-time online communication with overseas or domestic game experts'=>'Real-time online communication with overseas or domestic game experts',
        'MrChenMissChen'=>'Mr. Chen Or Miss Chen',
        'Hong Kong Institute of Vocational Education Shatin Campus Early Childhood Education Center'=>'HK IVE Shatin Campus Early Childhood Education Center',
        'Please enter the verification code sent to your email to submit your application'=>'Please enter the verification code sent to your email to submit your application',
        //error
        'please input school name'=>"Please input school name",
        'incorrect email format' =>"Incorrect email format",
        'please input the contact person'=>"Please enter the contact perosn",
        'please input HK formate'=>'Please enter HK formate',
        'please input address'=>'Please enter address',
        'please input date' =>"Please enter date",
        'please enter a start time before the end time'=>'Please enter a start time before the end time',
        'Please enter an end time that is later than the start time'=>'Please enter an end time that is later than the start time',
        'please enter valid number of people'=>"Please enter valid number of people",
        'Please enter to select the parent level'=>'Please enter to select the parent level',
        'Please enter the schoolgroup name'=>"Please enter the School/group name"
    );
        

    $formLanguageChinese = array(
        'titleTeacher' => "教師遊戲培訓申請",
        'titleParent' => "家長遊戲培訓申請",
        'titleComunication'=>'本地社區及海外遊戲交流申請',
    
        'schoolName' => '學校名稱',
        'schoolgroupname'=>'學校/團體',
        'schoolMail' => '學校電郵',
        'contactPerson' => '聯絡人',
        'contactPhone' => "聯絡電話",
        'address' => "地點",
        'date' => "日期",
        'startTime' => "開始時間",
        'endTime' => "結束時間",
        //teacher
        'teacherNumber' => "教師人數",
        'Want to participate in training programs (choose more than one)' => "欲參與培訓項目 (可選多於一項)",
        'update' => "更新",
        'free play'=>"自由遊戲",
        'corner game'=>"角落遊戲",
        'construction game'=>"建構遊戲",
        'nature games'=>'大自然遊戲',
        'game evaluation'=>'遊戲評估',
        'MrChenMissChen'=>'陳小姐 陳先生',
        'Hong Kong Institute of Vocational Education Shatin Campus Early Childhood Education Center'=>'香港專業教育學院 沙田分校 幼兒教育中心',
        'Verification code'=>"驗證碼",
        //parent
        'parent level'=>"家長所屬級別",
        'number of parents'=>"家長人數",
        'parents free play seminar'=>"家長自由遊戲講座",
        'free Play Workshop for Parents'=>"家長自由遊戲工作坊",
        'money Management Game Workshop for Parents'=>"家長理財遊戲工作坊",
        'kindergarten class'=>"幼兒班",
        'low class'=>'低班',
        'high class'=>'高班',
        'Submit'=>'提交',
        'Incorrect verification code'=>'驗證碼不正確',
         //communicate
         'number of people' =>'人數',
         'local school visits'=>'本地學校互訪',
         'visit domestic schools'=>'到訪國內學校',
         'visit overseas schools'=>'到訪海外學校',
         'real-time online communication with overseas or domestic game experts'=>'實時網上海外或國內遊戲專家交流',
 

        'please input school name'=>"請輸入學校名稱",
        'incorrect email format' =>"電郵格式不正確",
        'please input the contact person'=>"請輸入聯絡人",
        'please input HK formate'=>'請輸入香港的電話號碼',
        'please input address'=>'請輸入地點',
        'please input date' =>"請輸入日期",
        'please enter a start time before the end time'=>'請輸入早於結束時間的開始時間',
        'Please enter an end time that is later than the start time'=>'請輸入晚於開始時間的結束時間',
        'please enter valid number of people'=>"請輸入有效人數",
        'Please enter to select the parent level'=>"請輸入選擇家長所屬級別",
        'Please enter the verification code sent to your email to submit your application'=>"請輸入傳送到電郵的驗證碼以提交申請",
        'Please enter the schoolgroup name'=>"請輸入學校/團體名稱"
    );
    
    $pageEnglish =array(
        'trainingForm'=>"Training Form",
        'Form Record'=>"Form Record",

        'Training Application ID'=>"Training Application ID",
        'Training Type'=>"Training Type",
        'School Name'=>'School Name',
        'Contact Person'=>'Contact Person',
        'Contact Phone'=>'Contact Phone',
        'Application Status'=>'Application Status',
        'Detail'=>'Detail',
        'Cancel'=>'Cancel'
    );
    
    $pageChinese =array(
        'trainingForm'=>"訓練表格",
        'Form Record'=>"表格記錄",

        'Training Application ID'=>"申請編碼",
        'Training Type'=>"訓練類型",
        'School Name'=>'學校名稱',
        'Contact Person'=>'聯絡人',
        'Contact Phone'=>'聯絡電話',
        'Application Status'=>'申請狀態',
        'Detail'=>'詳情',
        'Cancel'=>'取消'
    );
    $formLanguage = $formLanguageEnglish; //default
    $pageLanguage = $pageEnglish;
    if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
        $formLanguage = $formLanguageEnglish;
        $pageLanguage = $pageEnglish;
    }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
        $formLanguage = $formLanguageChinese;
        $pageLanguage = $pageChinese;
    }

   

    ?>
    <div class="container">
        <!--Logo-->
        <div class="row justify-content-center m-5">
            <a href="index.php" class="logo d-flex align-items-center w-auto">
                <img src="assets/img/logo.svg" alt="">

                <span class="d-none d-lg-block">WePark</span>

            </a>

        </div> <!--End of Logo-->
        <!--Application form start-->
        <div class="justify-content-center">
            <div class="bg-light rounded p-5 w-75 mx-auto">
                <form name="teacher_application" class="g-3 row needs-validation" id="application_form" novalidate>
                    <h5 class="card-title text-center fs-4"><?php echo $formLanguage['titleComunication'];?></h5>
                    <div class="col-12"> <label for="school_name"><?php echo $formLanguage['schoolgroupname'];?></label>
                        <input type="text" class="form-control" name="school_name" id="school_name" placeholder=""
                            required>
                        <div class="invalid-feedback">
                        <?php echo $formLanguage['Please enter the schoolgroup name'];?>
                        </div>
                    </div>

                    <div class="col-12 form-group">
                        <label for="school_mail" class="form-label"><?php echo $formLanguage['schoolMail'];?></label>
                        <input type="email" class="form-control" name="school_mail" id="school_mail" value=""
                            placeholder="example@gmail.com" required>
                        <div class="invalid-feedback">
                        <?php echo $formLanguage['incorrect email format'];?>
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_person"><?php echo $formLanguage['contactPerson'];?></label>
                        <input type="text" class="form-control" name="contact_person" id="contact_person"
                        placeholder="<?php echo $formLanguage['MrChenMissChen'];?>" required>
                        <div class="invalid-feedback">
                        <?php echo $formLanguage['please input the contact person'];?>
                        </div>
                    </div>
                    <div class="col-6 form-group">
                        <label for="contact_phone"><?php echo $formLanguage['contactPhone'];?> </label>
                        <input type="text" class="form-control " name="contact_phone" id="contact_phone"
                            placeholder="12345678" pattern="\d{8}" required>
                        <div class="invalid-feedback">
                        <?php echo $formLanguage['please input HK formate'];?>
                        </div>
                    </div>
                    <div class="col-12 form-group">
                        <label for="venue"> <?php echo $formLanguage['address'];?></label>
                        <input type="text" class="form-control" name="venue" id="venue"
                        placeholder="<?php echo $formLanguage['Hong Kong Institute of Vocational Education Shatin Campus Early Childhood Education Center'];?>" required>
                        <div class="invalid-feedback">
                        <?php echo $formLanguage['please input address'];?>
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="training_date"><?php echo $formLanguage['date'];?></label>
                        <input type="date" class="form-control" name="training_date" id="training_date" min=""
                            placeholder="香港專業教育學院 沙田分校" required>
                        <div class="invalid-feedback">
                        <?php echo $formLanguage['please input date'];?>
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="start_time"><?php echo $formLanguage['startTime'];?>  </label>
                        <input type="time" class="form-control" name="start_time" id="start_time" min="" max=""
                            placeholder="香港專業教育學院 沙田分校" required>
                        <div class="invalid-feedback">
                        <?php echo $formLanguage['please enter a start time before the end time'];?>
                        </div>
                    </div>
                    <div class="col-4 form-group">
                        <label for="end_time"> <?php echo $formLanguage['endTime'];?></label>
                        <input type="time" class="form-control" name="end_time" id="end_time" min="12:00" max=""
                            placeholder="香港專業教育學院 沙田分校" required>
                        <div class="invalid-feedback">
                        <?php echo $formLanguage['Please enter an end time that is later than the start time'];?>
                        </div>
                    </div>


                    <div class="col-6 form-group">
                        <label for="no_of_people"><?php echo $formLanguage['number of people'];?> </label>
                        <input class="form-control" type="number" name="no_of_people" id="no_of_people" min="1"
                            required />
                        <div class="invalid-feedback">
                       <?php echo $formLanguage[ 'please enter valid number of people'];?>
                        </div>
                    </div>
                    <div class="form-group" id="program_group">
                        <label>  <?php echo $formLanguage[ 'Want to participate in training programs (choose more than one)' ];?></label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="programs[]" value="本地學校互訪"
                                id="local_school" required>
                            <label class="form-check-label" for="local_school"> <?php echo $formLanguage[ 'local school visits'];?></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="programs[]" value="到訪國內學校"
                                id="domestic_schools" required>
                            <label class="form-check-label" for="domestic_schools"> <?php echo $formLanguage['visit domestic schools'];?></label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="programs[]" value="到訪海外學校"
                                id="oversee" required>
                            <label class="form-check-label" for="oversee"> <?php echo $formLanguage['visit overseas schools'];?></label><br />
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="programs[]" value="實時網上海外或國內遊戲專家交流"
                                id="online_communication" required>
                            <label class="form-check-label" for="online_communication"><?php echo $formLanguage['real-time online communication with overseas or domestic game experts'];?></label><br />
                        </div>

                    </div>
                    <input type="hidden" name="form" value="communcation_application" />
                    <button class="btn btn-primary col-12 mt-3" type="submit"
                        id="application_form_submitBtn"><?php echo $formLanguage['Submit'];?></button>
                </form>


                <!-- Verification Modal -->
                <div class="modal fade" id="verificationModal" tabindex="-1" role="dialog"
                    aria-labelledby="verificationModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="verificationModalLabel"><?php echo $formLanguage['Please enter the verification code sent to your email to submit your application'];?></h5>
                            </div>
                            <div class="modal-body">
                                <form class="" id="verification_form" novalidate>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="verification_code"
                                            id="verification_code" placeholder="<?php echo $formLanguage['Verification code'];?>" required>
                                        <div id="verificaiton-invalid-feedback">
                                        
                                        </div>
                                    </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                    id="verification-cancel-btn"><?php echo $pageEnglish['Cancel'];?></button>
                                <button type="submit" class="btn btn-primary" id="btnVerification"><?php echo $formLanguage['Submit'];?></button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>
    </div>

    <script type="text/javascript" src="./form_validation.js"></script>

</body>

</html>
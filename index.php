<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php
  include 'non-function/library_css.php';
<<<<<<< HEAD
=======
  session_start();
>>>>>>> 1be2fe5b7db6914f5740f828691bfaf4a62fa23b

  ?>

  <style>
    .card-title {
      font-size: 25px;
    }


    /* For screens with a maximum width of 1599px */
    @media only screen and (max-width: 1040px) {
      iframe {
        height: 200px;
      }

      #pt_child {
        height: 200px;
      }

      /*
      #phone {
        display: block;
      }
      #form {
        min-width: 350px;
      }

      #website {
        display: none;
      }*/
    }

    /* For screens with a minimum width of 1600px */
    @media only screen and (min-width: 1041px) {
      iframe {
        height: 700px;
      }

      #pt_child {
        height: 300px;
      }

      /*
      #phone {
        display: none;
      }

      #form {
        min-width: 1000px;
      }

      #website {
        display: block;
      }*/
    }
  </style>

</head>

<body>

  <?php
  //include 'function/check_login.php';
  //$test = $_SERVER['SCRIPT_NAME'];
  //echo "<script>alert('$test')</script>";
  ?>

  <?php
  require_once("./function/conn.php");
  include 'non-function/header.php';
  include 'non-function/sidebar.php';
<<<<<<< HEAD
  require_once("./function/conn.php");
  //session_start();
  if (!isset($_SESSION['Language'])) {
=======
>>>>>>> 1be2fe5b7db6914f5740f828691bfaf4a62fa23b

    $_SESSION['Language'] = "English";
  }
  ?>
  <main id="main" class="main">
    <!-- Carousel -->
    <div style="max-width: 1500px;margin: 0 auto;">
      <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators" id="carousel-indicators">
          <?php
<<<<<<< HEAD
=======

>>>>>>> 1be2fe5b7db6914f5740f828691bfaf4a62fa23b
          /*$countSql = "SELECT COUNT(`sequence`) AS count FROM homepage_img;";
          $homepagePhotoCountResult = mysqli_query($conn, $countSql);

          $countRow = mysqli_fetch_assoc($homepagePhotoCountResult);
          $count = $countRow["count"];

          echo "<script>console.log($count)</script>";
          for ($x = 0; $x < $count; $x++) {
            $slide = $x + 1;
            echo "<button type='button' data-bs-target='#carouselExampleCaptions' data-bs-slide-to='$x' aria-label='Slide $slide'" . ($x === 0 ? "class='active' aria-current='true'" : "") . "></button>";
          }*/
          ?>
          <!--<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class=""
            aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"
            class=""></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"
            class="active" aria-current="true"></button>-->
        </div>
        <div class="carousel-inner" id="homepage_img">
          <script>
            var divHomepage_img = document.getElementById("homepage_img");
            var carouselIndicators = document.getElementById("carousel-indicators");
            divHomepage_img.innerHTML = "";
            carouselIndicators.innerHTML = ""
            fetch("./function/homepage_img.json", {
              cache: 'no-cache'
            })
              .then((res) => res.json())
              .then((data) => {
                console.log(data)


                var homepage_img_infos = data;
                homepage_img_infos.sort((a, b) => a.sequence - b.sequence);
                homepage_img_infos.forEach(function (rc, index) {
                  var activeClass = (index === 0) ? 'active' : '';

                  var buttonElement = document.createElement('button');
                  buttonElement.type = 'button';
                  buttonElement.setAttribute('data-bs-target', '#carouselExampleCaptions');
                  buttonElement.setAttribute('data-bs-slide-to', index);
                  buttonElement.setAttribute('aria-label', 'Slide ' + (index + 1));
                  buttonElement.className = (index === 0) ? 'active' : '';

                  carouselIndicators.appendChild(buttonElement);

                  var carouselItem = document.createElement('div');
                  carouselItem.className = 'carousel-item ' + activeClass;

                  var imgElement = document.createElement('img');
                  imgElement.src = rc.img_path;
                  imgElement.className = 'd-block w-100';
                  imgElement.alt = '...';
                  imgElement.style.maxHeight = '750px';
                  imgElement.style.filter = 'blur(0px)';

                  var captionDiv = document.createElement('div');
                  captionDiv.className = 'carousel-caption d-none d-md-block';

                  var titleElement = document.createElement('h5');
                  titleElement.style.color = '#ffffff';
                  titleElement.style.marginBottom = '20px';
                  titleElement.style.fontSize = '45px';
                  titleElement.style.fontWeight = '700';
                  titleElement.style.textShadow = '2px 2px #000001';
                  titleElement.innerText = rc.title;

                  var descriptionElement = document.createElement('p');
                  descriptionElement.style.fontSize = '25px';
                  descriptionElement.style.textShadow = '1px 1px #000001';
                  descriptionElement.innerText = rc.description;

                  var buttonLinkElement = document.createElement('a');
                  buttonLinkElement.className = 'btn btn-lg btn-primary';
                  buttonLinkElement.href = rc.buttonLink;
                  buttonLinkElement.target = '_blank';
                  buttonLinkElement.innerText = rc.buttonText;

                  var buttonParagraph = document.createElement('p');
                  buttonParagraph.appendChild(buttonLinkElement);

                  captionDiv.appendChild(titleElement);
                  captionDiv.appendChild(descriptionElement);
                  captionDiv.appendChild(buttonParagraph);

                  carouselItem.appendChild(imgElement);
                  carouselItem.appendChild(captionDiv);

                  divHomepage_img.appendChild(carouselItem);
                });
              });
          </script>
          <?php
          /*$homepagePhotoSql = "SELECT * FROM homepage_img ORDER BY `sequence`;";
          $homepageResult = mysqli_query($conn, $homepagePhotoSql);
          $index = 0;
          while ($rc = mysqli_fetch_assoc($homepageResult)) {
            if ($index === 0) {
              echo '<div class="carousel-item active">';
            } else {
              echo '<div class="carousel-item">';
            }
            echo <<<EOD
             <img src="{$rc['img_path']}" class="d-block w-100" alt="..."
                style="max-height:750px; filter: blur(0px);">
             <div class="carousel-caption d-none d-md-block">
                <h5
                  style="color: #ffffff;margin-bottom: 20px;font-size: 55px;font-weight: 700;text-shadow: 2px 2px #000001;">
                {$rc["title"]}</h5>
              <p style="font-size: 25px;text-shadow: 1px 1px #000001;">{$rc["description"]}</p>
              <p><a class="btn btn-lg btn-primary" href="{$rc["buttonLink"]}" target="_blank">{$rc["buttonText"]}</a>
              </p>
            </div>
          </div>


EOD;
            $index++;
          }*/
          ?>
          <!--
          <div class="carousel-item ">
            <img src="assets/img/play3.jpg" class="d-block w-100" alt="..."
              style=" max-height:750px; filter: blur(0px);">
            <div class="carousel-caption d-none d-md-block">
              <h5
                style="color: #ffffff;margin-bottom: 20px;font-size: 55px;font-weight: 700;text-shadow: 2px 2px #000001;">
                Introducing "We Park"</h5>
              <p style="font-size: 25px;text-shadow: 1px 1px #000001;">Watch the Introduction video of "We Park" here
              </p>
              <p><a class="btn btn-lg btn-primary" href="https://www.youtube.com/watch?v=ccFW4bOIRhs"
                  target="_blank">Watch Video</a></p>
            </div>
          </div>
        
          <div class="carousel-item ">
            <img src="assets/img/play1.jpg" class="d-block w-100" alt="..."
              style="max-height:750px; filter: blur(0px);">
            <div class="carousel-caption d-none d-md-block">
              <h5
                style="color: #ffffff;margin-bottom: 20px;font-size: 55px;font-weight: 700;text-shadow: 2px 2px #000001;">
                "We Park",A 15,000 square foot outdoor game education facility</h5>
              <p style="font-size: 25px;text-shadow: 1px 1px #000001;">Encourage kids' curiosity and inventiveness</p>
              <p><a class="btn btn-lg btn-primary" href="https://www.ivececs.net/wepark/" target="_blank">Learn More</a>
              </p>
            </div>
          </div>-->
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
      <!-- End Carousel -->


      <div class="card" style="max-width: 1500px;margin: 0 auto;">
        <div class="card-body"></br>
          <h4 class="card-title" style="text-align:center;">Recent Comments</h4>

          <!-- Comment -->
          <?php
          require_once("function/conn.php");
          $sql = "SELECT booking.email,user.type,booking.freeback FROM booking JOIN user ON booking.email=user.email WHERE booking.freeback IS NOT NULL AND booking.freeback != '' AND booking.isShowFeedback = 'T' "; //GROUP BY booking.email ORDER BY booking.lastModificationTime  DESC 
          $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
          while ($rc = mysqli_fetch_assoc($rs)) {
            $comment[] = $rc['freeback'];
            if ($rc['type'] == "public_user") {
              $sql = "SELECT user.iconPath,public_user.first_name,public_user.last_name FROM `public_user` JOIN user ON public_user.email = user.email WHERE public_user.email  = '" . $rc['email'] . "'";
              $rs1 = mysqli_query($conn, $sql) or die(mysqli_error($conn));
              $rc1 = mysqli_fetch_assoc($rs1);
              $name[] = $rc1['first_name'] . " " . $rc1['last_name'];
              $iconPath[] = $rc1['iconPath'];
            } else if ($rc['type'] == "organization") {
              $sql = "SELECT user.iconPath,organization.name FROM `organization`JOIN user ON organization.email = user.email WHERE organization.email = '" . $rc['email'] . "'";
              $rs2 = mysqli_query($conn, $sql) or die(mysqli_error($conn));
              $rc2 = mysqli_fetch_assoc($rs2);
              $name[] = $rc2['name'];
              $iconPath[] = $rc2['iconPath'];
            }
          }

          if (!isset($comment)) {

            echo '<div class="col-auto " style="text-align: center;">';
            echo '<p class="h2">No latest comment<p>';
            echo "</div>";
          }

          if (isset($name)) {
            echo '<div class="row justify-content-center ">'; // Removed the `d-inline-block` class from the outer div
          
            for ($x = 0; $x < count($name); $x++) {
              $iconPath[$x] = $iconPath[$x] === null ? "assets/img/icon.png" : $iconPath[$x];
              echo '<div  class="col-lg-5  border rounded p-3 mx-2 my-2 d-inline-block shadow">'; // Replaced the `span` element with a `div` element
              echo '<div class="d-flex align-items-center">';
              echo '<img class="mr-3" src="' . $iconPath[$x] . '" width="30" style="border-radius: 50%;">';
              echo '<p class="h4 m-2">' . $name[$x] . '</p>';
              echo '</div>';
              echo '<p class="">' . $comment[$x] . '</p>';
              echo '</div>';
            }
            echo "</div>";
          }



          ?>
          <!--<div class="row">
            <div class="col-lg-4" style="text-align: center;">
              <?php
              /* 
               if (isset($name) && isset($comment) && isset($iconPath)) {
                 echo '<img src="' . $iconPath[0] . '" width="140" height="140"  style="border-radius: 50%;"><br><br>';
                 echo '<h2>' . $name[0] . '</h2>';
                 echo '<p>' . $comment[0] . '</p>';
               } else { //can't find record
                 echo '<img src="assets/img/icon.png" width="140" style="border-radius: 50%;"><br><br>';
                 echo '<h2>No latest comment</h2>';
                 echo '<p>No latest comment</p>';
               }
               ?>
             </div>
             <div class="col-lg-4" style="text-align: center;">
               <?php
               
               if (isset($name[1]) && isset($comment[1]) && isset($iconPath[1])) {
                 echo '<img src="' . $iconPath[1] . '" width="140" style="border-radius: 50%;"><br><br>';
                 echo '<h2>' . $name[1] . '</h2>';
                 echo '<p>' . $comment[1] . '</p>';
               } else { //can't find record
                 echo '<img src="assets/img/icon.png" width="140" style="border-radius: 50%;"><br><br>';
                 echo '<h2>No latest comment</h2>';
                 echo '<p>No latest comment</p>';
               }
               ?>
             </div>
             <div class="col-lg-4 mb-3" style="text-align: center;">
               <?php
               
               if (isset($name[2]) && isset($comment[2]) && isset($iconPath[2])) {
                 echo '<img src="' . $iconPath[2] . '" width="140" style="border-radius: 50%;"><br><br>';
                 echo '<h2>' . $name[2] . '</h2>';
                 echo '<p>' . $comment[2] . '</p>';
               } else { //can't find record
                 echo '<img src="assets/img/icon.png" width="140" style="border-radius: 50%;"><br><br>';
                 echo '<h2>No latest comment</h2>';
                 echo '<p>No latest comment</p>';
               }
               */
              ?>
            </div>
            <div class="col-lg-4 mb-3" style="text-align: center;">
              <img src="assets/img/icon.png" width="140" style="border-radius: 50%;"><br><br>
              <h2>No latest comment</h2>
              <p>No latest comment</p>

            </div>
            -->
          <!-- End Comment -->


          <!-- Rating -->

          <!--

            <hr class="featurette-divider">

            <h4 class="card-title" style="text-align:center;">Rating</h4>
            <i class="bi bi-star-fill" style="color:white"></i>
            <h6
              style="font-size: 25px;font-weight: 500;font-family: Poppins, sans-serif;text-align:right;text-align:center;">
              <?php
              /*   $sql = "SELECT sum(rating)/count(rating) as number FROM booking WHERE rating is not null ORDER BY booking.rating DESC";
                 $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                 $rc = mysqli_fetch_assoc($rs);
                 $rating = $rc['number'];
                 echo $rating . " / 5";*/
              ?>-->
          </h6></br></br>


          <!--
  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color:#e4b4b7">
                    <i class="bi bi-star-fill" style="color:white"></i>
                  </div>-->


          <!-- End Rating -->

          <hr class="featurette-divider">

          <!-- Yotuube Video -->
          <h4 class="card-title" style="text-align:center;">Youtube Video</h4>
          <iframe id="youtube_video" class="mb-4" height="700" width="100%"
            src="https://www.youtube.com/embed/ccFW4bOIRhs"></iframe>
          <!-- End Yotuube Video -->
        </div>

        <!-- Info -->
        <hr class="featurette-divider">
        <h4 class="card-title" style="text-align:center;">Game Zones</h4>

        <div class="card-body">
          <div class="row" id="gamezone_row">

            <!--<div class="col" style="min-width:300px">
              <div class="card">
                <img src="assets/img/play2.jpg" class="card-img-top" alt="..." id="pt_child">
                <div class="card-body" style="background-color: white;min-height: 200px;">
                  <h5 class="card-title">Kids Graffiti</h5>
                  <p class="card-text">Simple in design, yet artistic. Kids can paint and paint with their bare
                    hands. Unlike drawing and writing, kids can use the large canvas to create anything they want.
                  </p>
                </div>
              </div>
            </div>

            <div class="col" style="min-width:300px">
              <div class="card">
                <img src="assets/img/play6.jpg" class="card-img-top" alt="..." id="pt_child">
                <div class="card-body" style="background-color: white;min-height: 200px;">
                  <h5 class="card-title">Sand playing</h5>
                  <p class="card-text">Helps children acquire the fine-motor skills needed to wield a small shovel
                    and construct a castle or lake.</p>
                </div>
              </div>
            </div>

            <div class="col" style="min-width:300px">
              <div class="card">
                <img src="assets/img/play11.jpg" class="card-img-top" alt="..." id="pt_child">
                <div class="card-body" style="background-color: white;min-height: 200px;">
                  <h5 class="card-title">Mud playing</h5>
                  <p class="card-text">Mud play is a wonderful activity for kids to engage in that not only helps
                    them create priceless childhood memories but also helps them learn, unwind, and express their
                    creativity.</p>
                </div>
              </div>
            </div>-->

          </div>
        </div>
        <!-- End Info -->



        <!--
          <div class="row" style="text-align: center;justify-content: center;display: flex;align-items: center;">
            <div class="col">
              <div>
                <h2 style="font-size: 70px;font-weight: 700;">Kids Graffiti</h2>
                <p style="margin:40px">Simple in design, yet artistic. Kids can paint and paint with their bare hands. Unlike drawing and writing, kids can use the large canvas to create anything they want.</p>
              </div>
            </div>
            <div class="col">
              <img src="assets/img/play2.jpg" id="pt_child" width="450" style="border-radius: 15px 50px;">
            </div>
          </div>

            </br>
          <div class="row" style="text-align: center;justify-content: center;display: flex;align-items: center;">
            <div class="col">
              <div>
                <h2 style="font-size: 70px;font-weight: 700;">Sand playing</h2>
                <p style="margin:40px">Helps children acquire the fine-motor skills needed to wield a small shovel and construct a castle or lake.</p>
              </div>
            </div>
            <div class="col">
              <img src="assets/img/play6.jpg" id="pt_child" width="450" style="border-radius: 15px 50px;">
            </div>
          </div>


            </br>
          <div class="row" style="text-align: center;justify-content: center;display: flex;align-items: center;">
            <div class="col" >
              <div >
                <h2 style="font-size: 70px;font-weight: 700;">Mud playing</h2>
                <p style="margin:40px">Mud play is a wonderful activity for kids to engage in that not only helps them create priceless childhood memories but also helps them learn, unwind, and express their creativity.</p>
              </div>
            </div>
            <div class="col">
              <img src="assets/img/play11.jpg"  id="pt_child" width="450" style="border-radius: 15px 50px 30px 5px;">
            </div>
          </div>-->

        <!-- End Info -->

        <!-- Map -->
        <hr class="featurette-divider">
        <div class="row" style="text-align: center;">
          <h4 class="card-title" style="text-align:center;">We Park Location</h4>
          <iframe class="mb-4" height="700"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d922.254316446118!2d114.197501288144!3d22.39070653907127!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x340406497098eb4b%3A0xf2db767fa9507095!2z6aaZ5riv5bCI5qWt5pWZ6IKy5a246Zmi5rKZ55Sw5YiG5qCh!5e0!3m2!1szh-TW!2sus!4v1676205483904!5m2!1szh-TW!2sus"
            allowfullscreen></iframe>
        </div>
        <!-- End Map -->

      </div>
    </div>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        fetch("./function/game_zone.json", {
          cache: "no-cache"
        })
          .then((res) => res.json())
          .then((data) => {
            sortedData = data.sort((a, b) => a.sequence - b.sequence)
            const container = document.getElementById("gamezone_row")
            container.classList.add("justify-content-center")
            for (var gamezone of sortedData) {
              var colDiv = document.createElement('div');
              colDiv.classList.add('col');
              colDiv.classList.add('d-flex');
              colDiv.classList.add('justify-content-center');
              colDiv.style.minWidth = "320px"
              colDiv.style.maxWidth = "500px"

              colDiv.style.width = "320px"

              var cardDiv = document.createElement('div');
              cardDiv.classList.add('card');
              var img = document.createElement('img');
              img.src = gamezone.img_path;
              img.classList = 'card-img-top pt_child';
              img.alt = '...';
              img.minWidth = "320px"
              var cardBodyDiv = document.createElement('div');
              cardBodyDiv.classList.add('card-body');
              cardBodyDiv.style.backgroundColor = 'white';

              //cardBodyDiv.style.width = '340px';

              cardBodyDiv.style.minHeight = '200px';

              var cardTitle = document.createElement('h5');
              cardTitle.classList.add('card-title');
              cardTitle.textContent = gamezone.title;

              var cardText = document.createElement('p');
              cardText.classList.add('card-text');
              cardText.textContent = gamezone.description;
              // Build the DOM structure
              cardBodyDiv.appendChild(cardTitle);
              cardBodyDiv.appendChild(cardText);

              cardDiv.appendChild(img);
              cardDiv.appendChild(cardBodyDiv);

              colDiv.appendChild(cardDiv);
              //container
              container.appendChild(colDiv)
            }

          })
          .catch((error) => {
            console.log("An error occurred:", error);
          });
      })
    </script>
  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <?php
  include "non-function/library_js.php"
    ?>

</body>

</html>
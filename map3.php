<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>

  <?php
  include 'non-function/library_css.php';
  ?>

  <style>
    /* For screens with a maximum width of 1599px */
    @media only screen and (max-width: 1040px) {
      #myCanvas {
        width: 300px;
      }
    }

    /* For screens with a minimum width of 1600px */
    @media only screen and (min-width: 1041px) {
      #myCanvas {
        width: 900px;
      }
    }
  </style>

</head>

<body>

  <?php
  #include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';
  ?>

  <!-- Content -->
  <main id="main" class="main">
    <div class="pagetitle" style="max-width: 950px;margin: 0 auto;">
      <h1>Map</h1>
    </div>

    <!-- News -->
    </br>
    <div class="card" style="max-width: 950px;margin: 0 auto;">
      <div class="card-body">
        <canvas id="myCanvas"></canvas>
      </div>
    </div>
    <!-- End Content -->

  </main>


  <script>
 var canvas = document.getElementById("myCanvas");
var ctx = canvas.getContext("2d");

var images = ["assets/img/child1.jpg", "assets/img/child2.jpg", "assets/img/child3.jpg"];
var imgWidth = 100;
var imgHeight = 100;

var bgImg = new Image();
bgImg.src = "assets/img/child1.jpg";
bgImg.onload = function () {
    ctx.drawImage(bgImg, 0, 0, canvas.width, canvas.height);

    for (var i = 0; i < images.length; i++) {
        (function(index) {
            var img = new Image();
            img.src = images[index];
            img.onload = function() {
                console.log("Image " + index + " loaded");
                console.log(images[index]);
                
                if (img.complete) {
                    ctx.drawImage(img, (Math.floor(Math.random() * 1750) + 250), (Math.floor(Math.random() * 5) + 275), imgWidth, imgHeight);
                }
            };
            img.src = images[index];
        })(i); 
    }

    setInterval(function () {
        ctx.globalCompositeOperation = "source-over";

        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(bgImg, 0, 0, canvas.width, canvas.height);

        for (var i = 0; i < images.length; i++) {
            (function(index) {
                var img = new Image();
                img.src = images[index];
                img.onload = function () {
                    images[i].x = images[i].x + Math.floor(Math.random() * 10) - 5;
                    images[i].y = images[i].y + Math.floor(Math.random() * 10) - 5;

                    if (images[i].x < 0) {
                        images[i].x = 0;
                    } else if (images[i].x > canvas.width - imgWidth) {
                        images[i].x = canvas.width - imgWidth;
                    }

                    if (images[i].y < 0) {
                        images[i].y = 0;
                    } else if (images[i].y > canvas.height - imgHeight) {
                        images[i].y = canvas.height - imgHeight;
                    }

                    if (img.complete) {
                        ctx.drawImage(img, (Math.floor(Math.random() * 1750) + 250), (Math.floor(Math.random() * 5) + 275), imgWidth, imgHeight);
                    }
                }
            })(i); 
        }
    }, 5000);
};

   
    
  </script>



  <?php
  include "non-function/library_js.php"
    ?>

</body>

</html>
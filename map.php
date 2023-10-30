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
    canvas.width = 2500;
    canvas.height = 700;

    var bgImg = new Image();
    bgImg.src = "assets/img/map.jpg";

    var img1 = new Image();
    img1.src = "assets/img/child1.jpg";
    var imgWidth = 30;
    var imgHeight = 30;
    var x1 = Math.floor(Math.random() * canvas.width);
    var y1 = Math.floor(Math.random() * canvas.height);

    var img2 = new Image();
    img2.src = "assets/img/child2.jpg";
    var x2 = Math.floor(Math.random() * canvas.width);
    var y2 = Math.floor(Math.random() * canvas.height);

    var img3 = new Image();
    img3.src = "assets/img/child3.jpg";
    var x3 = Math.floor(Math.random() * canvas.width);
    var y3 = Math.floor(Math.random() * canvas.height);

    bgImg.onload = function () {
      ctx.drawImage(bgImg, 0, 0, canvas.width, canvas.height);
      img1.onload = function () {
        ctx.drawImage(img1, x1, y1, imgWidth, imgHeight);
      }
      img2.onload = function () {
        ctx.drawImage(img2, x2, y2, imgWidth, imgHeight);
      }
      img3.onload = function () {
        ctx.drawImage(img3, x3, y3, imgWidth, imgHeight);
      }
      setInterval(function () {
        ctx.globalCompositeOperation = 'source-over';
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(bgImg, 0, 0, canvas.width, canvas.height);
        x1 = x1 + Math.floor(Math.random() * 10) - 5;
        y1 = y1 + Math.floor(Math.random() * 10) - 5;
        if (x1 < 0) {
          x1 = 0;
        } else if (x1 > canvas.width - imgWidth) {
          x1 = canvas.width - imgWidth;
        }
        if (y1 < 0) {
          y1 = 0;
        } else if (y1 > canvas.height - imgHeight) {

          y1 = canvas.height - imgHeight;
        }
        ctx.drawImage(img1, x1, y1, imgWidth, imgHeight);

        x2 = x2 + Math.floor(Math.random() * 10) - 5;
        y2 = y2 + Math.floor(Math.random() * 10) - 5;
        if (x2 < 0) { x2 = 0; } else if (x2 > canvas.width - imgWidth) {
          x2 = canvas.width - imgWidth;
        }
        if (y2 < 0) { y2 = 0; } else if (y2 > canvas.height - imgHeight) {
          y2 = canvas.height - imgHeight;
        }
        ctx.drawImage(img2, x2, y2, imgWidth, imgHeight);

        x3 = x3 + Math.floor(Math.random() * 10) - 5;
        y3 = y3 + Math.floor(Math.random() * 10) - 5;
        if (x3 < 0) { x3 = 0; } else if (x3 > canvas.width - imgWidth) {
          x3 = canvas.width - imgWidth;
        }
        if (y3 < 0) { y3 = 0; } else if (y3 > canvas.height - imgHeight) {
          y3 = canvas.height - imgHeight;
        }
        ctx.drawImage(img3, x3, y3, imgWidth, imgHeight);
      }, 1000);
      
      
    }
    canvas.onmousemove = function(e) {

          // important: correct mouse position:
          var rect = this.getBoundingClientRect(),
              x = e.clientX - rect.left,
              y = e.clientY - rect.top,
              i = 0, r;

          
          while(r = rects[i++]) {
            // add a single rect to path:
            ctx.beginPath();
            ctx.rect(r.x, r.y, r.w, r.h);    
            
            // check if we hover it, fill red, if not fill it blue
            ctx.fillStyle = ctx.isPointInPath(x, y) ? "red" : "blue";
            ctx.fill();
          }

      };
    
  </script>



  <?php
  include "non-function/library_js.php"
    ?>

</body>

</html>
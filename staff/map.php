<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport"><script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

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
    #follow {
      position: absolute;
      text-align: center;
    }
  </style>

</head>

<body>

  <?php
  include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';
  ?>

  <!-- Content -->
  <main id="main" class="main">
    <div class="pagetitle" style="max-width: 1000px;margin: 0 auto;">
      <h1>Map</h1>
        <div id="status"></div>
    </div>

    <!-- News -->
    </br>
    <div class="card" style="max-width: 1000px;margin: 0 auto;">
      <div class="card-body">
        <canvas id="myCanvas"></canvas>
        </div>
    </div>
    <div id="follow" >
    <!--<img src="https://placekitten.com/96/140" /><br>Kitteh</br>-->
    </div>
    <!-- End Content -->

  </main>


  <script>

    

    /*function rgbToHex(r, g, b) {
        if (r > 255 || g > 255 || b > 255)
            throw "Invalid color component";
        return ((r << 16) | (g << 8) | b).toString(16);
    }*/

    var canvas = document.getElementById("myCanvas");
    var ctx = canvas.getContext("2d");
    canvas.width = 5000;
    canvas.height = 2000;

    var bgImg = new Image();
    bgImg.src = "assets/img/map.jpg";

    

    var images = ["assets/img/child1.jpg", "assets/img/child2.jpg","assets/img/child3.jpg"];
    var imgWidth = 200;
    var imgHeight = 200;

    bgImg.onload = function () {
    ctx.drawImage(bgImg, 0, 0, canvas.width, canvas.height);

    for (var i = 0; i < images.length; i++) {
    (function(index) {
        var img = new Image();
        img.src = images[index];
        img.onload = function() {
        console.log("Image " + index + " loaded");
        console.log(images[index]);
        
        ctx.drawImage(img, (Math.floor(Math.random() * 3501) + 500), (Math.floor(Math.random() * 151) + 750), imgWidth, imgHeight);
        };
     img.src = images[index];
    })(i); 
    }
    var coord ;
  setInterval(function () {
    ctx.globalCompositeOperation = 'source-over';

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(bgImg, 0, 0, canvas.width, canvas.height);

    for (var i = 0; i < images.length; i++) {
        (function(index) {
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
      var xIndex = (Math.floor(Math.random() * 3501) + 500);
      var yIndex = (Math.floor(Math.random() * 151) + 750);

      var img = new Image();
      img.src = images[index];
      img.onload = function () {
        ctx.drawImage(img,xIndex,yIndex,imgWidth, imgHeight);
        
      };
      function findPos(obj) {
        var curleft = 0, curtop = 0;
        if (obj.offsetParent) {
            do {
                curleft += obj.offsetLeft;
                curtop += obj.offsetTop;
            } while (obj = obj.offsetParent);
            return { x: curleft, y: curtop };
        }
        return undefined;
      }
      /*var originalValues = new Array();
        originalValues = ctx.getImageData(0,0,2500,700).data;*/
        $('#myCanvas,#follow').mousemove(function(e) {
          //var pos = findPos(this);
          var pos = findPos(this);
          var mouseX = e.pageX;
          var mouseY = e.pageY;
          //if( (xIndex- pos.x) <(e.pageX- pos.x) && (e.pageX- pos.x) < ((xIndex- pos.x)+100) && (yIndex- pos.y) < (e.pageY- pos.y) && (e.pageY- pos.y) < ((yIndex- pos.y) +100) ){
          //if( 100 < (e.pageX- pos.x) && (e.pageX- pos.x) < 200 && 100 < (e.pageY- pos.y) && (e.pageY- pos.y) < 200 ){
          if( xIndex < (mouseX) && (mouseX) < (xIndex+100) && yIndex < (mouseY) && (mouseY) <(yIndex+100)){
            $("#follow").css({
              left: e.pageX+5,
              top: e.pageY+5,
              });
            $("#follow").html("<div class=\"card\" style=\"max-width: 250px;max-height: 250px;margin: 0 auto;\"><div class=\"col-md-8\"><div class=\"card-body\"><h5 class=\"card-title\">Card with an image on left</h5><p class=\"card-text\">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p> </div> </div></div>");
            
          }else{
           
            $("#follow").html("");
          }
          var x = e.pageX - pos.x;
          var y = e.pageY - pos.y;
          var coord = "x=" + mouseX+ ", y=" + mouseY;
          coord += "x=" + (xIndex - pos.x)+ ", y=" + (yIndex- pos.y);
          var c = this.getContext('2d');
          //$('#status').html(coord + "<br>");
          
        });
    })(i); 
    }
  }, 5000);


}
    

   

  </script>



  <?php
  include "non-function/library_js.php"
    ?>

</body>

</html>
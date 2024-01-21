<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>WePark</title>
  <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
  <script>
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
  }
</script>

  <?php
  include 'non-function/library_css.php';
  ?>

<style>
    /* For screens with a maximum width of 1599px */
    @media only screen and (max-width: 1040px) {
      #pt_new {
        height: 200px;
      }
    }

    /* For screens with a minimum width of 1600px */
    @media only screen and (min-width: 1041px) {
      #pt_new {
        height: 300px;
      }
    }
  </style>

</head>

<body>

  <?php
  include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';
  ?>

  <?php
  include 'function/conn.php';

  $sql = "select * FROM news ORDER BY time DESC limit 3;";
  $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
  while ($rc = mysqli_fetch_assoc($rs)) {
    $title[] = $rc['title'];
    $content[] = $rc['content'];
    $time[] = $rc['time'];
  }

  mysqli_close($conn);
  ?>


  <!-- Content -->
  <main id="main" class="main">
    <div class="pagetitle" style="max-width: 1500px;margin: 0 auto;">
      <h1 >News &amp; Article</h1>
      <div id="google_translate_element"></div>
    </div>

    <!-- News -->
    </br><div class="card" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body">
        <h5 class="card-title">News</h5>
        <?php


        include 'function/conn.php';
        $index = ['firstNews', 'secondNews', 'thirdNews'];
        $imgPath = array();
        $sql = "SELECT * FROM `news` ORDER BY time DESC;";
        $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));

        while ($rc = mysqli_fetch_assoc($rs)) {
          array_push($imgPath, $rc['imgPath']);
        }

        echo '<div class="row">';
        for ($i = 0; $i < 3; $i++) {

          echo '
      <div class="col" style="min-width:300px">
      <div class="card">
        <img src="staff/' . $imgPath[$i] . '" class="card-img-top" alt="..." id="pt_new">
        <div class="card-body"  style="background-color: white;min-height: 200px;">
          <h5 class="card-title">';

          echo $title[$i];
          echo '</h5><p class="card-text">Latest updated ';
          echo $time[$i] . ".";
          echo '</p><a type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#' . $index[$i];
          echo '">
              View
            </a>
            <div class="modal fade" id="' . $index[$i];
          echo '" tabindex="-1">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">';
          echo $title[$i];
          echo '</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">';
          echo $content[$i];
          echo '</div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div><!-- End Vertically centered Modal-->
          </div>
        </div>
      </div>';
        }
        echo '</div>';
        ?>
      </div>
    </div>
    <!-- End News -->

    <!-- Acticle -->
    <?php
    include 'function/conn.php';
    $sql = "select count(*) as number FROM article;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $number = $rc['number'];
    $sql = "select * FROM article;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    while ($rc = mysqli_fetch_assoc($rs)) {
      $article[] = $rc['title'];
      $link[] = $rc['link'];
    }

    mysqli_close($conn);
    ?>
    <br>
    <div class="card" style="max-width: 1500px; margin: 0 auto;">
      <div class="card-body">
        <h5 class="card-title">Article</h5>
        <div class="row">
          <div class="col">
            <div class="list-group">
              <?php
              for ($i = 0; $i < $number; $i++) {
                echo   '<a href="';
                echo $link[$i];
                echo '" class="list-group-item list-group-item-action" target="_blank">';
                echo $article[$i];
                echo '</a>';
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End Content -->

  </main>


  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <?php
  include "non-function/library_js.php"
  ?>

</body>

</html>
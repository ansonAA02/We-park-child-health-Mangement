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

    .newsWidth {
        max-width: 450px;
        width: 100%;
        margin: 0 auto;
        box-sizing: border-box;
        transition: max-width 0.5s ease; /* 添加过渡效果 */
      }

      @media (max-width: 767px) {
        .newsWidth {
          max-width: 250px;
        }
      }
  </style>

</head>

<body>

  <?php
  include "function/check_login.php";
  include 'non-function/header.php';
  include 'non-function/sidebar.php';

  $pageEnglish = array(
    "News & Article"=>"News & Article",
    "News"=>"News",
    "Lastest updated"=>"Lastest updated",
    "View"=>"View",
    "Close"=>"Close",
    "Article"=>"Article"
  );

  $pageChinese = array(
    "News & Article" => "新聞與文章",
    "News" => "新聞",
    "Lastest updated" => "最新更新",
    "View" => "查看",
    "Close" => "關閉",
    "Article" => "文章"
  );
  ?>

  <?php
  include 'function/conn.php';

  $pageLanguageInnews = "news";
  $pageLanguageArticle = "news";
  $pageLanguage = $pageEnglish;
  if (isset($_SESSION['Language']) && $_SESSION['Language'] == "English") {
           $pageLanguageInnews = "news";
           $pageLanguageArticle = "article";
           $pageLanguage = $pageEnglish;
  }else  if(isset($_SESSION['Language']) && $_SESSION['Language'] == "Chinese") {
          $pageLanguageInnews = "news_traditional_chinese";
          $pageLanguageArticle ="article_traditional_chinese";
          $pageLanguage = $pageChinese;
  }

  $sql = "select * FROM $pageLanguageInnews  WHERE display_order != 4 ORDER BY display_order ASC;";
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
      <h1 ><?php echo $pageLanguage['News & Article'];?></h1>
      <div id="google_translate_element"></div>
    </div>

    <!-- News -->
    </br><div class="card" style="max-width: 1500px;margin: 0 auto;">
      <div class="card-body">
        <h5 class="card-title"><?php echo $pageLanguage['News'];?></h5>
        <?php


        include 'function/conn.php';
        $index = ['firstNews', 'secondNews', 'thirdNews',"thourth"];
        $imgPath = array();
        $sql = "select * FROM $pageLanguageInnews  WHERE display_order != 4 ORDER BY display_order ASC;";
        $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $count = mysqli_num_rows($rs); 
        while ($rc = mysqli_fetch_assoc($rs)) {
          array_push($imgPath, $rc['imgPath']);
        }

        echo '<div class="row containerNews">';
        
        for ($i = 0; $i <$count; $i++) {

          echo '
      <div class="col" style="min-width:300px">
      <div class="card newsWidth">
        <img src="staff/' . $imgPath[$i] . '" class="card-img-top" alt="..." id="pt_new">
        <div class="card-body"  style="background-color: white;min-height: 200px;">
          <h5 class="card-title">';

          echo $title[$i];
          echo "</h5><p class=card-text>{$pageLanguage['Lastest updated']}";
          echo $time[$i] . ".";
          echo '</p><a type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#' . $index[$i];
          echo '">'
          .$pageLanguage["View"].'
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">'.$pageLanguage['Close'].'</button>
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
    $sql = "select count(*) as number FROM  $pageLanguageArticle;";
    $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $rc = mysqli_fetch_assoc($rs);
    $number = $rc['number'];
    $sql = "select * FROM  $pageLanguageArticle;";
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
        <h5 class="card-title"><?php echo $pageLanguage['Article'];?></h5>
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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>WePark</title>

    <?php
  include "non-function/library_css.php"
  ?>

</head>
<style>
.ms-2,
.me-auto {
    width: 90%;
    word-wrap: break-word;
}
</style>

<body>

    <?php
  include "function/check_login.php";
  include "non-function/header.php";
  include "non-function/sidebar.php";

  //$test = $_SERVER['SCRIPT_NAME'];
  //echo "<script>alert('$test')</script>";
  ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        var storedPosition = sessionStorage.getItem('scrollPosition');

        if (storedPosition) {
            window.scrollTo(0, storedPosition);
        }


        window.addEventListener('scroll', function() {
            sessionStorage.setItem('scrollPosition', window.scrollY);
        });
    });
    </script>

    <!-- Content -->
    <main id="main" class="main">

        <div class="pagetitle">
            <h1 style="max-width: 1500px;margin: 0 auto;">News & Article</h1>
        </div><!-- End Page Title -->

        <section class="section dashboard" style="max-width: 1500px;margin: 0 auto;">

            <?php
      include 'function/conn.php';

      $sql = "select count(*) as count FROM news;";
      $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
      $rc = mysqli_fetch_assoc($rs);
      $count = $rc['count'];

      $sql = "select * FROM news ORDER BY display_order ASC, time DESC;";
      $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
      while ($rc = mysqli_fetch_assoc($rs)) {
        $title[] = $rc['title'];
        $content[] = $rc['content'];
        $id[] = $rc['id'];
        $displayOrder[] = $rc['display_order'];
      }

      mysqli_close($conn);
      ?>

            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-body" style="background-color: white;">
                            <h5 class="card-title">News</h5>
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#AddNews">
                                + Add</button>
                            <br><br>
                            <div class="list-group list-group-numbered row">
                                <ol class="list-group" id="news">
                                    <?php
                  for ($i = 0; $i < $count; $i++) {
                    echo ' 
                  
                  <li class="list-group-item d-flex justify-content-between align-items-center" id="news" name=' . $id[$i] . '> 
                    <div class="ms-2 me-auto">
                      <div class="fw-bold">
                      <a href="#">';
                      echo $title[$i] . "<b style='color: red;'>".(($displayOrder[$i] == 1||$displayOrder[$i] == 2||$displayOrder[$i] == 3)?"(Display)":"")."</b>";
                      echo '</a>
                    </div>
                    <p>';
                    echo $content[$i];
                    echo '</p></div><div>
                    <button type="button" id="button_edit" name=' . $id[$i] . ' class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modifyNews" style="display: none ;" ><i class="bi bi-pencil-square"></i></button> 
                  </div>&nbsp<div><button type="button" id="button_del" name=' . $id[$i] . ' class="btn btn-danger" style="display: none ;"><i class="bi bi-trash-fill"></i></button></div>
                  </li>';
                  }
                  ?>
                                </ol>
                            </div>

                            <!-- End Default Table Example -->
                        </div>
                    </div>
                </div>
            </div>
            <script type='text/javascript'>
            $(document).ready(function() {
                $.ajaxSetup({
                    cache: false
                });
            });

            $("li#news").mouseover(function() {
                //console.log( $(this).attr('name'));
                $('#button_del[name="' + $(this).attr('name') + '"]').show();
                $('#button_edit[name="' + $(this).attr('name') + '"]').show();
            });
            $("li#news").mouseout(function() {
                //console.log( $(this).attr('name'));
                $('#button_del[name="' + $(this).attr('name') + '"]').hide();
                $('#button_edit[name="' + $(this).attr('name') + '"]').hide();
            });
            $("button#button_edit").click(function() {
                //console.log($(this).attr('name'));          
                newsId = $(this).attr('name');
                $.ajax({
                    url: "./function/editNews.php?newsId=" + newsId,
                    method: "GET",
                    dataType: "json",
                    success: function(res) {
                        console.log(res);
                        $('input').val("");
                        $('#newsTitle').val(res[0].title);
                        $('#content').val(res[0].content);
                        $('#newsId').val(res[0].id);
                        $('#newsDisplayOrder').val(res[0].display_order);
                        $('#origialDisplayID').val(res[0].display_order);

                        //traditional chinese
                        $('#newsTitleChinese').val(res[1].title);
                        $('#contentChinese').val(res[1].content);
                        $('#newsIdTraditionalChinese').val(res[1].id);

                    },
                    error: function(err) {
                        console.log(err);
                    },
                });
            });
            $("button#button_del").click(function() {
                //console.log($(this).attr('name'));
                let text = "Are you sure to delete this news?";
                if (confirm(text) == true) {
                    newsId = $(this).attr('name');
                    $.ajax({
                        url: "./function/delNews.php?newsId=" + newsId,
                        method: "GET",
                        dataType: "json",
                        success: function(res) {},
                        error: function(err) {}
                    });
                    location.reload();
                }

            });
            </script>

            <div class="modal fade" id="modifyNews" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Modify News</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="function/modifyNews.php" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    Select the News cover to upload:
                                    <input type="file" name="fileToUpload" id="fileToUpload"
                                        accept=".JPG, .JPEG, .PNG , .GIF" class="btn btn-default"><br>
                                    Display order:
                                    <select class="form-control" style="width:200px;" id="newsDisplayOrder" name="newsDisplayOrderId">
                                      <option value="1">First</option>
                                      <option value="2">Second</option>
                                      <option value="3">Third</option>
                                      <option value="4">Hidden</option>
                                    </select>
                                    <input type="hidden" id="origialDisplayID" name="origialDisplayID" value="">
                                    <input type="hidden" id="newsId" name="newsId" value="">
                                    <input type="hidden" id="newsIdTraditionalChinese" name="newsIdTraditionalChinese"value="">
                                      

                                    <img id="blah" src="" width="400" />
                                    <script>
                                    fileToUpload.onchange = evt => {
                                        const [file] = fileToUpload.files
                                        if (file) {
                                            blah.src = URL.createObjectURL(file)
                                        }
                                    }
                                    </script>

                                </div><br />

                                <div class="form-group">
                                    <label for="newsTitle">Title(English)</label>
                                    <textarea id="newsTitle" class="form-control" name="newsTitle" cols="40" rows="5"
                                        required style="min-height: 100px;"></textarea>
                                </div><br>


                                <div class="form-group">
                                    <label for="content">Content(English)</label>
                                    <textarea id="content" class="form-control" name="content" cols="40" rows="5"
                                        required style="min-height: 100px;"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="newsTitle">Title(Chinese)</label>
                                    <textarea id="newsTitleChinese" class="form-control" name="newsTitleChinese"
                                        cols="40" rows="5" required style="min-height: 100px;"></textarea>
                                </div><br>


                                <div class="form-group">
                                    <label for="content">Content(Chinese)</label>
                                    <textarea id="contentChinese" class="form-control" name="contentChinese" cols="40"
                                        rows="5" required style="min-height: 100px;"></textarea>
                                </div>


                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save changes</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div><!-- End Vertically centered Modal-->

            <div class="modal fade" id="AddNews" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add News</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="function/addNews.php" method="POST" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="form-group">
                                    Select the News cover to upload:
                                    <input class="btn btn-default" type="file" name="fileToAdd" id="fileToAdd"
                                        accept=".JPG, .JPEG, .PNG , .GIF">
                                    <input type="hidden" name="newsDisplayOrderInadd" value="1"/>
                                    <input type="hidden" id="add" name="add" value="">
                                    <br />
                                    <img id="blah2" src="" width="400" />
                                    <script>
                                    fileToAdd.onchange = evt => {
                                        const [file] = fileToAdd.files
                                        if (file) {
                                            blah2.src = URL.createObjectURL(file)
                                        }
                                    }
                                    </script>
                                </div><br />
                                <div class="form-group">
                                    <label for="newsTitle">Title(English)</label>
                                    <textarea id="newsTitle" class="form-control" name="newsTitle" cols="40" rows="5"
                                        required style="min-height: 100px;"></textarea>
                                </div><br>


                                <div class="form-group">
                                    <label for="content">Content(English)</label>
                                    <textarea id="content" class="form-control" name="content" cols="40" rows="5"
                                        required style="min-height: 100px;"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="newsTitle">Title(Chinese)</label>
                                    <textarea id="newsTitle" class="form-control" name="newsTitleChinese" cols="40"
                                        rows="5" required style="min-height: 100px;"></textarea>
                                </div><br>


                                <div class="form-group">
                                    <label for="content">Content(Chinese)</label>
                                    <textarea id="content" class="form-control" name="contentChinese" cols="40" rows="5"
                                        required style="min-height: 100px;"></textarea>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save changes</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div><!-- End Vertically centered Modal-->


            <?php
      include 'function/conn.php';

      $sql = "select count(*) as number FROM article;";
      $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
      $rc = mysqli_fetch_assoc($rs);
      $number = $rc['number'];

      $sql = "select * FROM article ORDER BY time ASC;";
      $rs = mysqli_query($conn, $sql) or die(mysqli_error($conn));
      while ($rc = mysqli_fetch_assoc($rs)) {
        $article[] = $rc['title'];
        $link[] = $rc['link'];
        $articleId[] = $rc['id'];
      }

      mysqli_close($conn);
      ?>

            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-body" style="background-color: white;">
                            <h5 class="card-title">Article</h5>
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal"
                                data-bs-target="#AddArticle" id="addArticle">+ Add</button>
                            <br><br>
                            <div class="list-group list-group-numbered row">
                                <ol class="list-group" id="article">

                                    <?php
                  for ($i = 0; $i < $number; $i++) {
                    echo ' 
                      <li class="list-group-item d-flex justify-content-between align-items-center "  id="article" name=' . $articleId[$i] . '> 
                        <div class="ms-2 me-auto ">
                          <div class="fw-bold"><a href="#">';
                    echo $article[$i];
                    echo '</a></div>';
                    echo $link[$i];
                    echo '</div>
                      <button type="button" id="article_edit" name=' . $articleId[$i] . ' class="btn btn-warning" style="display: none ;" data-bs-toggle="modal" data-bs-target="#AddArticle" ><i class="bi bi-pencil-square"></i></button> 
                      &nbsp<button type="button" id="article_del" name=' . $articleId[$i] . ' class="btn btn-danger" style="display: none;"><i class="bi bi-trash-fill"></i></button></li>';
                  }
                  ?></ol>
                            </div>
                        </div>

                        <!-- End Default Table Example -->
                    </div>
                </div>
            </div>
            </div>

            <script type='text/javascript'>
            $("li#article").mouseover(function() {
                //console.log( $(this).attr('name'));
                $('#article_edit[name="' + $(this).attr('name') + '"]').show();
                $('#article_del[name="' + $(this).attr('name') + '"]').show();
            });
            $("li#article").mouseout(function() {
                //console.log( $(this).attr('name'));
                $('#article_edit[name="' + $(this).attr('name') + '"]').hide();
                $('#article_del[name="' + $(this).attr('name') + '"]').hide();
            });
            $("button#article_edit").click(function() {
                //console.log($(this).attr('name'));
                articleId = $(this).attr('name');
                $.ajax({
                    url: "./function/editArticle.php?articleId=" + articleId,
                    method: "GET",
                    dataType: "json",
                    success: function(res) {
                        console.log(res);
                        $('input').val("");
                        $('#articleTitle').val(res[0].title);
                        $('#link').val(res[0].link);
                        $('#articleId').val(res[0].id);

                        $('#articleTitleChinese').val(res[1].title);
                        $('#articleId_Tradition_Chinese').val(res[1].id);
                        document.forms.addArticleAction.action = './function/editArticle.php';
                        //$('#newsId').val(res[0].id);
                    },
                    error: function(err) {
                        console.log(err);
                    },
                });
            });
            $("button#article_del").click(function() {
                console.log($(this).attr('name'));
                let text = "Are you sure to delete this article?";
                if (confirm(text) == true) {
                    articleId = $(this).attr('name');
                    $.ajax({
                        url: "./function/delArticle.php?articleId=" + articleId,
                        method: "GET",
                        dataType: "json",
                        success: function(res) {},
                        error: function(err) {}
                    });
                    location.reload();
                }
            });
            $("button#addArticle").click(function() {
                $('textarea').val('');
                document.forms.addArticleAction.action = './function/addArticle.php';
            });
            </script>

            <div class="modal fade" id="AddArticle" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Article</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <form action="function/addArticle.php" id="addArticleAction" method="POST"
                            enctype="multipart/form-data">

                            <div class="modal-body">

                                <input type="hidden" id="articleId" name="articleId" value="">
                                <input type="hidden" id="articleId_Tradition_Chinese" name="articleId_Tradition_Chinese"
                                    value="">

                                <div class="form-group">
                                    <label for="articleTitle">Title(English)</label>
                                    <textarea id="articleTitle" class="form-control" name="articleTitle" cols="40"
                                        rows="5" style="min-height: 100px;"></textarea>
                                </div><br>

                                <div class="form-group">
                                    <label for="articleTitle">Title(Chinese)</label>
                                    <textarea id="articleTitleChinese" class="form-control" name="articleTitleChinese"
                                        cols="40" rows="5" style="min-height: 100px;"></textarea>
                                </div><br>

                                <div class="form-group">
                                    <label for="link">Link</label>
                                    <textarea id="link" class="form-control" name="link" cols="40" rows="5"
                                        style="min-height: 100px;"></textarea>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save changes</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </section>

    </main>
    <!-- End Content -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <?php
  include "non-function/library_js.php"
  ?>

</body>

</html>
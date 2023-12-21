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

  <!-- Content -->
  <main id="main" class="main">

    <div class="pagetitle">
      <h1 style="max-width: 1500px;margin: 0 auto;">Homepage setting</h1>
    </div><!-- End Page Title -->

    <section class="section dashboard" style="max-width: 1500px;margin: 0 auto;">



      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body" style="background-color: white;">
              <h5 class="card-title">Homepage Gamezone</h5>
              <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addGamezone"> +
                Add</button>
              <br><br>
              <div class="list-group list-group-numbered row">

                <div class="card">
                  <div class="card-body"></div>
                  <legend>position: 1</legend>
                  <img width="500" src="../assets/img/gamezoneImg1703000107.JPG" />

                </div>

              </div>

              <!-- End Default Table Example -->
            </div>
          </div>
        </div>
      </div>


      <!-- <div class="modal fade" id="modifyNews" tabindex="-1">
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
                  <input type="file" name="fileToUpload" id="fileToUpload" accept=".JPG, .JPEG, .PNG , .GIF"
                    class="btn btn-default">
                  <input type="hidden" id="newsId" name="newsId" value="">
                  <br />
                  <img id="blah" src="" width="400" />
                  <script>
                   /* fileToUpload.onchange = evt => {
                      const [file] = fileToUpload.files
                      if (file) {
                        blah.src = URL.createObjectURL(file)
                      }
                    }*/
                  </script>

                </div><br />

                <div class="form-group">
                  <label for="newsTitle">Title</label>
                  <textarea id="newsTitle" class="form-control" name="newsTitle" cols="40" rows="5" required
                    style="min-height: 100px;"></textarea>
                </div><br>


                <div class="form-group">
                  <label for="content">Content</label>
                  <textarea id="content" class="form-control" name="content" cols="40" rows="5" required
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
      </div>--><!-- End Vertically centered Modal-->

      <div class="modal fade" id="addGamezone" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Add Cover Images</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="frmAddGameZone">
              <div class="modal-body">
                <div class="form-group">
                  Select a image cover:
                  <input class="btn btn-default" type="file" name="fileToAdd" id="fileToAdd"
                    accept=".JPG, .JPEG, .PNG , .GIF">
                  <input type="hidden" id="add" name="add" value="">
                  <br />
                  <img id="blah2" src="" width="200" style="max-height: 300px;" />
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
                  <label for="title">Title</label>
                  <textarea id="title" class="form-control" name="title" cols="40" rows="3" required
                    style="min-height: 100px;"></textarea>
                </div><br>


                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea id="description" class="form-control" name="description" cols="40" rows="3" required
                    style="min-height: 100px;"></textarea>
                </div><br />


              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add</button>

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </form>
            <script>
              $(function () {

                var formAddGameZone = document.getElementById("frmAddGameZone");
                formAddGameZone.addEventListener("submit", function () {
                  alert('tes')
                  event.preventDefault(); // Prevents the form from being submitted normally

                  const formData = new FormData(formAddGameZone); // Create FormData object with form data

                  fetch('./function/add_gamezone.php', {
                    method: 'POST',
                    body: formData
                  })
                    .then(response => {
                      // Handle the response from the server
                      return response.text();
                    }).then(data => {
                      console.log(data)
                      $(".modal").modal("hide");
                    })
                    .catch(error => {
                      // Handle any errors that occur during the request
                      console.error(error);
                    });
                });
              })
            </script>
          </div>
        </div>
      </div><!-- End Vertically centered Modal-->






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
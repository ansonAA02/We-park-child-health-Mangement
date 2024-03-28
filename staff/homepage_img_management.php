<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="cache-control" content="no-cache">
  <meta http-equiv="pragma" content="no-cache">
  <meta http-equiv="expires" content="0">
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

  .caption {
    transform: translate(0, -270px);
  }

  #thumbnailsContainer {
    overflow-x: scroll;
    overflow-y: hidden;
    white-space: nowrap;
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
              <h5 class="card-title">Homepage Images</h5>

              <button style="" type="button" class="btn btn-dark" data-bs-toggle="modal"
                data-bs-target="#AddCoverImage"> +
                Add</button>
              <button style="" type="button" class="btn btn-dark" data-bs-toggle="modal"
                data-bs-target="#editCoverImageModal" id="btnEditCoverImage"> <i class="bi bi-pencil"></i>
                Edit</button>
              <button id="btnDelete" style="" type="button" class="btn btn-danger" data-bs-toggle="" data-bs-target="#">
                <i class="bi bi-trash"></i>

                Delete</button>
              <button id="btnSave" style="" type="button" class="btn btn-success" data-bs-toggle="" data-bs-target="#">
                <i class="bi bi-save"></i>
                save</button>
              <button id="btnMoveBackward" style="" type="button" class="btn btn-dark" data-bs-toggle=""
                data-bs-target="#">
                < Move Backward</button>
                  <button id="btnMoveForward" style="" type="button" class="btn btn-dark" data-bs-toggle=""
                    data-bs-target="#"> >
                    Move Forward</button>
                  <div class="card m-2 p-2">

                    <div class="card-header">
                      <div class="d-flex justify-content-center align-items-center" id="btnControl">
                        <button style="" type="button" class="btn btn-secondary m-2" id="previous">
                          < </button>
                            <div id="currentIndex"></div>
                            <button style="" type="button" class="btn btn-secondary m-2" id="next">
                              ></button>
                      </div>
                      <div class="btn-group" role="group" aria-label="Basic example">
                        <button class=" btn btn-outline-primary btnSwitchLang active" value="English">English</button>
                        <button class="btn btn-outline-primary btnSwitchLang" value="Chinese">Chinese</button>
                      </div>
                      <div class="d-flex justify-content-center align-items-center m-2 testimonial-group"
                        id="thumbnailsContainer">

                      </div>
                    </div>

                    <div class="card-body" id="imagesContainer">

                      <!-- <div> <img style="height:750px" class="w-100" src="../assets/img/gamezoneImg1703000107.JPG" />
                    <div class="caption">
                      <center>
                        <h5 style="color: #ffffff;font-size: 55px;font-weight: 700;text-shadow: 2px 2px #000001;"
                          class="caption-title"> Introducing "We Park"</h5>
                        <p style="font-size: 25px;text-shadow: 1px 1px #000001;">Encourage kids' curiosity and
                          inventiveness</p>
                        <p><a class="btn btn-lg btn-primary" href="http://www.google.com.hk" target="_blank">Learn
                            More</a></p>


                      </center>
                      <a class="btn btn-lg btn-primary m-2" href="http://www.google.com.hk" target="_blank">Edit</a>
                    </div>
                  </div>-->
                    </div>
                    <script>

                    </script>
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

        <div class="modal fade" id="AddCoverImage" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Add Cover Images</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form id="addNewCoverImage">
                <div class="modal-body">
                  <div class="form-group">
                    Select a image cover:
                    <input class="btn btn-default" type="file" name="fileToAdd" id="fileToAdd"
                      accept=".JPG, .JPEG, .PNG , .GIF" required>
                    <input type="hidden" id="add" name="add" value="">
                    <br />
                    <img id="blah" src="" width="200" style="max-height: 300px;" />
                    <script>
                      fileToAdd.onchange = evt => {
                        const [file] = fileToAdd.files
                        if (file) {
                          blah.src = URL.createObjectURL(file)
                        }
                      }
                    </script>
                  </div><br />
                  <div class="form-group row">
                    <div class="col">
                      <label for="addTitleEng">Title(English)</label>
                      <textarea id="addTitleEng" class="form-control" name="addTitleEng" cols="40" rows="3" required
                        style="min-height: 100px;"></textarea>
                    </div>
                    <div class="col">
                      <label for="addTitleChi">Title (Chinese)</label>
                      <textarea id="addTitleChi" class="form-control" name="addTitleChi" cols="40" rows="3" required
                        style="min-height: 100px;"></textarea>
                    </div>
                  </div><br>


                  <div class="form-group row">
                    <div class="col">
                      <label for="addDescriptionEng">Description(English)</label>
                      <textarea id="addDescriptionEng" class="form-control" name="addDescriptionEng" cols="40" rows="3"
                        required style="min-height: 100px;"></textarea>
                    </div>
                    <div class="col">
                      <label for="addDescriptionChi">Description(Chinese)</label>
                      <textarea id="addDescriptionChi" class="form-control" name="addDescriptionChi" cols="40" rows="3"
                        required style="min-height: 100px;"></textarea>
                    </div>
                  </div><br />
                  <div class="form-group row">
                    <div class="col">
                      <label for="addButtonTextEng">Button Text(English)</label>
                      <input type="text" id="addButtonTextEng" class="form-control" name="addButtonTextEng" cols="10"
                        rows="5" required />
                    </div>
                    <div class="col">
                      <label for="addButtonTextChi">Button Text(Chinses)</label>
                      <input type="text" id="addButtonTextChi" class="form-control" name="addButtonTextChi" cols="10"
                        rows="5" required />
                    </div>
                  </div><br />
                  <div class="form-group">
                    <label for="addButtonLink">Button Link</label>
                    <textarea id="addButtonLink" class="form-control" name="addButtonLink" cols="10" rows="3" required
                      style=""></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Add</button>

                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>

            </div>
          </div>
        </div><!-- End Vertically centered Modal-->

        <div class="modal fade" id="editCoverImageModal" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Edit Cover Images</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form id="editCoverImage">
                <div class="modal-body">
                  <div class="form-group">
                    Select a image cover:
                    <input class="btn btn-default" type="file" name="editFileToAdd" id="editFileToAdd"
                      accept=".JPG, .JPEG, .PNG , .GIF">
                    <br />
                    <img id="editBlah" src="" width="200" style="max-height: 300px;" />
                    <script>
                      editFileToAdd.onchange = evt => {
                        const [file] = editFileToAdd.files
                        if (file) {
                          editBlah.src = URL.createObjectURL(file)
                        }
                      }
                    </script>
                  </div><br />
                  <div class="form-group">
                    <div class="row">
                      <div class="col">
                        <label for="editTitle">Title</label>
                        <textarea id="editTitleEng" class="form-control col" name="editTitleEng" cols="40" rows="3"
                          required style="min-height: 100px;"></textarea>
                      </div>
                      <div class="col">
                        <label for="editTitleChi">Title (Chinese)</label>
                        <textarea id="editTitleChi" class="form-control col" name="editTitleChi" cols="40" rows="3"
                          required style="min-height: 100px;"></textarea>
                      </div>
                    </div><br>


                    <div class="form-group">
                      <div class="row">
                        <div class="col">
                          <label for="editDescriptionEng">Description</label>
                          <textarea id="editDescriptionEng" class="form-control" name="editDescriptionEng" cols="40"
                            rows="3" required style="min-height: 100px;"></textarea>
                        </div>
                        <div class="col">
                          <label for="editDescriptionChi">Description(Chinese)</label>
                          <textarea id="editDescriptionChi" class="form-control" name="editDescriptionChi" cols="40"
                            rows="3" required style="min-height: 100px;"></textarea>
                        </div>
                      </div>
                    </div><br />
                    <div class="form-group">
                      <div class="row">
                        <div class="col">
                          <label for="editButtonTextEng">Button Text</label>
                          <input type="text" id="editButtonTextEng" class="form-control" name="editButtonTextEng"
                            cols="10" rows="5" required style="" />
                        </div>
                        <div class="col">
                          <label for="editButtonTextChi">Button Text(Chinese)</label>
                          <input type="text" id="editButtonTextChi" class="form-control" name="editButtonTextChi"
                            cols="10" rows="5" required style="" />
                        </div>

                      </div>
                    </div><br />
                    <div class="form-group">
                      <label for="editButtonLink">Button Link</label>
                      <textarea id="editButtonLink" class="form-control" name="editButtonLink" cols="10" rows="3"
                        required style=""></textarea>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
              </form>

            </div>
          </div>
        </div><!-- End Vertically centered Modal-->




    </section>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        var homepage_img_infos;
        var added_img_sequence = [];
        var language = "English";
        var imagesContainer = document.getElementById("imagesContainer")
        var thumbnailsContainer = document.getElementById("thumbnailsContainer");
        var btnPrevious = document.getElementById("previous");
        var btnNext = document.getElementById("next")
        var btnDelete = document.getElementById("btnDelete");
        var btnSave = document.getElementById("btnSave")
        var btnEditCurrentCoverImage = document.getElementById("btnEditCoverImage");
        var btnMoveBackward = document.getElementById("btnMoveBackward")
        var btnMoveForward = document.getElementById("btnMoveForward")
        var currentPos = 0;
        var currentIndex = document.getElementById("currentIndex")
        var formAddCoverImage = document.getElementById("addNewCoverImage");

        //~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~edit form~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~->
        var editBlah = document.getElementById("editBlah");
        var editTitle = document.getElementById("editTitle");
        var editDescription = document.getElementById("editDescription")
        var editButtonText = document.getElementById("editButtonText")
        var editButtonLink = document.getElementById("editButtonLink")
        var formEditCoverImage = document.getElementById("editCoverImage");

        function handleSwitchLang(e) {
          document.querySelectorAll(".btnSwitchLang").forEach(function (btn) {
            btn.classList.remove("active")
          })
          e.target.classList.add("active")
          language = e.target.value;
          setMainCover();
        }
        document.querySelectorAll(".btnSwitchLang").forEach(function (btn) {
          btn.addEventListener('click', handleSwitchLang);
        });
        btnMoveBackward.addEventListener("click", function () {
          if (currentPos - 1 >= 0) {
            swapJson(currentPos - 1)
          }
        })
        btnMoveForward.addEventListener("click", function () {
          if (currentPos + 1 < homepage_img_infos.length) {
            swapJson(currentPos + 1)
          }
        })
        btnDelete.addEventListener("click", function () {
          var sequenceToBeDeleted = homepage_img_infos[currentPos].sequence;
          var indexOfSequenceToBeDeleted = added_img_sequence.indexOf(sequenceToBeDeleted)
          if (indexOfSequenceToBeDeleted !== -1) {
            added_img_sequence.splice(indexOfSequenceToBeDeleted, 1)
          }
          homepage_img_infos.splice(currentPos, 1);
          if (currentPos > homepage_img_infos.length - 1) {
            currentPos = homepage_img_infos.length - 1;
          }
          setup();
        })

        btnEditCurrentCoverImage.addEventListener("click", function () {
          //console.log(currentPos);
          const { sequence, buttonLink, img_path } = homepage_img_infos[currentPos];
          const { English: { title: titleEng, buttonText: buttonTextEng, description: descriptionEng },
            Chinese: { title: titleChi, buttonText: buttonTextChi, description: descriptionChi } } = homepage_img_infos[currentPos];

          //console.log(img_path)
          if (typeof img_path === "object") {
            editBlah.src = URL.createObjectURL(img_path);
          } else {
            editBlah.src = "../" + img_path;
          }
          editTitleEng.value = titleEng;
          editDescriptionEng.value = descriptionEng;
          editButtonTextEng.value = buttonTextEng
          editTitleChi.value = titleChi;
          editDescriptionChi.value = descriptionChi;
          editButtonTextChi.value = buttonTextChi;
          editButtonLink.value = buttonLink

        })

        formEditCoverImage.addEventListener("submit", function (e) {
          e.preventDefault()
          if (this.checkValidity()) {
            $(".modal").modal("hide");
            var editFileToAdd = document.getElementById("editFileToAdd")
            const [file] = editFileToAdd.files;
            //console.log(editFileToAdd.files)
            if (file) {
              homepage_img_infos[currentPos].img_path = file;
              if (!added_img_sequence.includes(currentPos)) {
                added_img_sequence.push(homepage_img_infos[currentPos].sequence)
              }
            }
            console.log(homepage_img_infos[currentPos]);
           // homepage_img_infos[currentPos].title = editTitle.value;
            homepage_img_infos[currentPos].buttonLink = editButtonLink.value;
            homepage_img_infos[currentPos]["English"].title = editTitleEng.value;
            homepage_img_infos[currentPos]["English"].description = editDescriptionEng.value;
            homepage_img_infos[currentPos]["English"].buttonText = editButtonTextEng.value;
            homepage_img_infos[currentPos]["Chinese"].title = editTitleChi.value;
            homepage_img_infos[currentPos]["Chinese"].description = editDescriptionChi.value;
            homepage_img_infos[currentPos]["Chinese"].buttonText = editButtonTextChi.value;
            setup()
            this.reset();
          }
        })

        btnSave.addEventListener("click", function () {
          var data = new FormData();
          data.append("homepage_img_infos", JSON.stringify(homepage_img_infos));
          data.append("added_img_sequence", JSON.stringify(added_img_sequence))
          var postImg;
          for (var homepage_img_info of homepage_img_infos) {
            if (typeof homepage_img_info.img_path === "object") {
              var img = data.append(homepage_img_info.sequence, homepage_img_info.img_path)
            }
          }

          fetch("./function/update_homepage_img.php", {
            method: "POST",
            body: data
          }).then((res) => res.text()).then((data) => {
            //console.log(data)
            alert("Homepage cover image has been saved!");
            $(".modal").modal("hide");
            location.reload();
          })
        })


        formAddCoverImage.addEventListener("submit", function (e) {
          e.preventDefault();
          if (formAddCoverImage.checkValidity()) {
            create_homepage_img_info();
            formAddCoverImage.reset();
            blah.src = ""
            $(".modal").modal("hide");
          }
        })

        btnPrevious.addEventListener("click", function () {
          var dataNo = homepage_img_infos.length;
          var currentThumbnailsContainer = thumbnailsContainer.getElementsByTagName("img")[currentPos];
          currentThumbnailsContainer.classList.add("opacity-25")
          currentPos--;
          currentPos = ((currentPos % dataNo) + dataNo) % dataNo;
          var nextCurrentThumbnailsContainer = thumbnailsContainer.getElementsByTagName("img")[currentPos];
          nextCurrentThumbnailsContainer.classList.remove("opacity-25")
          setup()
        })

        btnNext.addEventListener("click", function () {
          var dataNo = homepage_img_infos.length;
          var currentThumbnailsContainer = thumbnailsContainer.getElementsByTagName("img")[currentPos];
          currentThumbnailsContainer.classList.add("opacity-25")
          currentPos++;
          currentPos = currentPos % dataNo;
          var nextCurrentThumbnailsContainer = thumbnailsContainer.getElementsByTagName("img")[currentPos];
          nextCurrentThumbnailsContainer.classList.remove("opacity-25")
          setup()
        })



        function create_homepage_img_info() {
          var newSequence = Math.max(...Array.from(homepage_img_infos, img => img.sequence)) + 1;
          const [file] = fileToAdd.files;
          var buttonLink = document.getElementById("addButtonLink").value;

          var titleEng = document.getElementById("addTitleEng").value;
          var descriptionEng = document.getElementById("addDescriptionEng").value;
          var buttonTextEng = document.getElementById("addButtonTextEng").value;

          var titleChi = document.getElementById("addTitleChi").value;
          var descriptionChi = document.getElementById("addDescriptionChi").value;
          var buttonTextChi = document.getElementById("addButtonTextChi").value;


          homepage_img_infos.push({
            "sequence": newSequence,
            "buttonLink": buttonLink,
            "img_path": file,
            "English":
            {
              "title": titleEng,
              "description": descriptionEng,
              "buttonText": buttonTextEng
            }
            ,
            "Chinese": {
              "title": titleChi,
              "description": descriptionChi,
              "buttonText": buttonTextChi
            }
          })
          added_img_sequence.push(newSequence);
          setup();
          //console.log(newSequence)
        }
        function get_json_data() {
          fetch("../function/homepage_img.json", {
            cache: 'no-cache'
          })
            .then((res) => res.json())
            .then((data) => {
              homepage_img_infos = data;
              //console.log(data)
              setup();
            });
        }

        function setup() {
          homepage_img_infos.sort((a, b) => a.sequence - b.sequence)
          imagesContainer.innerHTML = "";
          thumbnailsContainer.innerHTML = "";
          currentIndex.textContent = currentPos + 1
          setThumbnail()
          setMainCover()
        }

        function setThumbnail() {
          // Create the img element
          for (homepage_img_info of homepage_img_infos) {
            var img = document.createElement("img")
            const { img_path } = homepage_img_info;

            if (typeof img_path === "object") {
              img.src = URL.createObjectURL(img_path);

            } else {
              img.src = '../' + img_path;
            }

            img.style.width = '185px';
            //img.style.height = '100px';
            img.className = 'thumbnail mx-2 opacity-25';
            // Append the img element to a parent element
            thumbnailsContainer.appendChild(img);


          }
          var currentThumbnailsContainer = thumbnailsContainer.getElementsByTagName("img")[currentPos];
          currentThumbnailsContainer.classList.remove("opacity-25")
        }



        function setMainCover() {
          imagesContainer.innerHTML = "";
          const homepage_img_info = homepage_img_infos[currentPos];
          const { sequence, img_path, buttonLink } = homepage_img_info;
          const { title, description, buttonText } = homepage_img_info[language]
          // Create the <img> element
          const divElement = document.createElement('div');
          const imgElement = document.createElement('img');
          //imgElement.setAttribute('style', 'height:750px');
          imgElement.setAttribute('class', 'w-100');
          if (typeof img_path === "object") {
            imgElement.setAttribute('src', URL.createObjectURL(img_path));

          } else {
            imgElement.setAttribute('src', '../' + img_path);
          }

          // Create the <div> element with class "caption"
          const captionDiv = document.createElement('div');
          captionDiv.setAttribute('class', 'caption');
          // Create the <center> element
          const centerElement = document.createElement('center');

          // Create the <h5> element
          const titleElement = document.createElement('h5');
          titleElement.setAttribute('style', 'color: #ffffff;font-size: 40px;font-weight: 700;text-shadow: 2px 2px #000001;');
          titleElement.setAttribute('class', 'caption-title');
          titleElement.textContent = title;

          // Create the <p> element
          const pDescription = document.createElement('p');
          pDescription.classList.add('text-white')
          pDescription.setAttribute('style', 'font-size: 25px;text-shadow: 1px 1px #000001;');
          pDescription.textContent = description;

          // Create the first <a> element
          const aButtonLink = document.createElement('a');
          aButtonLink.setAttribute('class', 'btn btn-lg btn-primary');
          aButtonLink.setAttribute('href', buttonLink);
          aButtonLink.setAttribute('target', '_blank');
          aButtonLink.textContent = buttonText;

          centerElement.appendChild(titleElement);
          centerElement.appendChild(pDescription);
          centerElement.appendChild(aButtonLink);
          captionDiv.appendChild(centerElement);
          divElement.appendChild(imgElement);
          divElement.appendChild(captionDiv);

          // Append the <div> element to the desired parent element in the DOM
          imagesContainer.append(divElement)
        }

        function swapJson(indexToBeSwaped) {
          if (typeof homepage_img_infos[currentPos].img_path === "object") {
            var indexOfAddedImg = added_img_sequence.indexOf(homepage_img_infos[currentPos].sequence)
            added_img_sequence[indexOfAddedImg] = homepage_img_infos[indexToBeSwaped].sequence
          }
          if (typeof homepage_img_infos[indexToBeSwaped].img_path === "object") {
            var indexOfAddedImg = added_img_sequence.indexOf(homepage_img_infos[indexToBeSwaped].sequence)
            added_img_sequence[indexOfAddedImg] = homepage_img_infos[currentPos].sequence
          }
          var tmpSequence = homepage_img_infos[currentPos].sequence;
          homepage_img_infos[currentPos].sequence = homepage_img_infos[indexToBeSwaped].sequence;
          homepage_img_infos[indexToBeSwaped].sequence = tmpSequence;
          currentPos = indexToBeSwaped;
          setup();
        }
        get_json_data();
      })
    </script>
  </main>
  <!-- End Content -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <?php
  include "non-function/library_js.php"
    ?>

</body>

</html>
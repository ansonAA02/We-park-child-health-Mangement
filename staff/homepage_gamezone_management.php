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


              <button style="" type="button" class="btn btn-dark" data-bs-toggle="modal"
                data-bs-target="#addGamezoneModal">
                +
                Add</button>
              <button style="" type="button" class="btn btn-dark" data-bs-toggle="modal"
                data-bs-target="#editGamezoneModal" id="btnEditGamezone"> + Edit</button>

              <button id="btnDelete" style="" type="button" class="btn btn-dark" data-bs-toggle="" data-bs-target="#"> +
                Delete</button>
              <button id="btnSave" style="" type="button" class="btn btn-dark" data-bs-toggle="" data-bs-target="#"> +
                save</button>
              <button id="btnMoveBackward" style="" type="button" class="btn btn-dark" data-bs-toggle=""
                data-bs-target="#"> +
                Move Backward</button>
              <button id="btnMoveForward" style="" type="button" class="btn btn-dark" data-bs-toggle=""
                data-bs-target="#"> +
                Move Forward</button>



              <!--edit current gamezone-->
              <div class="modal fade" id="editGamezoneModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Gamezone Information</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="formEditGamezone">
                      <div class="modal-body">
                        <div class="form-group">
                          Select a Image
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
                        <div class="form-group row">
                          <div class="col">
                            <label for="editTitleEng">Title</label>
                            <textarea id="editTitleEng" class="form-control" name="editTitleEng" cols="40" rows="5"
                              required style="min-height: 100px;"></textarea>
                          </div>
                          <div class="col">
                            <label for="editTitleChi">Title(Chinese)</label>
                            <textarea id="editTitleChi" class="form-control" name="editTitleChi" cols="40" rows="5"
                              required style="min-height: 100px;"></textarea>
                          </div>
                        </div><br>


                        <div class="form-group row">
                          <div class="col">
                            <label for="editDescriptionEng">Description</label>
                            <textarea id="editDescriptionEng" class="form-control" name="editDescriptionEng" cols="40"
                              rows="5" required style="min-height: 100px;"></textarea>
                          </div>
                          <div class="col">
                            <label for="editDescriptionChi">Description</label>
                            <textarea id="editDescriptionChi" class="form-control" name="editDescriptionChi" cols="40"
                              rows="5" required style="min-height: 100px;"></textarea>
                          </div>
                        </div><br />
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      </div>
                    </form>

                  </div>
                </div>
              </div><!-- End Vertically centered Modal-->
              <br><br>
              <div class="card">
                <div class="">
                  <h3 class="m-2">
                  </h3>

                  <div class="d-flex justify-content-center align-items-center" id="btnControl">
                    <button style="" type="button" class="btn btn-secondary m-2" id="previous">
                      < </button>
                        <div id="currentIndex"></div>
                        <button style="" type="button" class="btn btn-secondary m-2" id="next">></button>
                  </div>
                  <div class="btn-group" role="group" aria-label="Basic example">
                    <button class=" btn btn-outline-primary btnSwitchLang active" value="English">English</button>
                    <button class="btn btn-outline-primary btnSwitchLang" value="Chinese">Chinese</button>
                  </div>
                </div>
                <div class="card-body">
                  <div class="d-flex justify-content-center" id="divDisplayCurrent">

                  </div>
                </div>
                <!-- End Default Table Example -->
              </div>

              <div class="card">

                <center>
                  <p class="h3 m-2">Preview</p>
                </center>

                <div class="card-body">
                  <div class="row" id="gamezone_row">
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

        <div class="modal fade" id="addGamezoneModal" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Add Cover Images</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form id="formAddGameZone">
                <div class="modal-body">
                  <div class="form-group">
                    Select a image cover:
                    <input class="btn btn-default" type="file" name="fileToAdd" id="fileToAdd"
                      accept=".JPG, .JPEG, .PNG , .GIF">
                    <input type="hidden" id="add" name="add" value="">
                    <br />
                    <img id="addBlah" src="" width="200" style="max-height: 300px;" />
                    <script>
                      fileToAdd.onchange = evt => {
                        const [file] = fileToAdd.files
                        if (file) {
                          addBlah.src = URL.createObjectURL(file)
                        }
                      }
                    </script>
                  </div><br />
                  <div class="form-group row">
                    <div class="col">
                      <label for="addTitleEng">Title</label>
                      <textarea class="form-control" name="addTitleEng" id="addTitleEng" cols="40" rows="5" required
                        style="min-height: 100px;"></textarea>
                    </div>
                    <div class="col">
                      <label for="addTitleChi">Title(Chinese)</label>
                      <textarea class="form-control" name="addTitleChi" id="addTitleChi" cols="40" rows="5" required
                        style="min-height: 100px;"></textarea>
                    </div>
                  </div><br>


                  <div class="form-group row">
                    <div class="col">
                      <label for="addDescriptionEng">Description</label>
                      <textarea class="form-control" name="addDescriptionEng" id="addDescriptionEng" cols="40" rows="5" required
                        style="min-height: 100px;"></textarea>
                    </div>
                    <div class="col">
                      <label for="addDescriptionChi">Description(Chinese)</label>
                      <textarea class="form-control" name="addDescriptionChi" id="addDescriptionChi" cols="40" rows="5" required
                        style="min-height: 100px;"></textarea>
                    </div>
                  </div><br />


                </div>

                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Add</button>

                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
              <script>
                $(function () {
                  var currentPos = 0;
                  var gamezones = [];
                  var added_img_sequence = [];
                  var btnPrevious = document.getElementById("previous");
                  var btnNext = document.getElementById("next")
                  var btnDelete = document.getElementById("btnDelete");
                  var btnSave = document.getElementById("btnSave")
                  var btnMoveBackward = document.getElementById("btnMoveBackward");
                  var btnMoveForward = document.getElementById("btnMoveForward");
                  var btnEditGamezone = document.getElementById("btnEditGamezone");
                  var formEditGamezone = document.getElementById("formEditGamezone");
                  var formAddGameZone = document.getElementById("formAddGameZone");
                  var language = "English";
                  $(".modal").on("hidden.bs.modal", function () {
                    this.querySelector("form").reset();
                    this.querySelector("img").src = "";
                    this.querySelector("input").value = "";
                  })

                  function handleSwitchLang(e) {
                    document.querySelectorAll(".btnSwitchLang").forEach(function (btn) {
                      btn.classList.remove("active")
                    })
                    e.target.classList.add("active")
                    language = e.target.value;
                    setup()
                  }
                  document.querySelectorAll(".btnSwitchLang").forEach(function (btn) {
                    btn.addEventListener('click', handleSwitchLang);
                  });

                  btnDelete.addEventListener("click", function () {
                    var sequenceToBeDeleted = gamezones[currentPos].sequence;
                    var indexOfSequenceToBeDeleted = added_img_sequence.indexOf(sequenceToBeDeleted)
                    if (indexOfSequenceToBeDeleted !== -1) {
                      added_img_sequence.splice(indexOfSequenceToBeDeleted, 1)
                    }
                    gamezones.splice(currentPos, 1);
                    if (currentPos > gamezones.length - 1) {
                      currentPos = gamezones.length - 1;
                    }
                    setup();

                  })
                  btnMoveForward.addEventListener("click", function () {
                    if (currentPos + 1 < gamezones.length) {
                      swapJson(currentPos + 1);
                      setup();
                    }
                  })
                  btnMoveBackward.addEventListener("click", function () {
                    if (currentPos - 1 >= 0) {
                      swapJson(currentPos - 1);
                      setup();
                    }
                  })
                  btnEditGamezone.addEventListener("click", function () {
                    var game_zone = gamezones[currentPos];
                    var editBlah = document.getElementById("editBlah")
                    var editTitleEng = document.getElementById("editTitleEng");
                    var editDescriptionEng = document.getElementById("editDescriptionEng");
                    var editTitleChi = document.getElementById("editTitleChi");
                    var editDescriptionChi = document.getElementById("editDescriptionChi");
                    var gamezone = gamezones[currentPos];
                    const { img_path, English: { title: titleEng, description: descriptionEng }, Chinese:{ title: titleChi, description: descriptionChi }
                  } = gamezone;

                  if (typeof gamezone.img_path === "object")
                    editBlah.setAttribute("src", URL.createObjectURL(img_path))
                  else {
                    editBlah.setAttribute("src", "../" + img_path)
                  }
                  editTitleEng.value = titleEng;
                  editDescriptionEng.value = descriptionEng
                  editTitleChi.value = titleChi;
                  editDescriptionChi.value = descriptionChi;
                })
                formEditGamezone.addEventListener("submit", function (e) {
                  e.preventDefault();
                  if (this.checkValidity()) {
                    var title = document.getElementById("editTitle");
                    var description = document.getElementById("editDescription");

                    gamezones[currentPos].title = title.value;
                    gamezones[currentPos].description = description.value;
                    var editFileToAdd = document.getElementById("editFileToAdd")

                    const [file] = editFileToAdd.files;
                    if (file) {
                      gamezones[currentPos].img_path = file;
                      if (!added_img_sequence.includes(currentPos)) {
                        added_img_sequence.push(gamezones[currentPos].sequence)
                      }
                    }

                    setup()
                    $(".modal").modal("hide")
                  }
                })
                get_data();
                function get_data() {
                  fetch("../function/game_zone.json", { cache: "no-cache" })
                    .then((res) => res.json())
                    .then((data) => {
                      sortedData = data.sort((a, b) => a.sequence - b.sequence)
                      gamezones = sortedData;
                      setup()

                    })
                    .catch((error) => {
                      console.log("An error occurred:", error);
                    });
                }
                btnPrevious.addEventListener("click", function () {
                  var dataNo = gamezones.length;
                  currentPos--;
                  currentPos = ((currentPos % dataNo) + dataNo) % dataNo;
                  setup()
                })

                btnNext.addEventListener("click", function () {
                  var dataNo = gamezones.length;
                  currentPos++;
                  currentPos = ((currentPos % dataNo) + dataNo) % dataNo;
                  setup()
                })
                btnSave.addEventListener("click", function () {
                  var data = new FormData();
                  data.append("gamezones", JSON.stringify(gamezones));
                  data.append("added_img_sequence", JSON.stringify(added_img_sequence))
                  var postImg;
                  for (var game_zone of gamezones) {
                    if (typeof game_zone.img_path === "object") {
                      var img = data.append(game_zone.sequence, game_zone.img_path)
                    }
                  }

                  fetch("./function/update_gamezone.php", {
                    method: "POST",
                    body: data
                  }).then((res) => res.text()).then((data) => {
                    console.log(data)
                    $(".modal").modal("hide");

                  })
                })
                function setup() {
                  var currentIndex = document.getElementById("currentIndex");
                  currentIndex.textContent = gamezones.length === 0 ? "0 Game Zone" : currentPos + 1;
                  gamezones.sort((a, b) => a.sequence - b.sequence)
                  setupPreview();
                  setCurrentImage();
                }

                function setupPreview() {
                  var container = document.getElementById("gamezone_row")
                  container.innerHTML = "";
                  container.classList.add("justify-content-center")
                  for (var gamezone of gamezones) {
                    console.log()
                    const { img_path } = gamezone;
                    const { title, description } = gamezone[language];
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
                    if (typeof gamezone.img_path === "object") {
                      img.setAttribute('src', URL.createObjectURL(gamezone.img_path));

                    } else {
                      img.setAttribute('src', '../' + gamezone.img_path);
                    }
                    img.classList.add('card-img-top');
                    img.alt = '...';
                    img.id = 'pt_child';
                    img.minWidth = "320px"
                    var cardBodyDiv = document.createElement('div');
                    cardBodyDiv.classList.add('card-body');
                    cardBodyDiv.style.backgroundColor = 'white';

                    //cardBodyDiv.style.width = '340px';

                    cardBodyDiv.style.minHeight = '200px';

                    var cardTitle = document.createElement('h5');
                    cardTitle.classList.add('card-title');
                    cardTitle.textContent = title;

                    var cardText = document.createElement('p');
                    cardText.classList.add('card-text');
                    cardText.textContent = description;
                    // Build the DOM structure
                    cardBodyDiv.appendChild(cardTitle);
                    cardBodyDiv.appendChild(cardText);

                    cardDiv.appendChild(img);
                    cardDiv.appendChild(cardBodyDiv);

                    colDiv.appendChild(cardDiv);
                    //container
                    container.appendChild(colDiv)
                  }
                }
                function setCurrentImage() {
                  var gamezone = gamezones[currentPos];
                  const { img_path } = gamezone;
                  const { title, description } = gamezone[language];
                  var imgElement = document.createElement("img")
                  var container = document.getElementById("divDisplayCurrent")
                  container.innerHTML = "";
                  container.classList.add("justify-content-center")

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
                  if (typeof gamezone.img_path === "object") {
                    img.setAttribute('src', URL.createObjectURL(img_path));
                  } else {
                    img.setAttribute('src', '../' + img_path);
                  }

                  img.classList.add('card-img-top');
                  img.alt = '...';
                  img.id = 'pt_child';
                  img.minWidth = "320px"
                  var cardBodyDiv = document.createElement('div');
                  cardBodyDiv.classList.add('card-body');
                  cardBodyDiv.style.backgroundColor = 'white';

                  //cardBodyDiv.style.width = '340px';

                  cardBodyDiv.style.minHeight = '200px';

                  var cardTitle = document.createElement('h5');
                  cardTitle.classList.add('card-title');
                  cardTitle.textContent = title;

                  var cardText = document.createElement('p');
                  cardText.classList.add('card-text');
                  cardText.textContent = description;
                  // Build the DOM structure
                  cardBodyDiv.appendChild(cardTitle);
                  cardBodyDiv.appendChild(cardText);

                  cardDiv.appendChild(img);
                  cardDiv.appendChild(cardBodyDiv);

                  colDiv.appendChild(cardDiv);
                  //container
                  container.appendChild(colDiv)

                }
                formAddGameZone.addEventListener("submit", function (e) {
                  event.preventDefault(); // Prevents the form from being submitted normally
                  if (this.checkValidity()) {
                    console.log(gamezones)
                    var newSequence = Math.max(...Array.from(gamezones, gamezone => gamezone.sequence)) + 1;
                    var titleEng = document.getElementById("addTitleEng").value;
                    var descriptionEng = document.getElementById("addDescriptionEng").value;
                    var titleChi = document.getElementById("addTitleChi").value;
                    var descriptionChi = document.getElementById("addDescriptionChi").value;
                    const [file] = document.getElementById("fileToAdd").files;
                    console.log(newSequence)
                    gamezones.push(
                      {
                        "sequence": newSequence,
                        "img_path": file,
                        "English": {
                          "title": titleEng,
                          "description": descriptionEng
                        },
                        "Chinese": {
                          "title": titleChi,
                          "description": descriptionChi
                        }

                      }
                    )
                    added_img_sequence.push(newSequence);
                    currentPos = gamezones.length - 1;
                    setup();
                    this.reset();
                    $(".modal").modal("hide")
                  }
                });
                function swapJson(indexToBeSwaped) {
                  if (typeof gamezones[currentPos].img_path === "object") {
                    var indexOfAddedImg = added_img_sequence.indexOf(gamezones[currentPos].sequence)
                    added_img_sequence[indexOfAddedImg] = gamezones[indexToBeSwaped].sequence
                  }
                  if (typeof gamezones[indexToBeSwaped].img_path === "object") {
                    var indexOfAddedImg = added_img_sequence.indexOf(gamezones[indexToBeSwaped].sequence)
                    added_img_sequence[indexOfAddedImg] = gamezones[currentPos].sequence;
                  }
                  var tmpSequence = gamezones[currentPos].sequence;
                  gamezones[currentPos].sequence = gamezones[indexToBeSwaped].sequence;
                  gamezones[indexToBeSwaped].sequence = tmpSequence;
                  currentPos = indexToBeSwaped;
                }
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
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WePark</title>
    <link rel="icon" type="image/gif" href="assets/img/logo.svg">

    <!-- Bootstrap 4.6 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <!-- Jquery -->


    <style>
        #password-strength-status {
            padding: 5px 10px;
            border-radius: 4px;
            margin-top: 5px;
        }

        .medium-password {
            background-color: #fd0;
        }

        .weak-password {
            background-color: #FBE1E1;
        }

        .strong-password {
            background-color: #D5F9D5;
        }
        
    </style>
    <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
    <script type="text/javascript">
        function checkPasswordStrength() {
            var number = /([0-9])/;
            var alphabets = /([a-zA-Z])/;
            var special_characters = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;
            var password = $('#pw').val().trim();
            if (password.length < 6) {
                $('#password-strength-status').removeClass();
                $('#password-strength-status').addClass('weak-password');
                $('#password-strength-status').html("Weak (should be at least 6 characters.)");
                $(":submit").attr("disabled", true);

            } else {
                if (password.match(number) && password.match(alphabets) && password.match(special_characters)) {
                    $('#password-strength-status').removeClass();
                    $('#password-strength-status').addClass('strong-password');
                    $('#password-strength-status').html("Strong");
                    $(":submit").removeAttr("disabled");
                } else {
                    $('#password-strength-status').removeClass();
                    $('#password-strength-status').addClass('medium-password');
                    $('#password-strength-status').html("Medium (should include alphabets, numbers and special characters.)");
                    $(":submit").attr("disabled", true);
                }
            }
        }

        function myFunction() {
            var x = document.getElementById("pw");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#organization_info").hide();
            $("#organization").click(function() {
                $("#organization_info").show();
                $("#firstName_info").hide();
                $("#lastName_info").hide();
                $("#gender_info").hide();

                $("#organization_name").attr('required','required');
                $("#first_name").removeAttr('required','required');
                $("#last_name").removeAttr('required','required');
            });
            $("#public_user").click(function() {
                $("#organization_info").hide();
                $("#firstName_info").show();
                $("#lastName_info").show();
                $("#gender_info").show();

                $("#organization_name").removeAttr('required','required');
                $("#first_name").attr('required','required');
                $("#last_name").attr('required','required');
            });
        });
    </script>

    <title>Wepark</title>
</head>

<body>
    <!-- Navbar -->

    <nav class="navbar navbar-light mb-5 border-bottom">
        <a href="index.html" class="btn" style=" color:black;" role="button" aria-pressed="true"><i class="bi bi-arrow-left"></i></a>
        <a class="navbar-brand mx-auto" href="#">
            WePark
        </a>
    </nav>

    <!-- content -->

    <div class="container" style="max-width: 500px;">
        <div class="row-12">
            <div class="col mb-4">
                <h1>Create an account</h1>
            </div>

            <form method="POST" action="function/addUser.php">

                <div class="form-group">
                    <label for="first_name">Role : </label>
                    <div>
                        <label>
                            <input type="radio" name="role" id="public_user" value="public_user" required checked="checked"> Public User &nbsp &nbsp
                        </label>
                        <label>
                            <input type="radio" name="role" id="organization" value="organization" required> Organization
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
                </div>
                <div id="firstName_info" class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" required>
                </div>

                <div id="lastName_info"  class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" required>
                </div>

                <div id="gender_info"  class="form-group">
                    <label for="gender">Gender</label>
                    <div>
                        <label>
                            <input type="radio" name="gender" id="male" value="male" required checked="checked"> Male &nbsp &nbsp
                        </label>
                        <label>
                            <input type="radio" name="gender" id="female" value="female" required> Female
                        </label>
                    </div>
                </div>

                <div id="organization_info" class="form-group">
                    <label for="orga">Organization Name</label>
                    <input type="text" class="form-control" id="organization_name" name="organization_name" placeholder="Organization Name">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="12345678" pattern="[0-9]{8}" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="pw" id="pw" class="form-control full-width" placeholder="password" onkeyup="checkPasswordStrength();" required />
                    <div class="text-right mt-2">
                        <input type="checkbox" onclick="myFunction()" class="text-center"> Show Password
                    </div>
                    <div id="password-strength-status"></div>
                </div>
                <div class="form-group ">
                    <input type="submit" value="Create" class="btn btn-secondary w-100" />
                </div>
            </form>

        </div>


    </div>


    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>

</html>
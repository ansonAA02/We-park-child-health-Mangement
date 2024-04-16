//Disable dates before today


var date = new Date();
var tdate = date.getDate() + 1;
var month = date.getMonth() + 1;
if (tdate < 10) {
    tdate = '0' + tdate
}
if (month < 10) {
    month = "0" + month;
}
var year = date.getUTCFullYear();
var minDate = year + "-" + month + "-" + tdate;
document.getElementById("training_date").setAttribute("min", minDate);
// Example starter JavaScript for disabling form submissions if there are invalid fields
'use strict'

// Fetch all the forms we want to apply custom Bootstrap validation styles to
var forms = document.querySelectorAll('.needs-validation')

// Loop over them and prevent submission
Array.prototype.slice.call(forms)
    .forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }

            form.classList.add('was-validated')
        }, false)
    })

//Ensure at least one checkbox is checked
var checkboxes = document.querySelectorAll("input[name=programs\\[\\]]");
checkboxes.forEach((checkbox) =>
    checkbox.addEventListener("change", function () {
        checkboxes.forEach((checkbox) => {
            checkbox.removeAttribute("required")
        })
        let isChecked = false;
        for (i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) {
                isChecked = true
                break;
            }
        }
        if (!isChecked) {
            checkboxes.forEach((checkbox) => {
                checkbox.setAttribute("required", "required")
            })
        }

    })
)

const start_time_input = document.getElementById('start_time');
const end_time_input = document.getElementById('end_time');

start_time_input.addEventListener('input', function () {

    end_time_input.min = this.value;
    if (end_time_input.value < this.value) {
        end_time_input.value = '';
    }
});

end_time_input.addEventListener('input', function () {

    start_time_input.max = this.value;
    if (start_time_input.value > this.value) {
        start_time_input.value = '';
    }
});
$(document).ready(function () {

    var application_form = document.getElementById("application_form");

    $("#application_form").on("submit", function (event) {
        event.preventDefault();
        if (application_form.checkValidity()) {
            // pop up the verification code
            let form_data = new FormData();
            $('#verificationModal').modal('show');

            form_data.append("set_verification_code", true);
            form_data.append("school_mail", document.getElementById("school_mail").value);
            fetch("./function/process_application.php", {
                method: "POST",
                body: form_data
            }).then(function (res) {
                return res.text();
            }).then(function (data) {
                console.log(data)
            }).catch(function (error) {
                console.log(error)
            })
        }
    })

    document.getElementById("verification-cancel-btn").addEventListener("click", function () {
        $('#verificationModal').modal('hide');
    })

    document.getElementById("verification_form").addEventListener("submit", function (event) {
        event.preventDefault();
        let invalid_feedback = document.getElementById("verificaiton-invalid-feedback");

        if (!event.target.checkValidity()) {
            invalid_feedback.classList.add("text-danger")
            invalid_feedback.innerHTML = "請輸入驗證碼";
        }

        if (event.target.checkValidity()) {
            $("#btnVerification").html("");
            $("#btnVerification").append(`<div class="spinner-border spinner-border-sm" role="status">
        <span class="sr-only"></span>
      </div>`);

            let form_data = new FormData(application_form)
            form_data.append("verifying", true);
            form_data.append("code", document.getElementById("verification_code").value)
            fetch("./function/process_application.php", {
                method: "POST",
                body: form_data
            }).then(function (res) {
                if (res.redirected) {
                    window.location.href = res.url;
                } else {
                    return res.text();
                }
            }).then(function (data) {
                $("#btnVerification").html("提交");
                invalid_feedback.innerHTML = data;
            }).catch(function (error) {
                console.log(error)
            })
        }
    })

    
})
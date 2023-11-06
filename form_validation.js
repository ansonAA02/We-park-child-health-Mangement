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
//END~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
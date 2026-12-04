
document.addEventListener("DOMContentLoaded", function() {

    document.getElementById("phone").addEventListener("input", function() {
        this.value = this.value.replace(/[^0-9]/g, "");
    });

});


$(document).ready(function() {

    $("#registrationForm").submit(function() {

        var phone = $("#phone").val();

        if (phone.length != 10) {
            alert("Please enter a valid 10 digit phone number.");
            return false;
        }

        alert("Registration submitted successfully!");

    });

});
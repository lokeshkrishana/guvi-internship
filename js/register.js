$(document).ready(function () {

    $("#registerForm").submit(function (e) {

        e.preventDefault();

        $.ajax({

            url: "api/register.php",

            type: "POST",

            data: {

                fullname: $("#fullname").val(),

                email: $("#email").val(),

                password: $("#password").val()

            },

            dataType: "json",

            success: function (response) {

                if (response.success) {

                    alert(response.message);

                    window.location = "login.html";

                } else {

                    alert(response.message);

                }

            },

            error: function () {

                alert("Server Error");

            }

        });

    });

});
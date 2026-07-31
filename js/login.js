$(document).ready(function () {

    $("#loginForm").submit(function (e) {

        e.preventDefault();

        $.ajax({

            url: "api/login.php",

            type: "POST",

            data: {

                email: $("#loginEmail").val(),

                password: $("#loginPassword").val()

            },

            dataType: "json",

            success: function (response) {

                if (response.success) {

                    localStorage.setItem("session_id", response.session_id);

                    localStorage.setItem("user", JSON.stringify(response.user));

                    alert(response.message);

                    window.location = "profile.html";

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
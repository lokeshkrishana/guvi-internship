$(document).ready(function () {

    // -----------------------------
    // Check Login
    // -----------------------------
    const sessionId = localStorage.getItem("session_id");

    if (!sessionId) {
        window.location.href = "login.html";
        return;
    }

    // -----------------------------
    // Load Profile
    // -----------------------------
    $.ajax({

        url: "api/profile.php",

        type: "POST",

        data: {
            session_id: sessionId
        },

        dataType: "json",

        success: function (response) {

            if (!response.success) {

                alert(response.message);

                localStorage.clear();

                window.location.href = "login.html";

                return;
            }

            const user = response.user;

            localStorage.setItem("user", JSON.stringify(user));

            $("#fullname").val(user.fullname || "");
            $("#email").val(user.email || "");
            $("#age").val(user.age || "");
            $("#dob").val(user.dob || "");
            $("#gender").val(user.gender || "");
            $("#phone").val(user.phone || "");
            $("#address").val(user.address || "");
            $("#city").val(user.city || "");
            $("#state").val(user.state || "");

        },

        error: function (xhr) {

            console.log(xhr.responseText);

            alert("Unable to load profile.");

        }

    });

    // -----------------------------
    // Save Profile
    // -----------------------------
    $("#profileForm").submit(function (e) {

        e.preventDefault();

        $.ajax({

            url: "api/updateProfile.php",

            type: "POST",

            data: {

                session_id: sessionId,

                fullname: $("#fullname").val(),

                age: $("#age").val(),

                dob: $("#dob").val(),

                gender: $("#gender").val(),

                phone: $("#phone").val(),

                address: $("#address").val(),

                city: $("#city").val(),

                state: $("#state").val()

            },

            dataType: "json",

            success: function (response) {

                alert(response.message);

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                alert("Profile update failed.");

            }

        });

    });

    // -----------------------------
    // Logout
    // -----------------------------
    $("#logoutBtn").click(function () {

        $.ajax({

            url: "api/logout.php",

            type: "POST",

            data: {
                session_id: sessionId
            },

            dataType: "json",

            success: function (response) {

                if (response.success) {

                    localStorage.clear();

                    window.location.href = "login.html";

                } else {

                    alert(response.message);

                }

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                alert("Logout Failed");

            }

        });

    });

});
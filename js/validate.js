// Admin ke liye velidation

function adminLogin(event) {
    event.preventDefault(); // Stop form from submitting

    // Clear old error messages
    $('.error_span').html("");

    function validateEmail(email) {
        var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})$/;
        return emailReg.test(email);
    }

    // Fetch values
    var email = $("#email").val().trim();
    var password = $("#password").val().trim();
    var validation = 0;

    // Email validation
    if (email === "") {
        $("#loginadminEmailError").html("Please Enter This Field");
        validation = 1;
    } else if (!validateEmail(email)) {
        $("#loginadminEmailError").html("Please Enter Valid Email Address");
        validation = 1;
    }

    // Password validation
    if (password === "") {
        $("#loginadminpasslError").html("Please Enter This Field");
        validation = 1;
    } else if (password.length < 6) {
        $("#loginadminpasslError").html("Password Must Be At Least 6 Characters Long");
        validation = 1;
    }

    // If no validation errors
    if (validation === 0) {
        $.ajax({
            type: "POST",
            url: "api/admin_auth.php",
            data: {
                email: email,
                password: password
            },
            success: function (data) {
                if (data == 1) {
                    alert("Admin login successful!");
                    window.location.href = "Deshbord.php";

                } else if (data == 2) {
                    alert("Invalid Email or Password. Please try again.");
                } else {
                    alert("Unexpected error. Please try again.");
                }
            },
            error: function () {
                alert("Server error. Please check your connection.");
            }
        });
    }
}

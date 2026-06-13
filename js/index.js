function validateEmail(email) {
    var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
    return emailReg.test(email);
}

function validtxt(name) {
    var txt = /^[A-Za-z]+$/;
    return txt.test(name);
}

function signUp() {
    // Clear previous error messages
    $('.error_span').each(function () {
        $(this).html("");
    });

    const loadingOverlay = document.querySelector('.loading-overlay');

    var fname = $("#fname").val().trim();
    var lname = $("#lname").val().trim();
    var user_email = $("#userEmail").val().trim();
    var telephone = $("#txtPhoneNo").val().trim();
    var date = $("#date").val().trim();
    var address = $("#address").val().trim();
    var password = $("#password").val().trim();
    var Conpassword = $("#Conpassword").val().trim();

    var validation = 0; // No errors initially

    // Validate first name
    if (fname == "") {
        $("#firstnameError").html("Please Enter This Field");
        validation = 1;
    } else {
        if (!validtxt(fname)) {
            $("#firstnameError").html("Please Enter Valid Text");
            validation = 1;
        }
    }

    // Validate last name
    if (lname == "") {
        $("#lastnameError").html("Please Enter This Field");
        validation = 1;
    } else {
        if (!validtxt(lname)) {
            $("#lastnameError").html("Please Enter Valid Text");
            validation = 1;
        }
    }

    // Validate email
    if (user_email == "") {
        $("#userEmailError").html("Please Enter This Field");
        validation = 1;
    } else {
        if (!validateEmail(user_email)) {
            $("#userEmailError").html("Please Enter Valid Email Address");
            validation = 1;
        }
    }

    // Validate phone number
    if (telephone == "") {
        $("#txtPhoneNoError").html("Please Enter This Field");
        validation = 1;
    } else {
        if (telephone.length < 9 || telephone.length > 11) {
            $("#txtPhoneNoError").html("Please Enter A Valid Phone No");
            validation = 1;
        }
    }

    // ✅ Updated DOB validation (3 years ago only)
    if (date == "") {
        $("#dateError").html("Please Enter This Field");
        validation = 1;
    } else {
        const selectedDate = new Date(date);
        const today = new Date();
        const threeYearsAgo = new Date(today.getFullYear() - 3, today.getMonth(), today.getDate());

        selectedDate.setHours(0, 0, 0, 0);
        today.setHours(0, 0, 0, 0);
        threeYearsAgo.setHours(0, 0, 0, 0);

        if (selectedDate >= today) {
            $("#dateError").html("Date of Birth cannot be today or in the future");
            validation = 1;
        } else if (selectedDate > threeYearsAgo) {
            $("#dateError").html("User must be at least 3 years old");
            validation = 1;
        }
    }

    // Validate password
    if (password == "") {
        $("#passwordError").html("Please Enter This Field");
        validation = 1;
    } else if (password.length < 6) {
        $("#passwordError").html("Password Must Be At Least 6 Characters Long");
        validation = 1;
    }

    // Validate address
    if (address == "") {
        $("#addressError").html("Please Enter This Field");
        validation = 1;
    }

    // Validate confirm password
    if (Conpassword == "") {
        $("#conpasswordError").html("Please Enter This Field");
        validation = 1;
    }

    if (password !== Conpassword) {
        $("#conpasswordError").html("Passwords do not match");
        validation = 1;
    }

    // If validation passes, submit form data
    if (validation === 0) {
        loadingOverlay.style.transition = 'opacity 0.5s ease';
        loadingOverlay.style.opacity = '0';
        var dataString = 'fname=' + fname
            + '&lname=' + lname
            + '&userEmail=' + user_email
            + '&txtPhoneNo=' + telephone
            + '&date=' + date
            + '&address=' + address
            + '&password=' + password
            + '&Conpassword=' + Conpassword;

        $.ajax({
            type: "POST",
            url: "api/signup.php",
            data: dataString,
            cache: false,
            success: function (data) {
                if (data == 1) {
                    loadingOverlay.style.display = 'none';
                    alert("😊 Registration successful!!");
                    window.location.href = "./login_sport.php";
                } else if (data == 2) {
                    loadingOverlay.style.display = 'none';
                    alert("Email is already registered. Please use a different one.");
                } else if (data == 3) {
                    loadingOverlay.style.display = 'none';
                    alert("Error during registration. Please try again.");
                }
            }
        });
    }
}

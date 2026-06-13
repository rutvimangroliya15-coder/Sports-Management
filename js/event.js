// Name validation: only letters and spaces allowed
function validtext(text) {
    return /^[A-Za-z\s]+$/.test(text);
}

// Email validation: simple email pattern
function validtemail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// Toggle "Number of Members" field visibility
function toggleMembersField() {
    var participant = document.getElementById("event_participation").value;
    var membersField = document.getElementById("members_field");

    if (participant === "group") {
        membersField.style.display = "block";
    } else {
        membersField.style.display = "none";
        document.getElementById("group_members").value = ""; // clear the value
    }
}

// Form validation function
function treningEvent() {
    console.log("treningEvent function triggered");

    $('.error_span').html(""); // Clear all error messages

    var event_name = $("#event_name").val().trim();
    var gender = $("#gender").val().trim();
    var participant = $("#event_participation").val().trim();
    var group_members = $("#group_members").val().trim();
    var event_type = $('#event_type').val().trim();
    var user_email = $("#user_email").val().trim();
    var user_phone = $("#user_phone").val().trim();
    var user_name = $("#user_name").val().trim();
    var event_datetime_input = $("#event_datetime").val().trim();
    var validation = 0;

    console.log("Event Name: " + event_name); // Debugging
    console.log("Gender: " + gender); // Debugging
    console.log("Event DateTime: " + event_datetime_input); // Debugging

    // Event Type
    if (event_type === "") {
        $('#eventtypeError').html('Please select event type');
        validation = 1;
    }

    // Event Name
    if (event_name === "") {
        $('#eventnamedError').html("Please select event name");
        validation = 1;
    }

    // Gender
    if (gender === "") {
        $('#genderError').html('Please select gender');
        validation = 1;
    }

    // Participation
    if (participant === "") {
        $('#eventpartisipetError').html('Please select participation type');
        validation = 1;
    }

    // Group Members (Only if group selected)
    if (participant === "group" && group_members === "") {
        $('#membersError').html('Please enter the number of members');
        validation = 1;
    }

    // User Name
    if (user_name === "") {
        $("#nameError").html("Please enter your name");
        validation = 1;
    } else if (!validtext(user_name)) {
        $("#nameError").html("Name must contain only letters and spaces");
        validation = 1;
    }

    // Email
    if (user_email === "") {
        $("#emailError").html("Please enter an email address");
        validation = 1;
    } else if (!validtemail(user_email)) {
        $("#emailError").html("Please enter a valid email address");
        validation = 1;
    }

    // Phone
    if (user_phone === "") {
        $("#phonedError").html("Please enter your phone number");
        validation = 1;
    } else if (!/^\d{10}$/.test(user_phone)) {
        $("#phonedError").html("Please enter a valid 10-digit phone number");
        validation = 1;
    }

    // Date & Time
    if (event_datetime_input === "") {
        $("#dateError").html("Please select event date and time");
        validation = 1;
    }

    // Prevent form submission if validation fails
    if (validation === 1) {
        console.log("Validation failed");
        return false;
    }

    var dataString = 'event_name=' + event_name
        + '&user_phone=' + user_phone
        + '&user_email=' + user_email
        + '&user_name=' + user_name
        + '&event_type=' + event_type
        + '&event_datetime=' + event_datetime_input
        + '&number_of_member=' + group_members
        + '&event_participation=' + participant
        + '&gender=' + gender;

    console.log("Data to be sent: " + dataString);

    $.ajax({
        type: "POST",
        url: "api/trening.php",
        data: dataString,
        cache: false,
        success: function (data) {
            console.log("Server Response: " + data);
            if (data == 1) {
                alert("😊 Registration successful!!");
                $('#myform')[0].reset(); // Reset the form on success
            } else if (data === 2) {
                alert("Email or Mobile is already registered.");
            } else {
                alert("Error: " + data);
            }
        }
    });
}

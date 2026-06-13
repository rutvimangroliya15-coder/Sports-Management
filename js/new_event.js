function validtext(alpha) {
    var txt = /^[A-Za-z ]+$/;
    return txt.test(alpha);
}

function validtemail(e_email) {
    var email = /^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/;
    return email.test(e_email);
}

function toggleMembersField() {
    var participationType = document.getElementById("event_participation").value;
    var membersField = document.getElementById("members_field");

    if (participationType === "group") {
        membersField.classList.add("show");
    } else {
        membersField.classList.remove("show");
    }
}

function registerEvent() {
    $('.error_span').html("");

    var event_name = $("#event_name").val().trim();
    var gender = $("#gender").val();
    var participant = $("#event_participation").val();
    var group_members = $("#group_members").val();
    var event_type = $('#event_type').val();
    var user_email = $("#user_email").val().trim();
    var user_phone = $("#user_phone").val().trim();
    var user_name = $("#user_name").val().trim();
    var event_datetime = $("#event_datetime").val();
    var validation = 0;

    // Event Type
    if (event_type === " ") {
        $('#eventtypeError').html('Please select event type');
        validation = 1;
    } else {
        $('#eventtypeError').html('');
    }

    // Group Members (Only if group selected)
    if (participant === "group" && group_members === "") {
        $('#membersError').html('Please enter the team member');
        validation = 1;
    } else {
        $('#membersError').html('');
    }

    // Participation
    if (participant === "") {
        $('#eventpartisipetError').html('Please select participation');
        validation = 1;
    } else {
        $('#eventpartisipetError').html('');
    }

    // Gender
    if (gender === "") {
        $('#genderError').html('Please enter Gender');
        validation = 1;
    } else {
        $('#genderError').html('');
    }

    // Event Name
    if (event_name === "") {
        $("#eventnamedError").html("Please enter this field");
        validation = 1;
    } else if (!validtext(event_name)) {
        $("#eventnamedError").html("Please enter valid text");
        validation = 1;
    }

    // User Name
    if (user_name === "") {
        $("#nameError").html("Please enter this field");
        validation = 1;
    } else if (!validtext(user_name)) {
        $("#nameError").html("Please enter valid text");
        validation = 1;
    }

    // Email
    if (user_email === "") {
        $("#emailError").html("Please enter this field");
        validation = 1;
    } else if (!validtemail(user_email)) {
        $("#emailError").html("Please enter valid email");
        validation = 1;
    }

    // Phone
    if (user_phone === "") {
        $("#phonedError").html("Please enter this field");
        validation = 1;
    } else if (!/^\d{10}$/.test(user_phone)) {
        $("#phonedError").html("Please enter valid 10-digit phone number");
        validation = 1;
    }

    // Date & Time
    if (event_datetime === "") {
        $("#dateError").html("Please enter this field");
        validation = 1;
    }

    if (validation === 1) {
        return false;
    }

    var dataString = 'event_name=' + event_name
        + '&user_phone=' + user_phone
        + '&user_email=' + user_email
        + '&user_name=' + user_name
        + '&event_type=' + event_type
        + '&event_datetime=' + event_datetime
        + '&group_members=' + group_members
        +  '&event_participation=' + participant 
        + '&gender=' + gender;


    $.ajax({
        type: "POST",
        url: "api/event_new.php",
        data: dataString,
        cache: false,
        success: function (data) {
            if (data == 1) {
                alert("😊 Registration successful!!");
                
            } else if (data === 2) {
                alert("Email or Mobile is already registered.");
            } else {
                alert(" " + data);
            }
        }
    });
}

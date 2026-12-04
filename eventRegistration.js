//Display an error message under the field
function showEventError(id, message){
    document.getElementById(id).classList.add("is-invalid");
    document.getElementById(id + "Error").textContent = message;
}

//Clear previous error messages
function clearEventErrors(){
    var fields = ["student_name", "student_email", "student_id", "college", "club_name", "event_type", "notes"];

    fields.forEach(function(id){
        document.getElementById(id).classList.remove("is-invalid");
        document.getElementById(id + "Error").textContent = "";
    });
    document.getElementById("interestsError").textContent = "";
}

//Validate the registration form
function validateEventForm(event){
    event.preventDefault();
    clearEventErrors();
    document.getElementById("eventResult").textContent = "";
    var valid = true;

    var name = document.getElementById("student_name").value.trim();
    var email = document.getElementById("student_email").value.trim();
    var id = document.getElementById("student_id").value.trim();
    var college = document.getElementById("college").value;
    var club = document.getElementById("club_name").value.trim();
    var eventType = document.getElementById("event_type").value;
    var notes = document.getElementById("notes").value.trim();

    //validate full name
    if (!/^[A-Za-z]{2,}(?:[ '-][A-Za-z]{2,})+$/.test(name)){
        showEventError("student_name", "Please enter your full name.");
        valid = false;
    }

    //validate uni email
    if (!/^[A-Za-z0-9._%+-]+@student\.squ\.edu\.om$/i.test(email)){
        showEventError("student_email", "Please use your university email.");
        valid = false;
    }

    //validate student id
    if (!/^\d{6}$/.test(id)){
        showEventError("student_id", "Student id must contain 6 digits.");
        valid = false;
    }

    //check college selection
    if (college == ""){
        showEventError("college", "Please select your college.");
        valid = false;
    }

    //validate club name
    if (club.length < 2){
        showEventError("club_name", "Please enter a valid club name.");
        valid = false;
    }

    //check event type
    if (eventType == ""){
        showEventError("event_type", "Please select an event type.");
        valid = false;
    }

    //check selected interests
    if (!document.querySelector('#eventForm input[name="interests"]:checked')){
        document.getElementById("interestsError").textContent = "Please select at least one interest."
        valid = false;
    }

    //check notes length
    if (notes.length > 300){
        showEventError("notes", "Notes must not exceed 300 characters.");
        valid = false;
    }

    //make additional details required for 'other' event type.
    if (eventType == "other" && notes == ""){
        showEventError("notes", "Please specify event type.");
        valid = false;
    }

    if(valid){
        document.getElementById("eventResult").className = "mt-3 text-success fw-semibold";
        document.getElementById("eventResult").textContent = "Registration submitted seccessfully!";
        document.getElementById("eventForm").reset();
    }
    return valid;
}

//clear errors when the form is reset
document.getElementById("eventForm").addEventListener("reset", clearEventErrors);
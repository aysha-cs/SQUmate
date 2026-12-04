// This page validates student feedback before accepting it in the browser.
// It does not send information to a server or permanently store personal data.
var feedbackForm = document.getElementById("feedbackForm");

// Show an error under a field and apply Bootstrap's invalid appearance.
function showError(id, message){
    var field = document.getElementById(id);
    field.classList.add("is-invalid");
    document.getElementById(id + "Error").textContent = message;
}

// Remove errors from a previous submission before checking again.
function clearErrors(){
    ["fullName", "studentEmail","studentId", "comments"].forEach(function(id){
        document.getElementById(id).classList.remove("is-invalid");
        document.getElementById(id + "Error").textContent = "";
    });

    document.getElementById("ratingError").textContent = "";
    document.getElementById("toolsError").textContent = "";
}

// Handle submit: prevent refresh, validate different patterns, then confirm.
function validateFeedbackForm(){
    clearErrors();
    document.getElementById("feedbackResult").textContent = "";
    var valid = true;
    var name = document.getElementById("fullName").value.trim();
    var email = document.getElementById("studentEmail").value.trim();
    var id = document.getElementById("studentId").value.trim();
    var comments = document.getElementById("comments").value.trim();

    // Pattern 1: full name must have at least two words, each with 2+ letters.
    if (!/^[A-Za-z]{2,}(?:[ '-][A-Za-z]{2,})+$/.test(name)){
        showError("fullName","Enter at least two names, using letters only.");
        valid = false;
    }

    // Pattern 2: restrict email to SQU student addresses.
    if (!/^[A-Za-z0-9._%+-]+@student\.squ\.edu\.om$/i.test(email)){
        showError("studentEmail","Use your university email.");
        valid = false;
    }

    // Pattern 3: student ID must be exactly six digits.
    if (!/^\d{6}$/.test(id)){
        showError("studentId","Student Id must contain exactly 6 digits.");
        valid = false;
    }

    // Pattern 4: suggestions must contain 10+ characters and at least one letter.
    if (comments.length < 10 || !/[A-Za-z]/.test(comments)){
        showError("comments","Use at least 10 characters, including letters.");
        valid = false;
    }

    // A rating is required in addition to the pattern checks above.
    if (!feedbackForm.querySelector('input[name="rating"]:checked')){
        document.getElementById("ratingError").textContent = "Please choose a rating.";
        valid = false;
    }

    //check if at least one tool is selected
    if (!feedbackForm.querySelector('input[type="checkbox"]:checked')){
        document.getElementById("toolsError").textContent = "Please select at least one tool";
        valid = false;
    }

    return valid;
}

// Handle form submition
feedbackForm.addEventListener("submit", function(event){
    event.preventDefault();

    if (validateFeedbackForm()){
        document.getElementById("feedbackResult").className = "mt-3 text-success fw-semibold";
        document.getElementById("feedbackResult").textContent = "Thank you for your feedback";

        feedbackForm.reset();
    }
});

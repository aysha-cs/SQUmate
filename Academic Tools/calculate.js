// Study Time Calculator 
// Formula: base hours = courses * hours per course.
// Each assignment adds 1.5 hours; an exam week adds 25% to base hours.
// Daily estimate = total weekly hours / available study days.
document.getElementById("studyForm").addEventListener("submit", function(event){
    event.preventDefault(); // Keep the form on the same page.
    var courses = Number(document.getElementById("courses").value);
    var hours = Number(document.getElementById("hours").value);
    var assignments = Number(document.getElementById("assignments").value);
    var days = Number(document.getElementById("days").value);
    var exams = Number(document.getElementById("examWeek").value);
    var result = document.getElementById("studyResult");

    // Relational and logical operators protect against impossible values.
    if (courses < 1 || courses > 10 || hours < 0.5 || hours > 30 || assignments < 0 || assignments > 30 || days < 1 || days > 7){
        result.className = "alert alert-danger mt-4";
        result.textContent = "Please enter valid informations";
        return;
    }

    var base = courses * hours;
    var assignmentHours = assignments * 1.5;
    var examExtra = 0;

    // Exam week condition: extra revision time when the box is checked.
    if (exams && courses >= 1){
        examExtra = base * 0.25;
    }

    else{
        examExtra = 0;
    }

    var weekly = base + assignmentHours + examExtra;
    var daily = weekly / days;
    var freeDays = 7 - days;
    // Condition-based message helps the student adjust their schedule.
    var advice = daily > 6 ? "Busy schedule: consider spreading study across more days." : "Your plan looks manageable.";
    result.className = "alert alert-info mt-4";
    result.textContent = "Weekly study: " + weekly.toFixed(1) + " hours. Daily study: " + daily.toFixed(1) + " hours across " + days + " days (" + freeDays + " free days). " + advice;
});

//This is the GPA Calculator

//object Constructor
function Course(name, credits, grade) {
    this.name = name;
    this.credits = credits;
    this.grade = grade;
}

// Array
var courses = [];

//grading scale
var gradePoints = {
    "A": 4.0,
    "A-": 3.7,
    "B+": 3.3,
    "B": 3.0,
    "B-": 2.7,
    "C+": 2.3,
    "C": 2.0,
    "C-": 1.7,
    "D+": 1.3,
    "D": 1.0,
    "F": 0.0
};

// Display Courses and Calculate GPA
function displayCourses() {
    var table = document.getElementById("gpaTableBody");
    table.innerHTML = "";

    var totalPoints = 0;
    var totalCredits = 0;

    for (var i = 0; i < courses.length; i++) {
        var course = courses[i];

        var points = gradePoints[course.grade];

        var row = table.insertRow();

        row.insertCell(0).textContent = course.name;
        row.insertCell(1).textContent = course.credits;
        row.insertCell(2).textContent = course.grade;
        row.insertCell(3).textContent = points.toFixed(2);

        totalPoints += points * course.credits;
        totalCredits += course.credits;
    }

    var gpa = 0;

    if (totalCredits > 0) {
        gpa = totalPoints / totalCredits;
    }

    document.getElementById("gpaResult").textContent = gpa.toFixed(2);
}

// Add Course
function addCourse(event) {
    event.preventDefault();

    var name = document.getElementById("gpaCourseName").value.trim();
    var credits = Number(document.getElementById("creditHours").value);
    var grade = document.getElementById("courseGrade").value;

    if (name === "" || credits <= 0 || grade === "") {
        alert("Please enter valid information");
        return;
    }

    courses.push(new Course(name, credits, grade));

    displayCourses();

    document.getElementById("gpaForm").reset();
}

// Search Course
function searchCourse() {
    var name = document.getElementById("searchGPA").value.trim().toLowerCase();
    var result = document.getElementById("gpaSearchResult");

    if (name === "") {
        result.textContent = "Please enter a course name";
        return;
    }

    result.textContent = "Course not found";

    for (var i = 0; i < courses.length; i++) {
        if (courses[i].name.toLowerCase().includes(name)) {
            result.textContent =
                courses[i].name + " - " +
                courses[i].credits + " Credit Hours - Grade: " +
                courses[i].grade;

            break;
        }
    }
}

// Display when page loads
displayCourses();
// This is the Attendance Tracker

//Object Constructor
function Attendance(course, total, attended){
    this.course = course;
    this.total = total;
    this.attended = attended;
}

//Array
var attendance = [];

//Display Attendance
function displayAttendance(){
    var table = document.getElementById("attendanceTableBody");
    table.innerHTML = "";

    for (var i = 0; i < attendance.length; i++){
        var item = attendance[i];
    
    var percentage = (item.attended / item.total) * 100;

    var row = table.insertRow();

    row.insertCell(0).textContent = item.course;
    row.insertCell(1).textContent = item.total;
    row.insertCell(2).textContent = item.attended;
    row.insertCell(3).textContent = percentage.toFixed(2) + "%";

    }
}

//Add course
function addAttendance(event){
    event.preventDefault();

    var course = document.getElementById("courseName").value.trim();
    var total = Number(document.getElementById("totalClasses").value);
    var attended = Number(document.getElementById("attendedClasses").value);

    if (course === "" || total <= 0 || attended < 0){
        alert("Please enter valid information");
        return;
    }

    if (attended > total){
        alert("Attended classes cannot exceed total classes");
        return;
    }

    attendance.push(new Attendance(course, total, attended));

    displayAttendance();

    document.getElementById("attendanceForm").reset();
}

//Search course
function searchAttendance(){
    var name = document.getElementById("searchAttendance").value.trim().toLowerCase();
    var result = document.getElementById("attendanceSearchResult");

    if (name === ""){
        result.textContent = "Please enter a course name";
        return;
    }

    result.textContent = "Course not found";

    for (var i = 0; i < attendance.length; i++){
        if (attendance[i].course.toLowerCase().includes(name)){
            var percentage = (attendance[i].attended / attendance[i].total) * 100;

            result.textContent = attendance[i].course + " - " + percentage.toFixed(2) + "% Attendance";

            break;
        }
    }
}
//Display when page loads
displayAttendance();

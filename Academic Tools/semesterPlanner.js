// Object Constructor
function Week(number, sun, mon, tue, wed, thu, fri, sat){
    this.number = number;
    this.sun = sun;
    this.mon = mon;
    this.tue = tue;
    this.wed = wed;
    this.thu = thu;
    this.fri = fri;
    this.sat = sat;
}
// Array
var weeks = [];

// Display Weeks
function displayWeeks(){
    var table = document.getElementById("plannerTableBody");
    table.innerHTML = "";

    for (var i = 0; i < weeks.length; i++){
        var week = weeks[i];

        var row = table.insertRow();
        row.className = "table-info";

        row.insertCell(0).textContent = "Week " + week.number;
        row.insertCell(1).textContent = week.sun;
        row.insertCell(2).textContent = week.mon;
        row.insertCell(3).textContent = week.tue;
        row.insertCell(4).textContent = week.wed;
        row.insertCell(5).textContent = week.thu;
        row.insertCell(6).textContent = week.fri;
        row.insertCell(7).textContent = week.sat;
    }
}

// Add Week
function addWeek(event){
    event.preventDefault();

    var number = Number(document.getElementById("weekNumber").value);
    var sun = document.getElementById("sun").value;
    var mon = document.getElementById("mon").value;
    var tue = document.getElementById("tue").value;
    var wed = document.getElementById("wed").value;
    var thu = document.getElementById("thu").value;
    var fri = document.getElementById("fri").value;
    var sat = document.getElementById("sat").value;

    for (var i = 0; i < weeks.length; i++){
        if (weeks[i].number === number){
            alert("This week already exists");
            return;
        }
    }

    weeks.push(new Week(number, sun, mon, tue, wed, thu, fri, sat));

    displayWeeks();

    document.getElementById("plannerForm").reset();
}

// Search Weeks
function searchWeeks(){
    var number = Number(document.getElementById("searchWeek").value);
    var result = document.getElementById("weekSearchResult");

    if (document.getElementById("searchWeek").value === ""){
        result.textContent = "Please enter a week number";
        return;
    }

    result.textContent = "Week not found";

    for (var i = 0; i < weeks.length; i++) {
        if (weeks[i].number === number) {
            var week = weeks[i];

            result.textContent =
                "Week " + week.number +
                " | Sun: " + week.sun +
                " | Mon: " + week.mon +
                " | Tue: " + week.tue +
                " | Wed: " + week.wed +
                " | Thu: " + week.thu +
                " | Fri: " + week.fri +
                " | Sat: " + week.sat;
            
            break;
        }
    }
}
// Display weeks when page loads
displayWeeks();


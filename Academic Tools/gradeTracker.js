// Object Constructor
function Grade(assessment, mark, totalMarks, weight){
    this.assessment = assessment;
    this.mark = mark;
    this.totalMarks = totalMarks;
    this.weight = weight;
}
// Aray
var grades = [];

// Display grades
function displayGrades(){
    var table = document.getElementById("gradesTableBody");
    table.innerHTML = "";

    var totalWeight = 0;
    var totalScore = 0;

    for (var i = 0; i < grades.length; i++){
        var grade = grades[i];

        var score = (grade.mark / grade.totalMarks) * grade.weight;

        var row = table.insertRow();

        row.insertCell(0).textContent = grade.assessment;
        row.insertCell(1).textContent = grade.mark;
        row.insertCell(2).textContent = grade.totalMarks;
        row.insertCell(3).textContent = grade.weight + "%";
        row.insertCell(4).textContent = score.toFixed(2) + "%";

        totalWeight += grade.weight;
        totalScore += score;
    }

    document.getElementById("totalWeight").textContent = totalWeight + "%";
    document.getElementById("totalScore").textContent = totalScore.toFixed(2) + "% earned so far";
}

// Add grades
function addGrade(event){
    event.preventDefault();
    
    var assessment = document.getElementById("assessment").value.trim();
    var mark = Number(document.getElementById("mark").value);
    var totalMarks = Number(document.getElementById("totalMarks").value);
    var weight = Number(document.getElementById("weight").value);

    if (mark > totalMarks){
        alert("Mark cannot be greater than total marks");
        return;
    }

    var currentWeight = 0;

    for (var i = 0; i < grades.length; i++){
        currentWeight += grades[i].weight;
    }

    if (currentWeight + weight > 100){
        alert("Total weight cannot exceed 100%");
        return;
    }

    grades.push(new Grade(assessment, mark, totalMarks, weight));

    alert("Grade added! Total grades: " + grades.length);

    displayGrades();

    document.getElementById("gradeForm").reset();
}

// Search for grades
function searchGrades(){
    var name = document.getElementById("searchGrade").value.trim().toLowerCase();
    var result = document.getElementById("gradeSearchResult");

    result.textCentent = "Grade not found";

    if (name === ""){
        result.textContent = "Please Enter an assessment name";
        return;
    }

    for (var i = 0; i < grades.length; i++){
        if (grades[i].assessment.toLowerCase().includes(name)){
            result.textContent = 
                grades[i].assessment + " - " +
                grades[i].mark + "/" +
                grades[i].totalMarks + " - Weight: " +
                grades[i].weight + "%";
            break;
        }
    }
}

// Display grades when page loads
displayGrades();
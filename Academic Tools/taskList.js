 // Object Constructor
 function Task(name, date, status){
               this.name = name;
               this.date = date;
               this.status = status;
          }
// Array
var tasks = [];

// Display tasks
function displayTasks(){
     var table = document.getElementById("taskTableBody");
     table.innerHTML = "";

     for (var i = 0; i < tasks.length; i++){
     var row = table.insertRow();

     row.insertCell(0).textContent = tasks[i].name;
     row.insertCell(1).textContent = tasks[i].date;
     row.insertCell(2).textContent = tasks[i].status;
}
}

// Add new tasks
function addTask(event){
     event.preventDefault();
            
     var name = document.getElementById("taskName").value;
     var date = document.getElementById("taskDate").value;
     var status = document.getElementById("taskStatus").value;

     tasks.push(new Task(name, date, status));

     displayTasks();

     document.getElementById("taskForm").reset();

}

// Search for tasks
function searchTasks(){
     var name = document.getElementById("searchTask").value.toLowerCase();
     var result = document.getElementById("searchResult");

     result.textContent = "Task not found";

     for (var i = 0; i < tasks.length; i++){
          if (tasks[i].name.toLowerCase() === name){
               result.textContent = tasks[i].name + " - " + tasks[i].date + " - " + tasks[i].status;
               break;
                    }
               }
          }
       
// Display tasks when page loads
displayTasks()
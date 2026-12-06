<?php 
include "../db_connect.php";
$searchMsg ="";
if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['search'])){
    $searchMsg=Task::searchTask($conn);}
elseif (isset($_POST['addTask'])){Task::addTask($conn);}

class Task{
    public $name;
    public $date;
    public $status;
    
     public function __construct(string $name,string $date, String $status){
        $this->name=$name; 
        $this->date=$date; // the class's $course store the parameter of this constructor
        $this->status=$status; 
    }

    // re_take the data from mySQL and maka an bj for each record
public static function getTask($result) { // static? bz we need to call fun directly with classname NO need Obj
      $taskList = array();
      if($result){
    while($row=$result->fetch_assoc()){
        $taskList[]= new Task(
                            
                               (string) $row['name'],
                               (string) $row['date'],
                               (string) $row['status']
                                )  ; 
                                }}
return $taskList;  }


public static function  displayTask($TaskList){

     foreach ($TaskList as $item){
       

    echo " <tr>".
                "<td>" . $item->name              . "</td>".
                "<td>" . $item->date                 . "</td>".
                "<td>" . $item->status                 . "</td>".
                
          "</tr>";

     }
    
     return;}

    public static function  addTask($conn){
// read from post
  
    $name= (String)trim($_POST['taskName']??'');
    $date= (string)trim($_POST['taskDate']??'');
    $status= (String)trim($_POST['taskStatus']??'');
    
if( $name!=='' && $date!=='' && $status!=='' ){
        // save the risky signs liks "" ''
        $nameSave = mysqli_real_escape_string($conn, $name);
        $dateSave = mysqli_real_escape_string($conn, $date);
        $statusSave = mysqli_real_escape_string($conn, $status);
      
        $sqlSave = "INSERT INTO task (name , date , status ) VALUES ( '$nameSave', '$dateSave',  '$statusSave')";
        mysqli_query($conn, $sqlSave); }
    
}

public static function  searchTask($conn){
    $search= (string)trim(($_POST['searchTask']??'' ));
    if ($search===''){ return  "Please enter a task name";}
  $searchSave = mysqli_real_escape_string($conn, $search);
    
   // % any chars befre or after
           $sql = " select * from task where lower(name)like lower('%$searchSave%') LIMIT 1"; 
           $result=mysqli_query($conn, $sql);

         // if quiry succsess and then we take/fetch one row from the quiry result ad assocuative arry that its keys are the cols 
           if($result && $row = $result-> fetch_assoc()){
            $name= (String)trim($row['name']??'');
            $date= (string)trim($row['date']??'');
            $status= (String)trim($row['status']??'');

           return "Task :-". $name .
            ": date :" . $date .
            " status :" . $status 
            ; }
         
           
      return "course not found.";
}

     
    } //end class                             
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>SQUmate</title>
    <!-- _____________ -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap online CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
     <!-- ____________________our css_______________________ -->
     <link rel="stylesheet"  href="../css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.2.0/css/fontawesome.min.css">  
   
    
</head>

<body class="m-0">
    <!-- nav bar -->
<nav class="navbar navbar-expand-lg  ">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex align-items-center fw-bold text-white fs-4" 
    href="../index.html">
        <img class="img-fluid" width="200" height="200"  
        src="../images/logo.png"alt="SQUmate logo"/>
    </a>

    <button class="navbar-toggler bg-white" type="button"
     data-bs-toggle="collapse"
      data-bs-target="#navbarNav"
      aria-controls="navbarNav"
       aria-expanded="false"
        aria-label="Toggle navigation"
         >
      <span class="navbar-toggler-icon"></span>

    </button>
     


    <div class="collapse navbar-collapse justify-content-end " id="navbarNav">
        <div class="navbar-nav">

        
        <ul class="navbar-nav">
        <li class="nav-item px-1 mx-1  ">
          <a href="../index.html"   class="text-decoration-none text-white small">Home</a>
        </li>
        <li class="nav-item px-1 mx-1  ">
          <a href="../about.html"  class="text-decoration-none text-white small ">About us</a>
        </li>
        <li class="nav-item px-1 mx-1  ">
          <a href="../contact.html" class="text-decoration-none text-white small">Contact</a>
        </li>

        <!-- ____________the acadimic tools _________ -->
       <li class="nav-item px-1 mx-1  ">
        <div class="dropdown" >
            <button type="button" class="btn dropdown-toggle text-white small"   
                    data-bs-toggle="dropdown">
                    Academic Tools
            </button>

            <ul class="dropdown-menu bg-dark ">
                <li class="dropdown-item"><a href="GPAcalc.html"class="text-decoration-none text-white">GPA Calculator</a></li>
                <li class="dropdown-item"><a href="semesterPlanner.html"class="text-decoration-none text-white">Semester Planner</a></li>
                <li class="dropdown-item"><a href="taskList.html"class="text-decoration-none text-white">Task List</a></li>
                <li class="dropdown-item"><a href="attendanceTracker.html" class="text-decoration-none text-white">Attendance Tracker</a></li>
                <li class="dropdown-item"><a href="gradesTracker.html"class="text-decoration-none text-white">Grades Tracker</a></li>
                <li class="dropdown-item"><a href="calculate.html"class="text-decoration-none text-white">Study Time Calculator</a></li>
            </ul>

        </div>

    </li>

    <!-- ____________the campus resources _________ -->

   <li class="nav-item px-1 mx-1  "></li>

        <div class="dropdown" >
            <button type="button" class="btn dropdown-toggle text-white small"   
            data-bs-toggle="dropdown">
            Campus resources
            </button>

            <ul class="dropdown-menu bg-dark">
                <li class="dropdown-item  "><a href="../Campus Resources/campusResources.html" class="text-decoration-none text-white " >Campus Resources </a></li>
                <li class="dropdown-item  "><a href="../Campus Resources/simpleCampusMap.html" class="text-decoration-none text-white ">Simple Campus Map</a></li>
                
            </ul>

        </div>

    </li>
    

   <li class="nav-item px-1 mx-1">
    <a href="../events.html" class="text-decoration-none text-white small ">Events & Clubs</a></li>

    <li class="nav-item px-1 mx-1  ">
          <a href="../questionnaire.html"   class="text-decoration-none text-white small">Questionnaire</a>
        </li>

    <li class="nav-item px-1 mx-1  ">
          <a href="../funpage.html"   class="text-decoration-none text-white small">Fun</a>
        </li>

      </ul>

        </div>
      
    </div>
  </div>
</nav>
<!-- ____________________________________________________________________________________
-----------------------------------------  CONTENT----------------------------------------
____________________________________________________________________________________________ -->
<div class="container-fluid  p-5  my-bg text-white"  >
    <h1 class="text-center fs-1">Task List</h1>
    
    </div>


<section class="container my-5 p-4">

     <h3>UPCOMING TASKS</h3>
                    <table class="table table-striped table-bordered table-hover">
                         <thead>
                              <tr>
                                   <th>Task</th>
                                   <th>Date</th>
                                   <th>Status</th>
                              </tr>
                         </thead>

                         <tbody id="taskTableBody">
                            <?php
                    $result = mysqli_query($conn, "SELECT * FROM task");
                    $taskList = Task::getTask($result);
                    Task::displayTask($taskList);
                 ?>
                         </tbody>
                    </table>
                    <h3>Add New Task</h3>
                    <form name="taskForm"  method="post" action="taskList.php"
                    id="taskForm" >
                         <input type="text" name="taskName" id="taskName" placeholder="TaskName" required class="form-control mb-2"/>
                         <input type="date" name="taskDate"  id="taskDate" required/>

                         <select name="taskStatus" id="taskStatus" class="form-control mb-2">
                              <option name="Pending" value="Pending">Pending</option>
                              <option name="Completed" value="Completed">Completed</option>
                         </select>

                         <button name="addTask" type="submit" class="btn btn-primary">Add Task</button>
                    </form>

                    <h3>Search Task</h3>
                    <form name="searchTaskForm"  method="post" action="taskList.php">
                    <input name="searchTask" type="text" id="searchTask" placeholder="Enter task name" class="form-control mb-2"/>
                    <button type="submit" name="search" class="btn btn-primary" >Search</button>
                    </form>
                    <p id="searchResult">
                        <?php echo htmlspecialchars($searchMsg , ENT_QUOTES|ENT_XML1 , 'UTF-8') ?>
                    </p>
                 </div>
 
</section>
 <footer class=" p-4 m-0 fw-bold  text-center small">
  <a href="https://mail.google.com/mail/?view=cm&fs=1&to=squmate.admin@gmail.com" class=" text-decoration-none text-white">
    Send us an email: [ squmate.admin@gmail.com ]</a>
</footer>
   <!-- <script src="taskList.js"></script> -->
</body>



</html>
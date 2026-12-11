<?php 
include_once "grades.php";
$searchMsg ="";
if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['searchGrade'])){
    $searchMsg=Grade::searchGrade($conn);}
    

    $result=mysqli_query($conn , "select * from grades");
    $GradeList= $result ? Grade::getGrades($result) : [];

    $totalWeight =0;
    $totalEarned=0.0;
    foreach($GradeList as $g) {
        $totalWeight+=(float) $g->weight;
         if($g->totalMarks >0){
     $totalEarned+=(($g->mark/$g->totalMarks)*$g->weight);}
           
       
    }
   
     $totalEarned=round($totalEarned ,2);  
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
                <li class="dropdown-item"><a href="GPAcalc.php"class="text-decoration-none text-white">GPA Calculator</a></li>
                <li class="dropdown-item"><a href="semesterPlanner.php"class="text-decoration-none text-white">Semester Planner</a></li>
                <li class="dropdown-item"><a href="taskList.php"class="text-decoration-none text-white">Task List</a></li>
                <li class="dropdown-item"><a href="attendanceTracker.php" class="text-decoration-none text-white">Attendance Tracker</a></li>
                <li class="dropdown-item"><a href="gradesTracker.php"class="text-decoration-none text-white">Grades Tracker</a></li>
                <li class="dropdown-item"><a href="calculate.php"class="text-decoration-none text-white">Study Time Calculator</a></li>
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
    <h1 class="text-center fs-1">Grades Tracker</h1>
    
    </div>

  
<section class="container  my-5 ">
    <h2 class="mb-4">Grade Tracker</h2>

  
        <table class="table table-striped table-bordered table-hover text-center align-middle">
            <!-- header -->
            <thead class="table-dark">
                <tr>
                    <th>Assessment</th>
                    <th>Mark</th>
                    <th>Total Marks</th>
                    <th>Weight (%)</th>
                    <th>Weighted Score</th>
                </tr>
            </thead>

            <!-- table body -->
            <tbody id = "gradesTableBody">
                 <?php
                    $result = mysqli_query($conn, "SELECT * FROM grades");
                    $GradeList = Grade::getGrades($result);
                    Grade::displayGrades($GradeList);
                 ?>
            </tbody>

            <tfoot>
                <tr class="table-info">
                    <th colspan="3">Total Courses Weight</th>
                    <th id = "totalWeight"><?php echo $totalWeight; ?></th>
                    <td id = "totalScore"><?php echo $totalEarned; ?></td>
                </tr>
            </tfoot>
        </table>

        <h3 class = "mt-4">Add New Grade</h3>
<!-- onsubmit = "addGrade(event)" -->
        <form id = "gradeForm" 
         action="gradesTracker.php" method="post"
        >
            <input name='assessment' type = "text" id = "assessment" class = "form-control mb-2" placeholder = "Assessment Name" required = "required"/>
 
            <input name='mark' type = "number" id = "mark" class = "form-control mb-2" placeholder = "Your Marks" min = "0" step = "any" required = "required"/>
 
            <input name='totalMarks' type = "number" id = "totalMarks" class = "form-control mb-2" placeholder = "Total Marks" min = "0.01" step = "any" required = "required"/>

            <input name='weight' type = "number" id = "weight" class = "form-control mb-2" placeholder = "weight (%)" min = "0.01" max = "100" step = "any" required = "required"/>
 
            <button name='addGrade'  type = "submit" class = "btn btn-primary">Add Grade</button>
        </form>
        
        <h3 class = "mt-4">Update Grade</h3>
<!-- onsubmit = "addGrade(event)" -->
        <form id = "gradeForm" 
         action="gradesTracker.php" method="post"
        >
            <input name='upassessment' type = "text" id = "upassessment" class = "form-control mb-2" placeholder = "Assessment Name" required = "required"/>
 
            <input name='upmark' type = "number" id = "upmark" class = "form-control mb-2" placeholder = "Your Marks" min = "0" step = "any" required = "required"/>
 
            <input name='uptotalMarks' type = "number" id = "uptotalMarks" class = "form-control mb-2" placeholder = "Total Marks" min = "0.01" step = "any" required = "required"/>

            <input name='upweight' type = "number" id = "upweight" class = "form-control mb-2" placeholder = "weight (%)" min = "0.01" max = "100" step = "any" required = "required"/>
 
            <button name='upGrade'  type = "submit" class = "btn btn-primary">Update Grade</button>
        </form>

     <h3 class = "mt-4">Delete Grade</h3>
    <form id="DeleteGradeForm" action="gradesTracker.php" method="post">
            <input name = "delassessment" type = "text" id = "delassessment" class = "form-control mb-2" placeholder = "Enter Assessment Name"/>

            <button name="deleteGrade" type = "submit" class = "btn btn-danger" >Delete</button>
    </form>



        <h3 class = "mt-4">Search Grade</h3>
<form id="searchGradeForm" action="gradesTracker.php" method="post">
        <input name = "searchedGrade" type = "text" id = "searchGrade" class = "form-control mb-2" placeholder = "Enter Assessment Name"/>

        <button name="searchGrade" type = "submit" class = "btn btn-primary" >Search</button>
</form>
        <p id="gradeSearchResult" class = "mt-2">
            <!-- htmlspecialchars conv the & and spical char to a save to write chars , ENT_QOUTES|ENT_XML1 convert the quot marks '' "" to save to write in html -->
            <?php echo htmlspecialchars($searchMsg , ENT_QUOTES|ENT_XML1 , 'UTF-8') ?>
        </p>


</section>


 <footer class=" p-4 m-0 fw-bold  text-center small">
  <a href="https://mail.google.com/mail/?view=cm&fs=1&to=squmate.admin@gmail.com" class=" text-decoration-none text-white">
    Send us an email: [ squmate.admin@gmail.com ]</a>
</footer>
 
</body>



</html>
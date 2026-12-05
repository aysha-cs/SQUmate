<?php 
include_once "gpa.php";
$searchMsg ="";
if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['searchCourse'])){
    $searchMsg=Course::searchCourse($conn);}

    $result=mysqli_query($conn , "select * from courses");
    $CourseList= $result ? Course::getCourse($result) :[];
    //if there is a result then go and get its courses otherwise its empty list

    $gpaValue=Course::calcGpa($CourseList);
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
    <h1 class="text-center fs-1">GPA Calculator</h1>
    
    </div>

    <section class="container my-5">
        <h2 class = "mb-4">GPA Calculator</h2>

        <table class ="table table-striped table-bordered table-hover text-center align-middle">
            <thead class = "table-dark">
                <tr>
                    <th>Course</th>
                    <th>Credit Hourse</th>
                    <th>Grade</th>
                  
                </tr>
            </thead>

            <tbody id = "gpaTableBody"></tbody>
            <?php
                    $result = mysqli_query($conn, "SELECT * FROM courses");
                    $CourseList = Course::getCourse($result);
                    Course::displayCourses($CourseList);
                 ?>
        </table>

        <h4 class = "mt-3">GPA:
            <span id = "gpaResult">
                <?php echo number_format($gpaValue ,2) ?>
            </span>
        </h4>

        <h3 class = "mt-4">Add New Course</h3>
    <!-- onsubmit = "addCourse(event) -->
        <form id = "gpaForm" 
           action="GPAcalc.php" method="post" >
            <input 
            name="courseName"
                type="text" id="gpaCourseName"
                class="form-control mb-2"
                placeholder="Course Name" required="required" />

            <input
            name="creditHours";
                type="number" id="creditHours"
                class="form-control mb-2"
                placeholder="Credit Hours" min="1" required="required" />
            
            <select name ="courseGrade" id="courseGrade" class="form-select mb-2" required="required">
                <option value="">Select Grade</option>
                <option value="A">A</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B">B</option>
                <option value="B-">B-</option>
                <option value="C+">C+</option>
                <option value="C">C</option>
                <option value="C-">C-</option>
                <option value="D+">D+</option>
                <option value="D">D</option>
                <option value="F">F</option>
            </select>

            <button name="addCourse" type = "submit" class = "btn btn-primary">Add Course</button>

        </form>

        <h3 class = "mt-4">Delete Course</h3>

<!-- removed onsubmit = "addAttendance(event) -->
        <form id = "deletegpaForm" 
        action="GPAcalc.php" method="post">

            <input 
            name="delcourseName"
                type="text" id="delcourseName"
               class="form-control mb-2"
               placeholder="course Name" required="required" />
            <button type = "submit" class = "btn btn-danger"  name='deleteCourse' >delete Course</button>

        </form>
<h3 class = "mt-4">update Course</h3>
         <form id = "updategpaForm" 
        action="GPAcalc.php" method="post">

            <input 
            name="upcourseName"
                type="text" id="delcourseName"
               class="form-control mb-2"
               placeholder="course Name" required="required" />
        

            <input
            name="upcreditHours";
                type="number" id="creditHours"
                class="form-control mb-2"
                placeholder="Credit Hours" min="1" required="required" />
            
            <select name ="upcourseGrade" id="courseGrade" class="form-select mb-2" required="required">
                <option value="">Select Grade</option>
                <option value="A">A</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B">B</option>
                <option value="B-">B-</option>
                <option value="C+">C+</option>
                <option value="C">C</option>
                <option value="C-">C-</option>
                <option value="D+">D+</option>
                <option value="D">D</option>
                <option value="F">F</option>
            </select>

            <button name="upCourse" type = "submit" class = "btn btn-primary">update Course</button>
        </form>

        <h3 class = "mt-4">Search Course</h3>
<form id = "searchCourseForm" 
        action="GPAcalc.php" method="post">
        <input
        name="searchCourseName"
            type="text" id="searchGPA"
            class="form-control mb-2"
            placeholder="Enter Course Name" />

        <button name="searchCourse" type = "submit" class = "btn btn-primary" >Search</button>
</form>

         <p id = "gpaSearchResult" class = "mt-2">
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
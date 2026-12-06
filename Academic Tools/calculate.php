<?php 
$resultMsg ="";
$result ="alert alert-info mt-4 d-none"; //put display none now

if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['CalculateStudyTime'])){
$courses =(int)($_POST['courses']??0);
$hours =(float)($_POST['hours']??0);
$assignments =(int)($_POST['assignments']??0);
$days =(int)($_POST['days']??0);
$hasexams =isset($_POST['examWeek']); //checkboxx

// Study Time Calculator 
// Formula: base hours = courses * hours per course.
// Each assignment adds 1.5 hours; an exam week adds 25% to base hours.
// Daily estimate = total weekly hours / available study days.

    
if ($courses < 1 || $courses > 10 || $hours < 0.5 || $hours > 30 || $assignments < 0 || $assignments > 30 || $days < 1 || $days > 7){
        $result = "alert alert-danger mt-4"; //show
        $resultMsg = "Please enter valid informations";
       // return;
    }
else {
    $base = $courses * $hours;
    $assignmentHours = $assignments * 1.5;
     // Exam week condition: extra revision time when the box is checked.
    // extraexams id base *.25 if has exams otherwise 0
    $examExtra = $hasexams ? ($base * 0.25) :  0;
    
        $weekly = $base + $assignmentHours + $examExtra;
    $daily = $weekly / $days;
    $freeDays = 7 - $days;
// Condition-based message helps the student adjust their schedule.
    $advice = ($daily > 6 )? "Busy schedule: consider spreading study across more days." : "Your plan looks manageable.";
    $result = "alert alert-info mt-4";
    $resultMsg = "Weekly study: " . number_format($weekly,1) .
     " hours. Daily study: " .  number_format($daily,1) .
     " hours across " . $days . " days (" . $freeDays . " free days). " . $advice;
     }


    
    }//end big if


   
    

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
    <h1 class="text-center fs-1">Study Time Calculator</h1>
    
    </div>

    <main class="container my-5">
        <div class="card shadow-sm mx-auto" style="max-width:760px">
            <div class="card-body p-4">
                <h2>Plan Your Study Time</h2>
                <p class="text-secondary">Estimate how much time you need for your courses this week.</p>
                <form name="studyForm" action="calculate.php" method="post" id="studyForm">
                    <label class="form-label" for="courses">Number of courses</label>
                    <input name="courses"type="number" class="form-control mb-3" id="courses" min="1" max="10" required/>
                    <label class="form-label" for="hours">Study hours per course per week</label>
                    <input name="hours" type="number" class="form-control mb-3" id="hours" min="0.5" max="30" step="0.5" required/>
                    <label class="form-label" for="assignments">Number of assignments this week</label>
                    <input name="assignments" type="number" class="form-control mb-3" id="assignments" min="0" max="30" required/>
                    <label class="form-label" for="days">Available study days per week</label>
                    <input name="days" type="number" class="form-control mb-3" id="days" min="1" max="7" required/>
                    
                    <div class="form-check mb-3">
                        <input name="examWeek" type="checkbox" class="form-check-input" id="examWeek"/>
                        <label class="form-check-label" for="examWeek">I have exams this week</label>
                    </div>
                    
                    <button name="CalculateStudyTime" type="submit" class="btn btn-primary">Calculate Study Time</button>
                </form>
                <!-- class="<?php echo $result ?>"  so they box changes -->
                <div name="studyResult" id="studyResult" class="<?php echo $result ?>" role="status">
                    <?php echo htmlspecialchars($resultMsg , ENT_QUOTES|ENT_XML1 , 'UTF-8') ?>
                </div>
</div>
            </div>
        </main>




 <footer class=" p-4 m-0 fw-bold  text-center small">
  <a href="https://mail.google.com/mail/?view=cm&fs=1&to=squmate.admin@gmail.com" class=" text-decoration-none text-white">
    Send us an email: [ squmate.admin@gmail.com ]</a>
</footer>
 <!-- <script src="calculate.js"></script> -->
</body>



</html>

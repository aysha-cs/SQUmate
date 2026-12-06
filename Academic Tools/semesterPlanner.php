<?php 
include "../db_connect.php";
$searchMsg ="";
if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['search'])){
    $searchMsg=Week::searchWeek($conn);}
elseif (isset($_POST['addWeek'])){Week::addWeek($conn);}

class Week{
    public $number;
    public $sun;
    public $mon;
    public $tue;
    public $wed;
    public $thu;
    public $fri;
    public $sat;
    
     public function __construct(int $number,String $sun, String $mon,String $tue,String $wed,String $thu,String $fri,String $sat){
        $this->number=$number; 
        $this->sun=$sun; // the class's $course store the parameter of this constructor
        $this->mon=$mon; 
        $this->tue=$tue; 
        $this->wed=$wed; 
        $this->thu=$thu; 
        $this->fri=$fri; 
        $this->sat=$sat; 
    }

    // re_take the data from mySQL and maka an bj for each record
public static function getWeek($result) { // static? bz we need to call fun directly with classname NO need Obj
      $weekList = array();
    while($row=$result->fetch_assoc()){
        $weekList[]= new Week(
                              (int)  $row['number'],
                               (string) $row['sun'],
                               (string) $row['mon'],
                               (string) $row['tue'],
                               (string) $row['wed'],
                               (string) $row['thu'],
                               (string) $row['fri'],
                               (string) $row['sat']
                                )  ; 
                                }
return $weekList; }


public static function  displayWeek($weekList){

     foreach ($weekList as $item){
       

    echo " <tr>".
                "<td>" . $item->number              . "</td>".
                "<td>" . $item->sun                 . "</td>".
                "<td>" . $item->mon                 . "</td>".
                "<td>" . $item->tue                 . "</td>".
                "<td>" . $item->wed                 . "</td>".
                "<td>" . $item->thu                 . "</td>".
                "<td>" . $item->fri                 . "</td>".
                "<td>" . $item->sat                 . "</td>".
                
                

          "</tr>";

     }
    
     return;}

    public static function  addWeek($conn){
// read from post
    $number= (int)($_POST['weekNumber']??0);
    $sun= (String)trim($_POST['sun']??'');
    $mon= (String)trim($_POST['mon']??'');
    $tue= (String)trim($_POST['tue']??'');
    $wed= (String)trim($_POST['wed']??'');
    $thu= (String)trim($_POST['thu']??'');
    $fri= (String)trim($_POST['fri']??'');
    $sat= (String)trim($_POST['sat']??'');
if ($number>0   ){
        // save the risky signs liks "" ''
        $sunSave = mysqli_real_escape_string($conn, $sun);
        $monSave = mysqli_real_escape_string($conn, $mon);
        $tueSave = mysqli_real_escape_string($conn, $tue);
        $wedSave = mysqli_real_escape_string($conn, $wed);
        $thuSave = mysqli_real_escape_string($conn, $thu);
        $friSave = mysqli_real_escape_string($conn, $fri);
        $satSave = mysqli_real_escape_string($conn, $sat);
        $sqlSave = "INSERT INTO week (number , sun , mon , tue , wed , thu , fri , sat ) VALUES ( '$number', '$sunSave',  '$monSave', '$tueSave', '$wedSave', '$thuSave', '$friSave', '$satSave')";
        mysqli_query($conn, $sqlSave);
    }
}

public static function  searchWeek($conn){
    $inputsearch= trim(($_POST['searchWeek']??'' ));
    if ($inputsearch===''){ return  "Please enter a week number";}
    $search=(int)$inputsearch;
    
   // % any chars befre or after
           $sql = " select * from week where lower(number)like lower('%$search%') LIMIT 1"; 
           $result=mysqli_query($conn, $sql);

         // if quiry succsess and then we take/fetch one row from the quiry result ad assocuative arry that its keys are the cols 
           if($result && $row = $result-> fetch_assoc()){
            $number=(int)$row['number']??0;       
            $sun= (String)trim($row['sun']??'');
            $mon= (String)trim($row['mon']??'');
            $tue= (String)trim($row['tue']??'');
            $wed= (String)trim($row['wed']??'');
            $thu= (String)trim($row['thu']??'');
            $fri= (String)trim($row['fri']??'');
            $sat= (String)trim($row['sat']??'');

           return "week-". $number .
            ": sun :" . $sun .
            " mon :" . $mon . 
            " tue :" . $tue .
            " wed :" . $wed .
            " thu :" . $thu .
            " fri :" . $fri .
            " sat :" . $sat 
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

      </ul>

        </div>
      
    </div>
  </div>
</nav>
<!-- ____________________________________________________________________________________
-----------------------------------------  CONTENT----------------------------------------
____________________________________________________________________________________________ -->
<div class="container-fluid  p-5  my-bg text-white"  >
    <h1 class="text-center fs-1">Semester Plannerr</h1>
    
    </div>

<section class="container my-5">

     <h3>UPCOMING TASKS</h3>
                    <table class="table table-striped table-bordered table-hover text-center align-middle">

    <thead class="table-dark">
        <tr>
            <th>Week</th>
            <th>Sunday</th>
            <th>Monday</th>
            <th>Tuesday</th>
            <th>Wednesday</th>
            <th>Thursday</th>
            <th>Friday</th>
            <th>Saturday</th>
        </tr>
    </thead>

    <tbody id="plannerTableBody">
         <?php
                    $result = mysqli_query($conn, "SELECT * FROM week");
                    $weekList = Week::getWeek($result);
                    Week::displayWeek($weekList);
                 ?>
    </tbody>

</table>
    <h3 class="mt-4">Add Weekly Tasks</h3>
    <form id="plannerForm" action="semesterPlanner.php"  method="post">

    <input type="number" id="weekNumber" name="weekNumber"
           class="form-control mb-2"
           placeholder="Week Number" min="1" required="required" />

    <input type="text" id="sun" name="sun"
           class="form-control mb-2" placeholder="Sunday Tasks" />

    <input type="text" id="mon" name="mon"
           class="form-control mb-2" placeholder="Monday Tasks" />

    <input type="text" id="tue" name="tue"
           class="form-control mb-2" placeholder="Tuesday Tasks" />

    <input type="text" id="wed" name="wed"
           class="form-control mb-2" placeholder="Wednesday Tasks" />

    <input type="text" id="thu" name="thu"
           class="form-control mb-2" placeholder="Thursday Tasks" />

    <input type="text" id="fri" name="fri"
           class="form-control mb-2" placeholder="Friday Tasks" />

    <input type="text" id="sat" name="sat"
           class="form-control mb-2" placeholder="Saturday Tasks" />

    <button type="submit" name="addWeek" class="btn btn-primary">
        Add Week
    </button>
</form>

<h3 class="mt-4">Search Weekly Tasks</h3>
<form id="searchWeekForm" action="semesterPlanner.php" method="post">
<input type="number"  name="searchWeek" id="searchWeek"
       class="form-control mb-2"
       placeholder="Enter Week Number" min="1" />

<button type="submit" name="search" class="btn btn-primary" >Search</button>
</form>
<p id="weekSearchResult" class="mt-2">
<?php echo htmlspecialchars($searchMsg , ENT_QUOTES|ENT_XML1 , 'UTF-8') ?>
</p>
</section>

 <footer class=" p-4 m-0 fw-bold  text-center small">
  <a href="https://mail.google.com/mail/?view=cm&fs=1&to=squmate.admin@gmail.com" class=" text-decoration-none text-white">
    Send us an email: [ squmate.admin@gmail.com ]</a>
</footer>
<!-- <script src = "semesterPlanner.js"></script> -->
</body>



</html>
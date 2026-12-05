<?php

include "../db_connect.php";
/*  reminder the sign and meaning :
-> get a variable or method        ,from an obj
:: get a Satic variable or method  , without need an obj
. concacinate strings 
=> associate a key with the value in an array like ['coursename'=> 'web'] [arraykey => value]
 left??right   if the left there take it otherwise if null take the right 
 put  l??'' or l??0  whren read from $_POST inside the methd wating the ueser to enter the value 
 */


class Course{
    public $id;
    public $name;
    public $credits;
    public $grade;
   

     

    public function __construct(int $id,String $name,int $credits ,string $grade){
        $this->id=$id; 
        $this->name=$name; // the class's $name store the parameter of this constructor
        $this->credits=$credits; 
        $this->grade=$grade; 
         

    

    }

//grading scale
public static $gradePoints = array(
    "A" => 4.0,
    "A-"=> 3.7,
    "B+"=> 3.3,
    "B" => 3.0,
    "B-"=> 2.7,
    "C+"=> 2.3,
    "C" => 2.0,
    "C-"=> 1.7,
    "D+"=> 1.3,
    "D" => 1.0,
    "F" => 0.0
);

    // re_take the data from mySQL and maka an bj for each record
public static function getCourse($result) { // static? bz we need to call fun directly with classname NO need Obj
      $CourseList = array();
    while($row=$result->fetch_assoc()){
        $CourseList[]= new Course(
                              (int)  $row['id'],
                               (string) $row['name'],
                               (int) $row['credits'],
                              (string)  $row['grade']
                                )  ;
    }

return $CourseList;
}

public static function calcGpa(array $courseList){
    $totalPoints=0.0; $totalCredits=0;
    foreach($courseList as $item){
        // jst to be sure that they are clean if we type it manually in sql
        $gradeKey=strtoupper(trim(   (string)$item->grade    ));
        // self means from this class get a static thing like method or variable (here we want the array up thaare)
        $points=self::$gradePoints[$gradeKey]??0.0 ;
        $credits= (int) $item->credits ;

        if ($credits>0){
            $totalPoints+=($points*$credits);
            $totalCredits+=$credits;
        }
        

    }
    if($totalCredits===0){return 0.0;}
    return round($totalPoints / $totalCredits , 2);
}

public static function  displayCourses($CourseList){

     foreach ($CourseList as $item){
   
    echo " <tr>".
                "<td>" . $item->name              . "</td>".
                "<td>" . $item->credits               . "</td>".
                "<td>" . $item->grade            . "</td>".
             
                

          "</tr>";

     }
    
     return;

    }

public static function  addCourse($conn){
    // read from post
     $course= (string) trim($_POST['courseName']??'');
     $credits= (int)($_POST['creditHours']??0);
     $grade = (string)($_POST['courseGrade']);

   if ($course!=='' && $grade!==''&&  $credits>0 ){
            // save the risky signs liks "" ''
           $courseSafe = mysqli_real_escape_string($conn, $course);
           $gradeSafe = mysqli_real_escape_string($conn, $grade);
           $sql = "INSERT INTO courses (name, credits, grade) VALUES ('$courseSafe', $credits, '$gradeSafe')";
           mysqli_query($conn, $sql);
        }
}



public static function  searchCourse($conn){
    $search= (String)trim($_POST['searchCourseName']??'' );

    if ($search === ''){ return  "Please enter a course name";}
    
      $searchSafe = mysqli_real_escape_string($conn, $search);
   // % any chars befre or after
           $sql = " select * from courses where lower(name)like lower('%$searchSafe%') LIMIT 1"; 
           $result=mysqli_query($conn, $sql);

         // if quiry succsess and then we take/fetch one row from the quiry result ad assocuative arry that its keys are the cols 
           if($result && $row = $result-> fetch_assoc()){
          
           $course= (string) $row['name'];
           $credits=  (int) $row['credits'];
           $grade = (string)  $row['grade'];
         

           return $course. "-" . $grade ; }
         
           
      return "course not found.";
}

public static function  deleteCourse($conn){
    // read from post
    $courseName= (String)trim(($_POST['delcourseName'])??'');
   if ($courseName !==''){
      $courseSafe = mysqli_real_escape_string($conn, $courseName);
   
           $sql = " delete from courses where name='$courseSafe'";
           mysqli_query($conn, $sql);}
        
}
public static function  updateCourse($conn){
    // read from post
    $courseName= (String)trim(($_POST['upcourseName'])??'');
    $credits= (int)($_POST['upcreditHours']??0);
    $grade = (string)($_POST['upcourseGrade']);

   if ($courseName !==''){
      $courseSafe = mysqli_real_escape_string($conn, $courseName);
   
           $sql = " UPDATE courses SET name = '$courseSafe' , credits = $credits , grade ='$grade'where name = '$courseSafe'";
           mysqli_query($conn, $sql);}
        
}
}//done class stuff


//what method ?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['addCourse'])) { Course::addCourse($conn);} 
    elseif (isset($_POST['searchCourse'])) { Course::searchCourse($conn); }
    elseif (isset($_POST['deleteCourse'])) { Course::deleteCourse($conn); }
    elseif (isset($_POST['upCourse'])) { Course::updateCourse($conn); }
    }


?>
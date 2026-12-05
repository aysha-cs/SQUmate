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


class Attendance{
    public $id;
    public $course;
    public $total;
    public $attended ;

     

    public function __construct(int $id,String $course,int $total ,int $attended){
        $this->id=$id; 
        $this->course=$course; // the class's $course store the parameter of this constructor
        $this->total=$total; 
        $this->attended=$attended; 
         

    

    }

    // re_take the data from mySQL and maka an bj for each record
public static function getAttendance($result) { // static? bz we need to call fun directly with classname NO need Obj
      $attendanceList = array();
    while($row=$result->fetch_assoc()){
        $attendanceList[]= new Attendance(
                              (int)  $row['id'],
                               (string) $row['course'],
                               (int) $row['total'],
                              (int)  $row['attended']
                                )  ;
    }

return $attendanceList;
}
// 

public static function  displayAttendance($attendanceList){

     foreach ($attendanceList as $item){
        $attendance=round((($item->attended)/($item->total))*100 ,2);

    echo " <tr>".
                "<td>" . $item->course              . "</td>".
                "<td>" . $item->total               . "</td>".
                "<td>" . $item->attended            . "</td>".
                "<td>" . $attendance     . "</td>".
                

          "</tr>";

     }
    
     return;

    }

public static function  addAttendance($conn){
    // read from post
     $course= (string) trim($_POST['courseName']??'');
     $total= (int)($_POST['totalClasses']);
     $attended = (int)($_POST['attendedClasses']);

   if ($course!=='' &&  $total>0 &&  $attended>=0 && $attended<=$total ){
            // save the risky signs liks "" ''
           $courseSafe = mysqli_real_escape_string($conn, $course);
           $sql = "INSERT INTO attendance (course, total, attended) VALUES ('$courseSafe', $total, $attended)";
           mysqli_query($conn, $sql);
        }
}


public static function  deleteAttendance($conn){
    // read from post
    $courseName= (String)trim(($_POST['courseName'])??'');
   if ($courseName !==''){
      $courseSafe = mysqli_real_escape_string($conn, $courseName);
   
           $sql = " delete from attendance where course='$courseSafe'";
           mysqli_query($conn, $sql);}
        
}

public static function  searchAttendance($conn){
    $search= (String)trim($_POST['searchCourseName']??'' );

    if ($search === ''){ return  "Please enter a course name";}
    
      $searchSafe = mysqli_real_escape_string($conn, $search);
   // % any chars befre or after
           $sql = " select * from attendance where lower(course)like lower('%$searchSafe%') LIMIT 1"; 
           $result=mysqli_query($conn, $sql);

         // if quiry succsess and then we take/fetch one row from the quiry result ad assocuative arry that its keys are the cols 
           if($result && $row = $result-> fetch_assoc()){
          
           $course= (string) $row['course'];
           $total=  (int) $row['total'];
           $attended = (int)  $row['attended'];
           $attendance=round((($attended)/($total))*100 ,2 );

           return $course. "-" . $attendance ."% Attendance"; }
         
           
      return "course not found.";
}
public static function  updateCourse($conn){
    // read from post
    $course= (string) trim($_POST['upcourseName']??'');
     $total= (int)($_POST['uptotalClasses']);
     $attended = (int)($_POST['upattendedClasses']);

   if ($course !==''){
      $courseSafe = mysqli_real_escape_string($conn, $course);
   
           $sql = " UPDATE attendance SET course = '$courseSafe' , total = $total , attended ='$attended'where course = '$courseSafe'";
           mysqli_query($conn, $sql);}
        
}

  
}//done class stuff


//what method ?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['addCourse'])) { Attendance::addAttendance($conn);} 
    elseif (isset($_POST['deleteCourse'])) { Attendance::deleteAttendance($conn); }
    elseif (isset($_POST['updateCourse'])) { Attendance::updateCourse($conn); }
}

?>
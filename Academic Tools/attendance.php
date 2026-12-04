<?php

include "../db_connect.php";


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
        $attendance=round((($item->attended)/($item->total))*100);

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
     $course= (string) trim($_POST['courseName']);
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
    $courseName= (String)trim(($_POST['courseName']));
   if ($courseName !==''){
      $courseSafe = mysqli_real_escape_string($conn, $courseName);
   
           $sql = " delete from attendance where course='$courseSafe'";
           mysqli_query($conn, $sql);}
        
}

public static function  searchAttendance($conn){
    $courseName= (String)strtolower(trim(($_POST['courseName'])));
    $result=
    if ($courseName === ''){
       $result=  "Please enter a course name";
       return;
    }
    result->textContent = "Course not found";
}


  
}//done class stuff


//what method ?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['addCourse'])) { Attendance::addAttendance($conn);} 
    elseif (isset($_POST['deleteCourse'])) { Attendance::deleteAttendance($conn); }
}

?>
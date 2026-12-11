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


class Grade{
    public $id;
    public $assessment;
    public $mark;
    public $totalMarks;
    public $weight;
   
    public static $grades=array();

     

    public function __construct(int $id,String $assessment,float $mark , float $totalMarks , float $weight){
        $this->id=$id; 
        $this->assessment=$assessment; // the class's $name store the parameter of this constructor
        $this->mark=$mark; 
        $this->totalMarks=$totalMarks; 
        $this->weight=$weight; 
         

    

    }



    // re_take the data from mySQL and maka an bj for each record
public static function getGrades($result) { // static? bz we need to call fun directly with classname NO need Obj
      $GradesList = array();
    while($row=$result->fetch_assoc()){
        $GradesList[]= new Grade(
                              (int)  $row['id'],
                               (string) $row['assessment'],
                               (float) $row['mark'],
                               (float) $row['totalMarks'],
                               (float) $row['weight'],
                                )  ;
    }

return $GradesList;
}



public static function  displayGrades($GradesList){

     foreach ($GradesList as $item){
   $weightedScore=($item->totalMarks >0) ? round( (  ($item->mark / $item->totalMarks)*$item->weight ) ,2) :0 ;
    echo " <tr>".
                "<td>" . $item->assessment              . "</td>".
                "<td>" . $item->mark                   . "</td>".
                "<td>" . $item->totalMarks            . "</td>".
                "<td>" . $item->weight            . "</td>".
                "<td>" . $weightedScore            . "</td>".
             
                

          "</tr>";

     }
    
     return;

    }

public static function  addGrade($conn){
    // read from post
     $assessment= (string) trim($_POST['assessment']??'');
     $mark= (float)($_POST['mark']??0);
     $totalMarks= (float)($_POST['totalMarks']??0);
     $weight= (float)($_POST['weight']??0);
     
   
     if ($mark > $totalMarks){
        echo ("Mark cannot be greater than total marks");
        return;
    }
    

   if ($assessment!=='' && $totalMarks>0  && $mark>=0 && $mark<=$totalMarks && $weight>0 && $weight<=100){
            // save the risky signs liks "" ''
           $assessmentSafe = mysqli_real_escape_string($conn, $assessment);
          
           $sql = "INSERT INTO grades ( assessment, mark, totalMarks, weight) VALUES ( '$assessmentSafe', $mark, $totalMarks, $weight)";
           mysqli_query($conn, $sql);
        }
}



public static function  searchGrade($conn){
    $search= (String)trim($_POST['searchedGrade']??'' );

    if ($search === ''){ return  "Please enter a course name";}
    
      $searchSafe = mysqli_real_escape_string($conn, $search);
   // % any chars befre or after
           $sql = " select * from grades where lower(assessment)like lower('%$searchSafe%') LIMIT 1"; 
           $result=mysqli_query($conn, $sql);

         // if quiry succsess and then we take/fetch one row from the quiry result ad assocuative arry that its keys are the cols 
           if($result && $row = $result-> fetch_assoc()){
          
           $assessment= (string) $row['assessment'];
           $mark=  (float) $row['mark'];
           $totalMarks=  (float) $row['totalMarks'];
           $weight=  (float) $row['weight'];
           

           return $assessment. " : " . $mark . " out of " . $totalMarks. " of weight " . $weight ; }
         
           
      return "course not found.";
}
//stoped here
public static function  deleteGrade($conn){
    // read from post
    $assessment= (String)trim(($_POST['delassessment'])??'');
   if ($assessment !==''){
      $assessmentSafe = mysqli_real_escape_string($conn, $assessment);
   
           $sql = " delete from grades where assessment ='$assessmentSafe'";
           mysqli_query($conn, $sql);}
        
}
public static function  updateGrade($conn){
    // read from post
    $assessment= (String)trim(($_POST['upassessment'])??'');
    $mark= (float)($_POST['upmark']??0);
    $totalMarks= (float)($_POST['uptotalMarks']??0);
    $weight= (float)($_POST['upweight']??0);
    

   if ($assessment !=='' && $totalMarks>0 && $mark>=0 && $mark<=$totalMarks && $weight>=0 && $weight<= 100 ){
      $assessmentSafe = mysqli_real_escape_string($conn, $assessment);
   
           $sql = " UPDATE grades SET mark = $mark, totalMarks = $totalMarks, weight = $weight WHERE assessment = '$assessmentSafe'";
           mysqli_query($conn, $sql);}
        
}
}//done class stuff


//what method ?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['addGrade'])) { Grade::addGrade($conn);} 
    elseif (isset($_POST['searchGrade'])) { Grade::searchGrade($conn); }
    elseif (isset($_POST['deleteGrade'])) { Grade::deleteGrade($conn); }
    elseif (isset($_POST['upGrade'])) { Grade::updateGrade($conn); }
    }


?>
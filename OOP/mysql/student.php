

<?php 
include (__DIR__ ."/config.php");

class Student{
public $DBconn;
function __construct($conn)
{
 $this->DBconn=$conn;
}

function getData(){
    $getStudents = $this->DBconn->prepare("SELECT * FROM students");
    $getStudents->execute();
    $result = $getStudents->fetchAll();
   echo "<pre>";
    print_r($result);
}

function insertData(){
    $sqlQuery = ("INSERT INTO students (name, course, batch, city, year) VALUES ('Shah', 'PHP', 'Evening', 'Islamabad', '1st')");
    $student=$this->DBconn->prepare($sqlQuery);
    $result=$student->execute();
    if($result){
        echo "Data inserted";
    }else{
        echo "Operation failed";
    }
}

function updateData(){
     $sqlQuery = ("UPDATE students SET name ='Shahzeb',year='2nd' WHERE id = 18");
    $student=$this->DBconn->prepare($sqlQuery);
    $result=$student->execute();
    if($result){
        echo "Data updated";
    }else{
        echo "Operation failed";
    }
}

function deleteData(){
 $sqlQuery = ("DELETE FROM students WHERE id = 18");
    $student=$this->DBconn->prepare($sqlQuery);
    $result=$student->execute();
    if($result){
        echo "Data deleted";
    }else{
        echo "Operation failed";
    }

}


function insertDataWithRequest($request){
    // print_r($request);

    $name = $request['name'];
    $course = $request['course'];
    $batch = $request['batch'];
    $city = $request['city'];
    $year = $request['year'];
    $sqlQuery = ("INSERT INTO students (name, course, batch, city, year) VALUES (?,?,?,?,?)");
    $student=$this->DBconn->prepare($sqlQuery);
    $result=$student->execute([$name, $course, $batch, $city, $year]);
    if($result){
        echo "Data inserted";
    }else{
        echo "Operation failed";
    }
}

}

$student = new Student($conn);
// $student->getData();
// $student->insertData();
// $student->updateData();
// $student->deleteData();

if(isset($_POST['name'])){
 $student-> insertDataWithRequest($_POST);
}
?>
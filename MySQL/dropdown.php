<?php 
include (__DIR__ ."/config.php");
$getStudent = $conn->prepare("SELECT id, name FROM students ");
$getStudent->execute();
$studentData = $getStudent->fetchAll();


echo "<select>";
echo "<option>Select Name</option>";
foreach($studentData as $student){
    echo "<option value = ".$student['id'].">" . $student['name']."</option>";
}

echo "</select>";
?>
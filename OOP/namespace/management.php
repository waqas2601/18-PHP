

<?php 
include (__DIR__ ."/teacher.php");
include (__DIR__ ."/student.php");

$teacher = new teacher\JoiningDetails();
$teacher-> joiningDate();

echo "<br>";

$student = new student\JoiningDetails();
$student-> admissionDate();
?>

 
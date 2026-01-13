<form action="" method="post">
    <input type="text" placeholder="Enter name" name="name" required>
    <br><br>
    <input type="text" placeholder="Enter course" name="course" required>
    <br><br>
    <input type="text" placeholder="Enter batch" name="batch" required>
    <br><br>
    <input type="text" placeholder="Enter city" name="city" required>
    <br><br>
    <input type="text" placeholder="Enter year" name="year" required>
    <br><br>
    <button type="submit">Add New Student</button>
</form>

<?php 
if(isset($_POST['name'])){
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);
    $batch = trim($_POST['batch']);
    $city = trim($_POST['city']);
    $year = trim($_POST['year']);
    
    include(__DIR__ . "/config.php");
    
    $student = $conn->prepare("INSERT INTO students (name, course, batch, city, year) VALUES (?, ?, ?, ?, ?)");
    
    $result = $student->execute([$name, $course, $batch, $city, $year]);
    
    if($result){
        echo "Data inserted successfully";
    } else {
        echo "Data insertion failed";
    }
}
?>
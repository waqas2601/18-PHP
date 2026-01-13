<?php
include(__DIR__ . "/config.php");
if (isset($_GET['id'])) {
    try {
        $id = $_GET['id'];
        $getStudent = $conn->prepare("SELECT * FROM students WHERE id=?");
        $getStudent->execute([$id]);
        $student = $getStudent->fetch(PDO::FETCH_ASSOC);

        if(!$student){
            die("Student not found!");
        }
    } catch (PDOException $e) { 
  die("Error: " . $e->getMessage());
    }
} else{
    die("No ID provided!");
}
?>

<form action="update.php" method="post">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

      <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
    <br><br>
    
    <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>" required>
    <br><br>
    
    <input type="text" name="batch" value="<?php echo htmlspecialchars($student['batch']); ?>" required>
    <br><br>
    
    <input type="text" name="city" value="<?php echo htmlspecialchars($student['city']); ?>" required>
    <br><br>
    
    <input type="text" name="year" value="<?php echo htmlspecialchars($student['year']); ?>" required>
    <br><br>
    
    <button type="submit">Update Student</button>
</form>
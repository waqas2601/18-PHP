<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . "/config.php");

if(isset($_POST['delete'])){
    try {
        $id = $_POST['delete'];
        
        $deleteStmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        
        if($deleteStmt->execute([$id])){
            echo "<p style='color: green;'>Record deleted successfully!</p>";
        } else {
            echo "<p style='color: red;'>Record deletion failed!</p>";
        }
           header("Location: " . $_SERVER['PHP_SELF']);
            exit();
    } catch(PDOException $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}

try {
    $students = $conn->prepare("SELECT * FROM students");
    $students->execute();
    $result = $students->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($result) > 0) {
        echo "<table border='1'>";  
        echo "<tr>
            <th>Name</th>
            <th>Course</th>
            <th>Batch</th>
            <th>City</th>
            <th>Year</th>
            <th>Action</th>
        </tr>";
        
        foreach($result as $student){
            echo "<tr>
                <td>" . htmlspecialchars($student['name']) . "</td>
                <td>" . htmlspecialchars($student['course']) . "</td>
                <td>" . htmlspecialchars($student['batch']) . "</td>
                <td>" . htmlspecialchars($student['city']) . "</td>
                <td>" . htmlspecialchars($student['year']) . "</td>
                <td>
                    <form method='post' style='display: inline;'>
                        <button name='delete' value='" . $student['id'] . "' onclick='return confirm(\"Are you sure you want to delete this record?\")'>Delete</button>
                    </form>
                </td>
                <td><a href='edit.php?id=".$student['id']."'>Edit</a></td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No students found.</p>";
    }
} catch(PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
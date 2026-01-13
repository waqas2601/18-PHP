
<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include (__DIR__ . "/config.php");

$searchTerm = '';
if(isset($_GET['search'])){
    $searchTerm = trim($_GET['search']);
}

try{
    if(!empty($searchTerm)){
     $students = $conn->prepare("SELECT * FROM students WHERE name LIKE ? OR course LIKE ? OR batch LIKE ? OR city LIKE ? OR year LIKE ?");
     $searchPattern = "%$searchTerm%";
     $students->execute([$searchPattern,$searchPattern,$searchPattern,$searchPattern,$searchPattern,]);
    }else{
$students = $conn->prepare("SELECT * FROM students");
$students->execute();
    }
        $result = $students->fetchAll(PDO::FETCH_ASSOC);

}catch(PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<form method="get" action="">
    <input type="text" name="search" placeholder="Search by name, course, city, year, or batch" 
           value="<?php echo htmlspecialchars($searchTerm); ?>" style="width: 300px; padding: 5px;">
    <button type="submit">Search</button>
    
    <?php if(!empty($searchTerm)): ?>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>">
            <button type="button">Clear Search</button>
        </a>
    <?php endif; ?>
</form>

<br>

<?php if(count($result) > 0): ?>
    <table border='1'>
        <tr>
            <th>Name</th>
            <th>Course</th>
            <th>Batch</th>
            <th>City</th>
            <th>Year</th>
            <th>Actions</th>
        </tr>
        
        <?php foreach($result as $student): ?>
            <tr>
                <td><?php echo htmlspecialchars($student['name']); ?></td>
                <td><?php echo htmlspecialchars($student['course']); ?></td>
                <td><?php echo htmlspecialchars($student['batch']); ?></td>
                <td><?php echo htmlspecialchars($student['city']); ?></td>
                <td><?php echo htmlspecialchars($student['year']); ?></td>
                <td>
                    <a href='edit.php?id=<?php echo $student['id']; ?>'>
                        <button>Edit</button>
                    </a>
                    <form method='post' style='display: inline;'>
                        <button name='delete' value='<?php echo $student['id']; ?>' 
                                onclick='return confirm("Are you sure?")'>Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <p>Showing <?php echo count($result); ?> student(s)</p>
<?php else: ?>
    <p>No students found <?php echo !empty($searchTerm) ? "for \"$searchTerm\"" : ""; ?></p>
<?php endif; ?>
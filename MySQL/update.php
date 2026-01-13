

<?php 
include (__DIR__ ."/config.php");

if(isset($_POST['id'])){
    try{
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $course = trim($_POST['course']);
        $batch = trim($_POST['batch']);
        $city = trim($_POST['city']);
        $year = trim($_POST['year']);

        $updateStmt = $conn->prepare("UPDATE students SET name =?, course=?, batch=?, city=?, year=? WHERE id = ?");

        if($updateStmt->execute([$name, $course, $batch, $city, $year, $id])){
            header("Location: delete_edit.php");
            exit();
        }else{
            echo 'Update failed';
        }
    }catch(PDOException $e){
        die("Error: " . $e->getMessage());
    }
}else{
    die("No data provided");
}

?>
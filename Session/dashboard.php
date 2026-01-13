


<?php 
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");

}

echo "Welcome" . $_SESSION['user'];
echo "<br>";
echo "<a href = 'logout.php'>Logout</a>";
?>


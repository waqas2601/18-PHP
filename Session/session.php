

<?php 
session_start();

$_SESSION["username"] = "Waqas";
$_SESSION["role"] = "Admin";

echo "Session data is set";
echo "<br>";
?>

<?php

echo "Username: " . $_SESSION["username"];
echo "<br>";
echo "Role: " . $_SESSION["role"];
?>


<?php
session_destroy();

echo "Session destroyed";
echo "<br>";
?>

<a href="login.php">Login</a>
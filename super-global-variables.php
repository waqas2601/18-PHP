

<?php

// 1. $_GET
$name = $_GET['name'];

// 2. $_POST
$name = $_POST['name'];


// 3. $_REQUEST
$name = $_REQUEST['name'];


// 4. $_SERVER
echo $_SERVER['PHP_SELF'];
echo $_SERVER['SERVER_NAME'];
echo $_SERVER['REQUEST_METHOD'];


// 5. $_SESSION
$_SESSION['username'] = "Waqas";


// 6. $_COOKIE
$_COOKIE['user'];

// 7. $_FILES
$_FILES['image']['name'];


// 8. $GLOBALS
$x = 10;
function test() {
  echo $GLOBALS['x'];
}


?>

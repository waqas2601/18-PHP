

<?php 
session_start();

if(isset($_POST['login'])){
    $_SESSION['user'] = $_POST['name'];
    header("Location: dashboard.php");
}
?>


<form action="" method="post">

<input type="text" name="name" placeholder="Enter name">
<button name="login">Login</button>
</form>
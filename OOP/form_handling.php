
<?php 

class User{
    function getName($name){
        echo "User name is $name";
    }
}
if(isset($_POST['user'])){
$user = new User();
$user->getName($_POST['user']);

}



?>


<form action="" method="post">

<input type="text" name="user" placeholder="Enter User Name">
<br><br>
<button>Call function</button>
</form>

<!-- Public  -->

<?php 
class User {
    public $name = "Waqas";

    public function showName() {
        echo $this->name;
    }
}

$user = new User();
// echo $user->name;      
$user->showName();    
echo "<br>";
?>


<!-- Protected  -->

<?php 

class User1 {
    protected $email = "test@gmail.com";
}

class Student extends User1 {
    public function showEmail() {
        echo $this->email;   
    }
}

$student = new Student();
$student->showEmail();     
// echo $student->email;   //  error
echo '<br>';

?>

<!-- Private  -->

<?php 
class User2 {
    private $password = "12345";

    public function showPassword() {
        echo $this->password;   
}
}
$user = new User2();
$user->showPassword();        
// echo $user->password;      //  error

?>
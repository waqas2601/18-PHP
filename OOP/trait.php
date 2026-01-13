

<?php 
trait parentCompany1{
    function getTotalEmp(){
        echo 500;
    }
}

trait parentCompany2{
    function getTotalOffice(){
        echo 10;
    }
}

class Company{
    use parentCompany1;
    use parentCompany2;
}

$cmp = new Company;
$cmp -> getTotalEmp();
echo "<br>";

$cmp->getTotalOffice();
echo "<br>";

?>

<?php
trait Logger {
    public function log($message) {
        echo "Log message: $message <br>";
    }
}



class User {
    use Logger;
}

class Admin {
    use Logger;
}

$user = new User();
$user->log("User logged in");

$admin = new Admin();
$admin->log("Admin logged in");
?>
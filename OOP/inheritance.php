
<?php 

class UserAuth{
function login($userType){
        echo "$userType  logged in";
    }
}


class Students extends UserAuth{
    function getName(){
        echo "waqas";
    }
}

class Teacher extends UserAuth{
  function getSkill(){
    echo "DSA";
  }
}

$s1 = new Students();
$s1->login("student");
echo "<br>";
$s1->getName();

echo "<br>";
$t1 = new Teacher();
$t1->login("teacher");
?>
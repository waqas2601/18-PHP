

<?php 
class Fruits{
    function getName(string $name){
        echo $name;
    }
}

$f1 = new Fruits;
$f1->getName("Apple");

echo "<br>";

function showNames(array $names){
    print_r($names);
}

showNames(["Waqas", "Ali"]);
?>
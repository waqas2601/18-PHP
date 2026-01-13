

<?php 
class Properties{
    public $name = "Waqas";
    function getName(){
        echo $this->name;
    }
    function updateName(){
        $this->name="Vikki";
    }
}

$p1 = new Properties();

$p1 -> updateName();
$p1->getName();
?>
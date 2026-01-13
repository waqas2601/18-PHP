
<!-- Child gets features from parent  -->

<?php 
class Animal {
    public $name;
    
    public function eat() {
        return "$this->name is eating";
    }
    
    public function sleep() {
        return "$this->name is sleeping";
    }
}

// Child class (inherits + adds more)
class Dog extends Animal {
    
    public function bark() {
        return "$this->name says Woof!";
    }
}

class Cat extends Animal {
    
    public function meow() {
        return "$this->name says Meow!";
    }
}

$dog = new Dog();
$dog->name = "Buddy";
echo $dog->eat();    
echo "<br>";
echo $dog->sleep();  
echo "<br>";
echo $dog->bark();   
echo "<br>";


$cat = new Cat();
$cat->name = "Whiskers";
echo $cat->eat();  
echo "<br>";
echo $cat->meow();   
?>
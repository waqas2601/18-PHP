

<?php 
interface Animal{
    public function sound();
}

class Dog implements Animal{
    public function sound(){
        echo "Dog barks";
    }
}

class Cat implements Animal{
    public function sound(){
        echo "Cat meows";
    }
}

$dog = new Dog();
$dog->sound();

echo "<br>";

$cat = new Cat();
$cat->sound();
?>
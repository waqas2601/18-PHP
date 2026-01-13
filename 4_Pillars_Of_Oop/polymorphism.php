

<!-- Same method name, different behaviors  -->


<?php 
class Animal {
    public function makeSound() {
        return "Some generic sound";
    }
}

class Dog extends Animal {
    public function makeSound() {  // Same method name
        return "Woof! Woof!";      // Different behavior
    }
}

class Cat extends Animal {
    public function makeSound() {  // Same method name
        return "Meow! Meow!";      // Different behavior
    }
}

class Cow extends Animal {
    public function makeSound() {  // Same method name
        return "Moo! Moo!";        // Different behavior
    }
}

$animals = [
    new Dog(),
    new Cat(),
    new Cow()
];

foreach($animals as $animal) {
    echo $animal->makeSound() . "<br>";
}

?>
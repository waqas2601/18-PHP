
<?php 

// A final class cannot be inherited.

final class Animal {
    public function sound() {
        echo "Animal sound";
    }
}


// class Dog extends Animal {     Not allowed;
// }


// A final method cannot be overridden in child classes.

class Animal2 {
    final public function eat() {
        echo "Animal is eating";
    }
}

// class Dog extends Animal {
//     public function eat() {
//         echo "Dog is eating"; // ERROR    Not allowed;
//     }
// }

?>
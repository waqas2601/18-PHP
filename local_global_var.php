

<!-- Local Variable  -->

<!-- A local variable is declared inside a function.

It can be used only inside that function.

It does not exist outside the function. -->

<?php 
function test (){
    $name = "Waqas";
    echo $name;


}

test();
echo "<br>";
?>
<!-- 
Global Variables

A global variable is declared outside a function.

It is not directly accessible inside a function.

To use it inside a function, you must use the global keyword. -->

<?php 
$name = "Waqas";

function showName(){
    global $name;
    echo $name;

}

showName();
?>
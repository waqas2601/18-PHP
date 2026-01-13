

<?php 
// Check if its an array or not 
$users = ["waqas", "ahmad", "shah", "khan"];
// $users = "Waqas";

if(is_array($users)){
    echo "This is an array";

}else{
    echo "This is not an array";

}
echo "<br>";
// count elements in array 

echo count($users); 
echo "<br>";

// unseting an element in array 
unset($users[2]);
print_r($users);
echo "<br>";

// push element in array at the end 
array_push($users, "John");
print_r($users);
echo "<br>";

// pop element in array at the end 
array_pop($users);
print_r($users);
echo "<br>";


// getting keys from the array 
$user = ["name" => "Waqas", "age" => 20, "city" =>"Mardan"];
print_r(array_keys($user));
echo "<br>";


// converting array into string
echo implode($users);
echo"<br>";

// converting string into an array 
$str = "hello how are you";
print_r(explode(" ", $str));
echo "<br>";


// merging to arrays 
print_r(array_merge($users, $user));
echo "<br>";

// getting one element of duplicate elements in an array 
$users = ["waqas", "ahmad", "shah", "khan", "ahmad"];
print_r(array_unique($users));

?>
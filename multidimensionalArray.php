
<!-- Indexed Multidimensional Array -->
<?php 
$users = [
   ["Waqas", 22, "Lahore"],
    ["Ahmad", 25, "Karachi"],
    ["Ali", 30, "Peshawar"]
];
echo $users[0][0];
echo "<br>";

echo $users[1][2];
echo "<br>";

for($i=0; $i<count($users);$i++){
    print_r($users[$i]);
    echo "<br>";
}

echo "<br>";

// <!-- Associative Multidimensional Array -->

$users = [
    [
        "name" => "Waqas",
        "age" => 22,
        "city" => "Lahore"
    ],
    [
        "name" => "Ahmad",
        "age" => 25,
        "city" => "Karachi"
    ]
];

echo $users[0]["name"]; 
echo "<br>";

echo $users[1]["city"]; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variable Rules</title>
</head>
<body>
    <?php


 
    echo "<h1> Variables Rule </h1>";
//     Variables must start with $

// Variable name must start with a letter or _

// It cannot start with a number

// Variable names are case-sensitive

// No spaces allowed in variable names

// Use _ instead of spaces

// Always end statements with ;

$name = "Waqas";      // ✅ valid
$1name = "Waqas";     // ❌ starts with number
$my name = "Ali";     // ❌ space not allowed
$my-name = "Ali";     // ❌ hyphen not allowed

echo $name;
?>
</body>
</html>
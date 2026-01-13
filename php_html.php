<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP with html</title>
</head>
<body>
    <?php 
    echo "<h1 style ='color:red' > PHP with html</h1>";
    $name = "Waqas";
    echo "<h2 style=color:orange>$name </h2>";
    ?>

    <h1>
        My name is <?php echo $name ?>
    </h1>
</body>
</html>
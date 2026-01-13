<?php 
$users = [
    ["Waqas", "25", "Pakistan"],
    ["Ali", "22", "Lahore"],
    ["Ahmed", "30", "Karachi"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Table Example</title>
</head>
<body>

<h1>User Data</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>City</th>
    </tr>

    <?php
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . $user[0] . "</td>";
        echo "<td>" . $user[1] . "</td>";
        echo "<td>" . $user[2] . "</td>";
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>

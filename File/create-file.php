<!DOCTYPE html>
<html>
<head>
    <title>Save Form Data</title>
</head>
<body>

<form method="post">
    Name: <input type="text" name="name">
    <br><br>
    Message: <input type="text" name="message">
    <br><br>
    <button type="submit" name="save">Save</button>
</form>

</body>
</html>


<?php 
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $message = $_POST['message'];

    $file = fopen("data.txt", "a");

    fwrite($file, "Name: $name | Message: $message\n");

    fclose($file);

    echo "Data saved in file successfully";
}
?>

<?php 
$file = fopen("text.txt", "w");
fwrite($file, "Hello PHP File");
fclose($file);
echo "File created successfully";
?>
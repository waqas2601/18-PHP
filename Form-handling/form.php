
<?php
print_r($_POST);
echo "<br>";
if (isset($_POST['name'])) {
    echo "User name is " . $_POST['name'];
    echo "<br>";
    echo "User email is " . $_POST['email'];
    echo "<br>";
    echo "User password is " . $_POST['password'];
    echo "<br>";
}
?>


<h1>Data type</h1>

<h3>string</h3>
<?php
$name = "M Waqas";
echo var_dump($name);
?>

<h3>integer</h3>
<?php 
$num = 10;
echo var_dump($num)
?>

<h3>float</h3>

<?php 
$numFloat = 10.1;
echo var_dump($numFloat);
?>

<h3>boolean</h3>
<?php 
$bool = true;
echo var_dump($bool)
?>

<h3>Array</h3>

<?php 
$arr = ["waqas", "ahmad", "khan"]; 
echo var_dump($arr);
?>

<h3>null</h3>
<?php 
$empty = null;
echo var_dump($empty);
?>

<h3>class</h3>

<?php 
// $user = new className();

$connection = ftp_connect("127.0.0.1") or die("localhost not found");
echo var_dump($connection);
?>
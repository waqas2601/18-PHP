
<!-- Convert php array to json  -->
<?php 
$data = ["name" => "Waqas", "age"=> 20, "city" => "Mardan"];
$jsonData = json_encode($data);
echo $jsonData;
echo "<br>";
?>



<!-- Convert JSON to PHP -->

<?php 
$json = '{"name":"Waqas", "age":20, "city":"Mardan"}';

$data = json_decode($json, true);
echo $data["name"];
echo "<br>";
?>

<!-- JSON with Indexed Array -->

<?php
$users = ["Waqas", "Ali", "Ahmad"];
echo json_encode($users);
?>

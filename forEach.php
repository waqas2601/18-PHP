

<?php 

$users = ["waqas","ahmad", "khan", "shah"];
foreach($users as $x){

    if($x == "khan"){
        continue;
    }
    echo "<h3>".$x."<h3/>";
}
?>

<!-- Die  -->
<?php 
$conn = "Database";
// $conne = "Wrong DB"

if(!$conn){
die("Database connection failed");
}

?>

<!-- Exit  -->

<?php 
$age = 19;
// $age = 17;

if($age < 18){
    exit("Access denied");
}
?>
<!-- exit() = die() (no functional difference). -->


<!-- return  -->

<?php 

function add($a, $b) {
    return $a + $b;
}

echo add(2, 3); 
?>

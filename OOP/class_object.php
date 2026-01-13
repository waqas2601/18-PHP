

<?php 
class MathOperations{
    public  $val = 30;
    function sum($a, $b){
        echo $a+$b+$this->val;
    }
}

$maths = new MathOperations();
$maths->sum(20,30);
echo "<br>";

$maths1 = new MathOperations();
$maths1->sum(100,200);
?>
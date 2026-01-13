 

 <?php 
 class Teacher {
    public $city = "Mardan";
    function nextExam(){
        echo "next exam is English";
    }
    function age(){
        echo "my age is 40";
    }
 }


 class Student extends Teacher{
function age(){
    echo "my age is 20";
}
 }


 $st1 = new Student();
 $st1->age();
 echo "<br>";
 echo $st1->city;
 ?>
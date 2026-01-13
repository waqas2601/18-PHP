

<?php 
trait ParentCompany1{
  function getEmp(){
        echo 200;
    }
}

trait ParentCompany2{
  function getEmp(){
        echo 300;
    }
}
class Company{
  use ParentCompany1;
  use ParentCompany2{
    ParentCompany1::getEmp insteadof ParentCompany2;
  }

   
}

$c1 = new Company();
$c1->getEmp();
?>
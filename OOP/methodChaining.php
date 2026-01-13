

<?php 
class Company{
    function getName(){
        echo "This is Honda Motors. ";
        return $this;

    }

       function getEmp(){
        echo "Honda has 30k Employees. ";
        return $this;

    }

       function getTotalOffice(){
        echo "And Honda has 30 Offices";
    }
}

$company = new Company();
$company->getName()->getEmp()->getTotalOffice();

?>
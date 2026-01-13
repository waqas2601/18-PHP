
<!-- Keep things private and controlled  -->

<?php 
class BankAccount{
    private $balance = 1000;

    public function deposit($amount){
        if($amount > 0){
            $this->balance += $amount;
        }
    }

    public function withdraw($amount){
        if($amount > 0 && $amount <= $this->balance){
            $this->balance -= $amount;
        }
    }

    public function getBalance(){
        return $this->balance;
    }
}

$account = new BankAccount();
// $account->balance = 999999;  Error - bcz you cant chnage the data in encapsulation 
$account->deposit(500);
echo $account->getBalance();
echo "<br>";
$account->withdraw(1000);
echo $account->getBalance();

?>
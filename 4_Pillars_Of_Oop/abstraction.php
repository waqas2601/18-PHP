

<!-- Hide complex details, show only what's needed  -->

<?php 
abstract class PaymentMethod {
    abstract public function pay($amount);  // Every payment MUST have this
    
    public function generateReceipt() {
        return "Receipt generated";
    }
}

class CreditCard extends PaymentMethod {
    public function pay($amount) {
        // Credit card specific logic
        return "Paid $amount Rs via Credit Card";
    }
}

class PayPal extends PaymentMethod {
    public function pay($amount) {
        // PayPal specific logic
        return "Paid $amount Rs via PayPal";
    }
}

class Cash extends PaymentMethod {
    public function pay($amount) {
        // Cash specific logic
        return "Paid $amount Rs in Cash";
    }
}

$payment = new CreditCard();
echo $payment->pay(100);  // Just calls pay(), doesn't worry about details

?>


<?php 
class Honda{
    static function companyName(){
        echo "Honda";
    }
}

Honda::companyName();
echo "<br>";

// Static Property + Static Method

class Counter {
    public static $count = 0;

    public static function increase() {
        self::$count++;
    }
}

Counter::increase();
Counter::increase();

echo Counter::$count;

?>
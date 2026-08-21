<?php

class Counter {
    public static $count = 0;

    
    public function __construct() {
        self::$count++;
    }

    
    public static function getCount() {
        return self::$count;
    }
}


$obj1 = new Counter();
$obj2 = new Counter();
$obj3 = new Counter();
$obj4 = new Counter();
$obj5 = new Counter();


echo "Total objects created: " . Counter::getCount();

?>
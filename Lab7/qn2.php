<?php
class Calculator {
    public function __call($name, $arguments) {
        if ($name == "add") {
            return array_sum($arguments);
        }
    }
}

$cal = new Calculator();

echo $cal->add(10, 20);
echo "<br>";
echo $cal->add(10, 20, 30);
?>
<?php


class Vehicle {
    public function start() {
        echo "Vehicle Started<br>";
    }
}


class Car extends Vehicle {
    public function start() {
        echo "Car Started<br>";
    }
}


class Bike extends Vehicle {
    public function start() {
        echo "Bike Started<br>";
    }
}

$vehicle = new Vehicle();
$car = new Car();
$bike = new Bike();


$vehicle->start();
$car->start();
$bike->start();

?>
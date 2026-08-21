<?php

class Laptop {
    public $brand;
    public $model;
    public $price;

    public function __construct($brand, $model, $price) {
        $this->brand = $brand;
        $this->model = $model;
        $this->price = $price;
        echo "Laptop object created.<br><br>";
    }

    
    public function displayDetails() {
        echo "Brand: " . $this->brand . "<br>";
        echo "Model: " . $this->model . "<br>";
        echo "Price: Rs. " . $this->price . "<br><br>";
    }

    
    public function __destruct() {
        echo "Laptop object destroyed.<br>";
    }
}


$laptop = new Laptop("Lenovo", "Thinkpad T", 100000);

$laptop->displayDetails();

?>
<?php

class Shape {
    public function draw() {
        echo "Drawing a Shape<br>";
    }
}


class Circle extends Shape {
    public function draw() {
        echo "Drawing a Circle<br>";
    }
}


class Rectangle extends Shape {
    public function draw() {
        echo "Drawing a Rectangle<br>";
    }
}


class Triangle extends Shape {
    public function draw() {
        echo "Drawing a Triangle<br>";
    }
}


$shapes = [
    new Circle(),
    new Rectangle(),
    new Triangle()
];


foreach ($shapes as $shape) {
    $shape->draw();
}

?>
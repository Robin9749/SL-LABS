<?php

class Animal
{
    function eat()
    {
        echo "Animal is eating.<br>";
    }
}

class Dog extends Animal
{
    function bark()
    {
        echo "Dog is barking.";
    }
}

$dog = new Dog();

$dog->eat();
$dog->bark();

?>
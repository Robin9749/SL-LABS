<?php

class Student
{
    public $name = "Sita";

    function showName()
    {
        echo "Student Name = " . $this->name;
    }
}

$obj = new Student();

$obj->showName();

?>
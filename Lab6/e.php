<?php

class Student
{
    public $name;

    function __construct($name)
    {
        $this->name = $name;
    }

    function display()
    {
        echo "Student Name = " . $this->name;
    }
}

$student = new Student("Ram");
$student->display();

?>
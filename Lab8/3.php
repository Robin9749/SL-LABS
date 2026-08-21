<?php

class Employee {
    
    public $empID;
    public $name;
    public $salary;

    
    public function __construct($empID, $name, $salary) {
        $this->empID = $empID;
        $this->name = $name;
        $this->salary = $salary;
    }

    
    public function displayEmployee() {
        echo "Employee ID: " . $this->empID . "<br>";
        echo "Name: " . $this->name . "<br>";
        echo "Salary: Rs. " . $this->salary . "<br>";
        echo "-------------------------<br>";
    }
}

$employee1 = new Employee(101, "Ram", 30000);
$employee2 = new Employee(102, "Sita", 35000);
$employee3 = new Employee(103, "Hari", 40000);


$employee1->displayEmployee();
$employee2->displayEmployee();
$employee3->displayEmployee();

?>
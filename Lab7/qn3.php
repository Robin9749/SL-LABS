<?php


class Student {
    public $rollNo;
    public $name;
    public $faculty;

    public function __construct($rollNo, $name, $faculty) {
        $this->rollNo = $rollNo;
        $this->name = $name;
        $this->faculty = $faculty;
    }
}


class Result extends Student {
    public $marks;


    public function __construct($rollNo, $name, $faculty, $marks) {
        parent::__construct($rollNo, $name, $faculty);
        $this->marks = $marks;
    }
}


$students = [
    new Result(1, "Ram", "BCA", 78),
    new Result(2, "Shyam", "BCA", 82),
    new Result(3, "Hari", "BCA", 75),
    new Result(4, "Sita", "BCA", 88),
    new Result(5, "Gita", "BCA", 91),
    new Result(6, "Ramesh", "BCA", 69),
    new Result(7, "Anita", "BCA", 84),
    new Result(8, "Suman", "BCA", 77),
    new Result(9, "Bikash", "BCA", 80),
    new Result(10, "Nisha", "BCA", 86),
    new Result(11, "Aayush", "BCA", 73),
    new Result(12, "Prabin", "BCA", 79),
    new Result(13, "Sarita", "BCA", 89),
    new Result(14, "Roshan", "BCA", 71),
    new Result(15, "Puja", "BCA", 83),
    new Result(16, "Sandip", "BCA", 76),
    new Result(17, "Bina", "BCA", 90),
    new Result(18, "Kiran", "BCA", 81),
    new Result(19, "Manish", "BCA", 74),
    new Result(20, "Sunita", "BCA", 87)
];


echo "<h2>Student Result</h2>";

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
        <th>Roll No</th>
        <th>Name</th>
        <th>Faculty</th>
        <th>Marks</th>
      </tr>";

foreach ($students as $student) {
    echo "<tr>";
    echo "<td>" . $student->rollNo . "</td>";
    echo "<td>" . $student->name . "</td>";
    echo "<td>" . $student->faculty . "</td>";
    echo "<td>" . $student->marks . "</td>";
    echo "</tr>";
}

echo "</table>";

?>
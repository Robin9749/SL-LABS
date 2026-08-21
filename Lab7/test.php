<?php

$conn = new mysqli("localhost", "root", "root", "lab7", 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Database connected successfully!";

?>
<?php

class Book {
    
    public $title;
    public $author;
    public $price;

    
    public function setDetails($title, $author, $price) {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
    }

    
    public function displayDetails() {
        echo "Title: " . $this->title . "<br>";
        echo "Author: " . $this->author . "<br>";
        echo "Price: Rs. " . $this->price . "<br>";
        echo "-------------------------<br>";
    }
}


$book1 = new Book();
$book1->setDetails("The Alchemist", "Paulo Coelho", 500);


$book2 = new Book();
$book2->setDetails("Rich Dad Poor Dad", "Robert Kiyosaki", 600);


$book1->displayDetails();
$book2->displayDetails();

?>
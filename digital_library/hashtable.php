<?php

$bookInfo = [
    "Harry Potter" => ["author" => "J.K. Rowling", "year" => 1997, "genre" => "Fantasy"],
    "The Hobbit" => ["author" => "J.R.R. Tolkien", "year" => 1937, "genre" => "Fantasy"],
    "Gone Girl" => ["author" => "Gillian Flynn", "year" => 2012, "genre" => "Mystery"]
];

function getBookInfo($title, $bookInfo) {
    if (array_key_exists($title, $bookInfo)) {
        echo "Title: $title<br>";
        echo "Author: " . $bookInfo[$title]["author"] . "<br>";
        echo "Year: " . $bookInfo[$title]["year"] . "<br>";
        echo "Genre: " . $bookInfo[$title]["genre"] . "<br>";
    } else {
        echo "Book not found.";
    }
}


getBookInfo("Harry Potter", $bookInfo);
?>

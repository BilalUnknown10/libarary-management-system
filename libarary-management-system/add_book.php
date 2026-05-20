<?php
include 'db.php';

$title = $_POST['book_title'];
$author = $_POST['author_name'];

mysqli_query($conn, "INSERT INTO books(book_title, author_name)
VALUES('$title','$author')");

header("Location: index.php");
?>
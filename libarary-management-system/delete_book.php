<?php
include 'db.php';

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM issue_books WHERE book_id=$id");
mysqli_query($conn, "DELETE FROM books WHERE id=$id");

header("Location: index.php");
exit();
?>
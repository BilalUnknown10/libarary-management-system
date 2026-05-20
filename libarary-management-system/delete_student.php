<?php
include 'db.php';

$id = intval($_GET['id']);

// IMPORTANT: delete child first
mysqli_query($conn, "DELETE FROM issue_books WHERE student_id=$id");

mysqli_query($conn, "DELETE FROM students WHERE id=$id");

header("Location: index.php");
exit();
?>
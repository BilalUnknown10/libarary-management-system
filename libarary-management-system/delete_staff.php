<?php
include 'db.php';

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM issue_books WHERE issued_by=$id");
mysqli_query($conn, "DELETE FROM staff_members WHERE id=$id");

header("Location: index.php");
exit();
?>
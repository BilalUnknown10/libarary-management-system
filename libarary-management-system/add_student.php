<?php
include 'db.php';

$name = $_POST['student_name'];
$roll = $_POST['roll_number'];
$class = $_POST['class_name'];

mysqli_query($conn, "INSERT INTO students(student_name, roll_number, class_name)
VALUES('$name','$roll','$class')");

header("Location: index.php");
?>
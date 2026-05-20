<?php

include 'db.php';

$id = $_POST['id'];

$student_name = $_POST['student_name'];

$roll_number = $_POST['roll_number'];

$class_name = $_POST['class_name'];

$email = $_POST['email'];

$phone = $_POST['phone'];

$address = $_POST['address'];

$query = "UPDATE students SET

student_name='$student_name',
roll_number='$roll_number',
class_name='$class_name',
email='$email',
phone='$phone',
address='$address'

WHERE id='$id'";

mysqli_query($conn, $query);

header('Location: index.php');

?>
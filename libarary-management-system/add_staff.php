<?php
include 'db.php';

$name = $_POST['staff_name'];
$staff_id = $_POST['staff_id'];

mysqli_query($conn, "INSERT INTO staff_members(staff_name, staff_id)
VALUES('$name','$staff_id')");

header("Location: index.php");
?>
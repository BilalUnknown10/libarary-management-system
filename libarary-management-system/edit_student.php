<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="card">

<h2>Edit Student</h2>

<form action="update_student.php" method="POST">

<input type="hidden"
       name="id"
       value="<?php echo $row['id']; ?>">

<input type="text"
       name="student_name"
       value="<?php echo $row['student_name']; ?>">

<input type="text"
       name="roll_number"
       value="<?php echo $row['roll_number']; ?>">

<input type="text"
       name="class_name"
       value="<?php echo $row['class_name']; ?>">

<input type="email"
       name="email"
       value="<?php echo $row['email']; ?>">

<input type="text"
       name="phone"
       value="<?php echo $row['phone']; ?>">

<textarea name="address"><?php echo $row['address']; ?></textarea>

<button type="submit">
Update Student
</button>

</form>

</div>

</div>

</body>
</html>
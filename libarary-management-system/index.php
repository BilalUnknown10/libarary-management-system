<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h1>Library Management System</h1>

<!-- STUDENTS -->
<div class="card">
<h2>Students</h2>

<form action="add_student.php" method="POST">
<input type="text" name="student_name" placeholder="Name" required>
<input type="text" name="roll_number" placeholder="Roll Number" required>
<input type="text" name="class_name" placeholder="Class" required>
<button type="submit">Add</button>
</form>

<table>
<tr>
<th>ID</th><th>Name</th><th>Roll</th><th>Class</th><th>Action</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM students");
while($row = mysqli_fetch_assoc($res)) {
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['student_name'] ?></td>
<td><?= $row['roll_number'] ?></td>
<td><?= $row['class_name'] ?></td>
<td>
<a href="delete_student.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<!-- BOOKS -->
<div class="card">
<h2>Books</h2>

<form action="add_book.php" method="POST">
<input type="text" name="book_title" placeholder="Book Title" required>
<input type="text" name="author_name" placeholder="Author" required>
<button type="submit">Add</button>
</form>

<table>
<tr>
<th>ID</th><th>Title</th><th>Author</th><th>Action</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM books");
while($row = mysqli_fetch_assoc($res)) {
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['book_title'] ?></td>
<td><?= $row['author_name'] ?></td>
<td>
<a href="delete_book.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<!-- STAFF -->
<div class="card">
<h2>Staff</h2>

<form action="add_staff.php" method="POST">
<input type="text" name="staff_name" placeholder="Name" required>
<input type="text" name="staff_id" placeholder="Staff ID" required>
<button type="submit">Add</button>
</form>

<table>
<tr>
<th>ID</th><th>Name</th><th>Action</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM staff_members");
while($row = mysqli_fetch_assoc($res)) {
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['staff_name'] ?></td>
<td>
<a href="delete_staff.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

</div>

</body>
</html>
<?php
include 'db.php';

if(isset($_POST['issue_book'])) {

    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $issued_by = $_POST['issued_by'];
    $due_date = $_POST['due_date'];

    $query = "INSERT INTO issue_books(student_id, book_id, issued_by, due_date)
    VALUES('$student_id', '$book_id', '$issued_by', '$due_date')";

    mysqli_query($conn, $query);

    $updateBook = "UPDATE books SET available_quantity = available_quantity - 1 WHERE id = '$book_id'";

    mysqli_query($conn, $updateBook);

    header('Location: index.php');
}
?>
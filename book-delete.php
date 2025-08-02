<?php include 'db.php';
$conn->query("DELETE FROM books WHERE book_id={$_GET['id']}");
header("Location: book-list.php");
?>
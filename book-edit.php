<?php include 'db.php'; $id=$_GET['id'];
$book = $conn->query("SELECT * FROM books WHERE book_id=$id")->fetch_assoc();
?>
<html><head><link rel="stylesheet" href="style.css"></head><body>
<h2>Edit Book</h2>
<form method="POST">
  <input name="title" value="<?= $book['title'] ?>" required>
  <input name="author" value="<?= $book['author'] ?>" required>
  <input type="date" name="published_date" value="<?= $book['published_date'] ?>" required>
  <button name="submit">Update</button>
</form>
<?php
if (isset($_POST['submit'])) {
  $conn->query("UPDATE books SET title='{$_POST['title']}', author='{$_POST['author']}', published_date='{$_POST['published_date']}' WHERE book_id=$id");
  echo "✅ Book updated. <a href='book-list.php'>Back</a>";
}
?>
</body></html>
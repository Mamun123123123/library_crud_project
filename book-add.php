<?php include 'db.php'; ?>
<html><head><link rel="stylesheet" href="style.css"></head><body>
<h2>Add New Book</h2>
<form method="POST">
  <input name="title" placeholder="Title" required>
  <input name="author" placeholder="Author" required>
  <input type="date" name="published_date" required>
  <button name="submit">Add Book</button>
</form>
<?php
if (isset($_POST['submit'])) {
  $conn->query("INSERT INTO books (title, author, published_date) VALUES (
    '{$_POST['title']}', '{$_POST['author']}', '{$_POST['published_date']}'
  )");
  echo "✅ Book added. <a href='book-list.php'>Back to list</a>";
}
?>
<a href="index.php">go to home</a>
</body></html>
<?php include 'db.php'; ?>
<html><head><link rel="stylesheet" href="style.css"></head><body>
<h2>Books</h2>
<a class="button" href="book-add.php">➕ Add Book</a>
<table><tr><th>ID</th><th>Title</th><th>Author</th><th>Date</th><th>Actions</th></tr>
<?php
$res = $conn->query("SELECT * FROM books");
while ($r = $res->fetch_assoc()) {
  echo "<tr>
    <td>{$r['book_id']}</td><td>{$r['title']}</td><td>{$r['author']}</td><td>{$r['published_date']}</td>
    <td><a href='book-edit.php?id={$r['book_id']}'>✏️ Edit</a> | 
        <a class='delete' href='book-delete.php?id={$r['book_id']}'>❌ Delete</a></td>
  </tr>";
}
?>
</table>
<a href="index.php">go to home</a></body></html>
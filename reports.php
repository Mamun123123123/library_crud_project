<?php include 'db.php'; ?>
<html><head><link rel="stylesheet" href="style.css"></head><body>
<h2>📊 Reports</h2>
<h3>Borrow Summary</h3>
<table><tr><th>Member</th><th>Total Books Borrowed</th></tr>
<?php
$res = $conn->query("SELECT m.name, COUNT(*) as total FROM borrow_records br JOIN members m ON br.member_id = m.member_id GROUP BY br.member_id");
while ($r = $res->fetch_assoc()) echo "<tr><td>{$r['name']}</td><td>{$r['total']}</td></tr>";
?>
</table>

<h3>📖 Books Never Borrowed </h3>
<table><tr><th>Book Title</th></tr>
<?php
$res = $conn->query("SELECT title FROM books WHERE book_id NOT IN (SELECT book_id FROM borrow_records)");
while ($r = $res->fetch_assoc()) echo "<tr><td>{$r['title']}</td></tr>";
?>
</table>
<a href="index.php">go to home</a>
</body></html>
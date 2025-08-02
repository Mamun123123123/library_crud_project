<?php include 'db.php'; ?>
<html><head><link rel="stylesheet" href="style.css"></head><body>
<h2>Borrow Book</h2>
<form method="POST">
<select name="book_id">
<?php $b = $conn->query("SELECT * FROM books"); while($r = $b->fetch_assoc()) echo "<option value='{$r['book_id']}'>{$r['title']}</option>"; ?>
</select>
<select name="member_id">
<?php $m = $conn->query("SELECT * FROM members"); while($r = $m->fetch_assoc()) echo "<option value='{$r['member_id']}'>{$r['name']}</option>"; ?>
</select>
<input type="date" name="borrow_date" required>
<input type="date" name="return_date" required>
<button name="submit">Borrow</button>
</form>
<?php
if (isset($_POST['submit'])) {
  $conn->query("INSERT INTO borrow_records (book_id, member_id, borrow_date, return_date) VALUES (
    {$_POST['book_id']}, {$_POST['member_id']}, '{$_POST['borrow_date']}', '{$_POST['return_date']}')");
  echo "✅ Borrowing recorded.";
}
?>
<a href="index.php">go to home</a>
</body></html>
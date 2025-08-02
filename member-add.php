<?php include 'db.php'; ?>
<html><head><link rel="stylesheet" href="style.css"></head><body>
<h2>Add Member</h2>
<form method="POST">
  <input name="name" placeholder="Name" required>
  <input name="email" placeholder="Email" required>
  <button name="submit">Add</button>
</form>
<?php
if (isset($_POST['submit'])) {
  $conn->query("INSERT INTO members (name, email) VALUES ('{$_POST['name']}', '{$_POST['email']}')");
  echo "✅ Member added. <a href='member-list.php'>Back</a>";
}
?>
<a href="index.php">go to home</a>
</body></html>
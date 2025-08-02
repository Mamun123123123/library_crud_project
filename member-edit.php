<?php include 'db.php'; $id=$_GET['id'];
$m = $conn->query("SELECT * FROM members WHERE member_id=$id")->fetch_assoc();
?>
<html><head><link rel="stylesheet" href="style.css"></head><body>
<h2>Edit Member</h2>
<form method="POST">
  <input name="name" value="<?= $m['name'] ?>" required>
  <input name="email" value="<?= $m['email'] ?>" required>
  <button name="submit">Update</button>
</form>
<?php
if (isset($_POST['submit'])) {
  $conn->query("UPDATE members SET name='{$_POST['name']}', email='{$_POST['email']}' WHERE member_id=$id");
  echo "✅ Member updated. <a href='member-list.php'>Back</a>";
}
?>
<a href="index.php">go to home</a>
</body></html>
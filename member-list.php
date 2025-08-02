<?php include 'db.php'; ?>
<html><head><link rel="stylesheet" href="style.css"></head><body>
<h2>Members</h2>
<a class="button" href="member-add.php">➕ Add Member</a>
<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
<?php
$res = $conn->query("SELECT * FROM members");
while ($r = $res->fetch_assoc()) {
  echo "<tr>
    <td>{$r['member_id']}</td><td>{$r['name']}</td><td>{$r['email']}</td>
    <td><a href='member-edit.php?id={$r['member_id']}'>✏️EDIT</a> | 
        <a class='delete' href='member-delete.php?id={$r['member_id']}'>❌DELET</a></td>
  </tr>";
}
?>
</table>
<a href="index.php">go to home</a></body></html>
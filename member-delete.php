<?php
include 'db.php';

$id = $_GET['id'];


$conn->query("DELETE FROM borrow_records WHERE member_id = $id");


$conn->query("DELETE FROM members WHERE member_id = $id");

header("Location: member-list.php");
?>

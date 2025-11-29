<?php
include "../db.php";
$id = $_GET["id"] ?? 0;
$uid = $_GET["uid"] ?? 0;
$conn->query("DELETE FROM messages WHERE id=$id");
header("Location: view_user.php?id=$uid");
exit;

<?php
include "../db.php";
$id = $_GET["id"] ?? 0;
$conn->query("DELETE FROM messages WHERE user_id=$id");
$conn->query("DELETE FROM users WHERE id=$id");
header("Location: dashboard.php");
exit;

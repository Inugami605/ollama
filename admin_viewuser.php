<?php
session_start();
include "../db.php";
if (!isset($_SESSION["admin_id"])) {
  header("Location: index.php");
  exit;
}
$user_id = $_GET["id"] ?? 0;
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
$messages = $conn->query("SELECT * FROM messages WHERE user_id=$user_id ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View User Chat</title>
  <link rel="stylesheet" href="../style.css" />
</head>
<body>
  <div class="chat-container">
    <h2>💬 Chat History — <?= htmlspecialchars($user['username']) ?></h2>
    <a href="dashboard.php">⬅ Back</a>
    <div id="chat-box" class="chat-box">
      <?php while($m = $messages->fetch_assoc()): ?>
        <div class="<?= $m['role'] ?>">
          <b>[<?= $m['role'] ?>]</b> <?= htmlspecialchars($m['content']) ?>
          <a href="delete_message.php?id=<?= $m['id'] ?>&uid=<?= $user_id ?>" style="font-size:12px;color:red;">🗑️</a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</body>
</html>

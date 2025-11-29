<?php
session_start();
include "../db.php";
if (!isset($_SESSION["admin_id"])) {
  header("Location: index.php");
  exit;
}
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../style.css" />
</head>
<body>
  <div class="chat-container">
    <h2>👨‍💻 Admin Dashboard</h2>
    <a href="logout.php" class="logout">Logout</a>
    <h3>Registered Users</h3>
    <table border="1" cellpadding="8" width="100%">
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Actions</th>
      </tr>
      <?php while($u = $users->fetch_assoc()): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['username']) ?></td>
          <td>
            <a href="view_user.php?id=<?= $u['id'] ?>">View Chat</a> |
            <a href="delete_user.php?id=<?= $u['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>

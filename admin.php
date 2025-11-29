<?php
session_start();
include "../db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];
  $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    if (password_verify($password, $row["password"])) {
      $_SESSION["admin_id"] = $row["id"];
      $_SESSION["admin_name"] = $row["username"];
      header("Location: dashboard.php");
      exit;
    }
  }
  $msg = "Invalid admin credentials!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Login</title>
  <link rel="stylesheet" href="../style.css" />
</head>
<body>
  <div class="chat-container">
    <h2>🔐 Admin Login</h2>
    <?php if(isset($msg)) echo "<p style='color:red;'>$msg</p>"; ?>
    <form method="post">
      <input type="text" name="username" placeholder="Admin username" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>

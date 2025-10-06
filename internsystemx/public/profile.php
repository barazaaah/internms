<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once "../config/db.php";

$user_id = $_SESSION['user_id'];
$msg = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST['name'] ?? "");
  $newpass = $_POST['new_password'] ?? "";
  if ($name) {
    if ($newpass) {
      $hash = md5($newpass);
      $stmt = $conn->prepare("UPDATE users SET name=?, password=? WHERE id=?");
      $stmt->bind_param("ssi", $name, $hash, $user_id);
    } else {
      $stmt = $conn->prepare("UPDATE users SET name=? WHERE id=?");
      $stmt->bind_param("si", $name, $user_id);
    }
    $msg = $stmt->execute() ? "Profile updated." : ("Error: " . $stmt->error);
    if (!$stmt->error) $_SESSION['name'] = $name;
  } else { $msg = "Name is required."; }
}

// Load user
$stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>MY PROFILE</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="navbar">
            <div>MY PROFILE</div>
            <div><h5>
              <a href="index.php">HOME</a>
              <a href="dashboard_intern.php">INTERN</a>
              <a href="dashboard_admin.php">ADMIN</a>
              <a href="dashboard_hr.php">HR</a>
              <a href="dashboard_supervisor.php">SUPERVISOR</a>
              <a href="logout.php">LOGOUT</a>
            </div></h5>
        </div>

        <div class="container">
            <?php if ($msg): ?><p class="<?= str_starts_with($msg,'Error')?'error':'ok' ?>"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
            <form method="post">
            <label>NAME</label>
            <input type="text" name="name" value="<?= htmlspecialchars($u['name']) ?>" required>
            <label>EMAIL </label>
            <input type="email" value="<?= htmlspecialchars($u['email']) ?>" readonly>
            <label>ROLE</label>
            <input type="text" value="<?= htmlspecialchars($u['role']) ?>" readonly>
            <label>NEW PASSWORD (OPTIONAL)</label>
            <input type="password" name="new_password" placeholder="Leave blank to keep current">
            <button type="submit">SAVE</button>
            </form>
             <style>
            body {
                    background-image: url('images/glass.jpg');
                    background-repeat: no-repeat;
                    background-attachment: fixed;
                    background-size: cover;
                    }
        </style>
        </div>
    </body>
</html>

<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','hr'])) { header("Location: login.php"); exit; }

require_once "../config/db.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name  = trim($_POST['name'] ?? "");
  $email = trim($_POST['email'] ?? "");
  $pass  = $_POST['password'] ?? "";
  $role  = $_POST['role'] ?? "intern";
  if ($name && $email && $pass && in_array($role, ['admin','hr','supervisor','intern'])) {
    $hash = md5($pass);
    $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $name, $email, $hash, $role);
    $msg = $stmt->execute() ? "User created." : ("Error: " . $stmt->error);
  } else {
    $msg = "All fields are required.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>REGISTER USER</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="navbar">
            <div>REGISTER USER</div>
            <div>
              <a href="index.php">HOME</a>
              <a href="logout.php">LOGOUT</a>
            </div>
        </div>
        <div class="container">
            <?php if ($msg): ?><p class="<?= str_starts_with($msg,'Error')?'error':'ok' ?>"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
            <form method="post">
            <label>NAME</label>
            <input type="text" name="name" required>
            <label>EMAIL</label>
            <input type="email" name="email" required>
            <label>PASSWORD</label>
            <input type="password" name="password" required>
            <label>ROLE</label>
            <select name="role" required>
                <option value="intern">INTERN</option>
                <option value="supervisor">SUPERVISOR</option>
                <option value="hr">HR</option>
                <option value="admin">ADMIN</option>
            </select>
            <button type="submit">CREATE</button>
            </form>
        </div>
         <style>
            body {
                    background-image: url('images/glass.jpg');
                    background-repeat: no-repeat;
                    background-attachment: fixed;
                    background-size: cover;
                    }
        </style>
    </body>
</html>

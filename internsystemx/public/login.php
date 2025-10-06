<?php
session_start();

require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST['email'] ?? "");
  $pass  = md5($_POST['password'] ?? ""); // must match MD5 used in schema

  $sql = "SELECT id, name, email, role FROM users WHERE email=? AND password=? LIMIT 1";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ss", $email, $pass);
  $stmt->execute();
  $res = $stmt->get_result();

  if ($res && $res->num_rows === 1) {
    $u = $res->fetch_assoc();
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['name']    = $u['name'];
    $_SESSION['role']    = $u['role'];
    header("Location: index.php");
    exit;
  } else {
    $error = "Invalid email or password.";
  }
}

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>LOGIN TO INTERN SYSTEM</title>
    <link rel="stylesheet" href="style.css">
  </head>

  <body>
        <div class="navbar">
                <h1><div>INTERN MANAGEMENT SYSTEM</div></h1>
        </div>
       <style>
            body {
                    background-image: url('images/Workspaceex.jpg');
                    background-repeat: no-repeat;
                    background-attachment: fixed;
                    background-size: cover;
                    }
        </style>

      <div class="login-container">
        <h2><u>LOGIN DETAILS</u></h2>

        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        
          <form method="post">
          <label>USERNAME</label>
          <input type="email" name="email" required>
          <label>PASSWORD</label>
          <input type="password" name="password" required>

          <button type="submit">LOGIN</button>
        
        </form>

      </div>
   <style>
            body {
            background-image: url('images/library.jpg');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
            }
        </style>


  </body>

</html>

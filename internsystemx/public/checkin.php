<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='intern') { header("Location: login.php"); exit; }
require_once "../config/db.php";

$user_id = $_SESSION['user_id'];
$today   = date('Y-m-d');
$now     = date('Y-m-d H:i:s');

$stmt = $conn->prepare("INSERT INTO attendance (user_id, date, check_in) VALUES (?,?,?) ON DUPLICATE KEY UPDATE check_in=VALUES(check_in)");
$stmt->bind_param("iss", $user_id, $today, $now);
$ok = $stmt->execute();
$msg = $ok ? "Checked in at $now" : ("Error: " . $stmt->error);

?>

<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>CHECK IN</title>
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <div class="navbar">
        <div>CHECK IN </div>
        <div>
          <a href="dashboard_intern.php">DASHBOARD</a>
          <a href="logout.php">LOGOUT</a>
        </div>
      </div>
      <div class="container">
        <p class="<?= $ok?'ok':'error' ?>"><?= htmlspecialchars($msg) ?></p>
      </div>
      <style>
                body {
                        background-image: url('images/goldbooks.jpg');
                        background-repeat: no-repeat;
                        background-attachment: fixed;
                        background-size: cover;
                        }
            </style>
    </body>
</html>

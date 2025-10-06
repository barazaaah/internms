<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='intern') { header("Location: login.php"); exit; }
require_once "../config/db.php";

$user_id = $_SESSION['user_id'];
$today   = date('Y-m-d');
$now     = date('Y-m-d H:i:s');

$stmt = $conn->prepare("SELECT attendance_id, check_in FROM attendance WHERE user_id=? AND date=?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row || !$row['check_in']) {
  $msg = "You have not checked in today.";
  $ok  = false;
} else {
  $seconds  = max(0, strtotime($now) - strtotime($row['check_in']));
  $duration = gmdate("H:i:s", $seconds);
  $upd = $conn->prepare("UPDATE attendance SET check_out=?, duration=? WHERE attendance_id=?");
  $upd->bind_param("ssi", $now, $duration, $row['attendance_id']);
  $ok  = $upd->execute();
  $msg = $ok ? "Checked out at $now. Duration: $duration" : ("Error: " . $upd->error);
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>CHECK OUT</title>
      <link rel="stylesheet" href="style.css">
    </head>

    <body>
      <div class="navbar">
        <div>CHECK OUT</div>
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

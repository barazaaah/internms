<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='intern') { header("Location: login.php"); exit; }

require_once "../config/db.php";

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT check_in, check_out, duration FROM attendance WHERE user_id=? AND date=?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$att = $stmt->get_result()->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>INTERN DASHBOARD</title>
      <link rel="stylesheet" href="style.css">
      <script src="../script.js" defer></script>
    </head>
    <body onload="startClock()">
      <div class="navbar">
        <div>INTERN DASHBOARD</div>
        <div>
          <a href="index.php">HOME</a>
          <a href="profile.php">PROFILE</a>
          <a href="checkin.php">CHECK IN</a>
          <a href="checkout.php">CHECK OUT</a>
          <a href="tasks.php">TASKS</a>
          <a href="attendance.php">MY ATTENDANCE</a>
          <a href="logout.php">LOGOUT</a>
        </div>
      </div>
      <div class="container">
        <div class="cards">
          <div class="card">
            <h3>TODAY'S STATUS</h3>
            <p>CHECK IN: <?= htmlspecialchars($att['check_in'] ?? '—') ?></p>
            <p>CHECK OUT: <?= htmlspecialchars($att['check_out'] ?? '—') ?></p>
            <p>DURATION: <?= htmlspecialchars($att['duration'] ?? '—') ?></p>
          </div>
        </div>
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

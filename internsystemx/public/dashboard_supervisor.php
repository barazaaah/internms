<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='supervisor') { header("Location: login.php"); exit; }

require_once "../config/db.php";

$interns = $conn->query("SELECT COUNT(*) c FROM users WHERE role='intern'")->fetch_assoc()['c'] ?? 0;
$todayLogs = $conn->query("SELECT COUNT(*) c FROM attendance WHERE date=CURDATE()")->fetch_assoc()['c'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <h1 style="text-align:center"><title>SUPERVISOR'S DASHBOARD</title></h1>
        <link rel="stylesheet" href="style.css">
        <script src="../script.js" defer></script>
    </head>
    <body onload="startClock()">
        <div class="navbar">
            <div><u>SUPERVISOR DASHBOARD</u></div>
            <div><h6>
            <a href="profile.php">PROFILE</a>
            <a href="index.php">HOME</a>
            <a href="dashboard_admin.php">ADMIN</a>
            <a href="dashboard_hr.php">HR</a>
            <a href="dashboard_intern.php">INTERN</a>
            <a href="attendance.php">ATTENDANCE</a>
            <a href="tasks.php">TASKS</a>
            <a href="logout.php">LOGOUT</a>
            <span id="clock"></span>
            </div></h6>
        </div>
        <div class="container">
            <div class="cards">
            <div class="card"><h3><u>TOTAL INTERN'S</u></h3><p><?= (int)$interns ?></p></div>
            <div class="card"><h3><u>TODAY'S LOGS</u></h3><p><?= (int)$todayLogs ?></p></div>
            </div>
        </div>
        <style>
            body {
                    background-image: url('images/Workspace.jpg');
                    background-repeat: no-repeat;
                    background-attachment: fixed;
                    background-size: cover;
                    }
        </style>
    </body>
</html>

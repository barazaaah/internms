<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='hr') { header("Location: login.php"); exit; }

require_once '../config/auth.php';
require_once "../config/db.php";

$interns = $conn->query("SELECT COUNT(*) c FROM users WHERE role='intern'")->fetch_assoc()['c'] ?? 0;
$todayLogs = $conn->query("SELECT COUNT(*) c FROM attendance WHERE date=CURDATE()")->fetch_assoc()['c'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>HUMAN RESOURCE DASHBOARD</title>
        <link rel="stylesheet" href="style.css">
        <script src="../script.js" defer></script>
    </head>

    <body onload="startClock()">
        <div class="navbar">
            <div>HUMAN RESOURCE DASHBOARD</div>
            <h5 style="text-align:center">
                <div>
                    <a href="profile.php">PROFILE</a>
                    <a href="index.php">HOME</a>
                    <a href="dashboard_admin.php">ADMIN</a>
                    <a href="dashboard_supervisor.php">SUPERVISOR</a>
                    <a href="dashboard_intern.php">INTERN</a>
                    <a href="register_user.php">REGISTER USER</a>
                    <a href="attendance.php">ATTENDANCE</a>
                    <a href="tasks.php">TASKS</a>
                    <a href="logout.php">LOGOUT</a>
                    <span id="clock"></span>
                </div>
            </h5>
        </div>

        <div class="dashboard hr">
            <h1 style="color: black;"><u>MANAGER OF HUMAN RESOURCE</u></h1>
            <h2><p style="color: black;">Registers interns to efficiently manage their information,track onboarding progress,maintain accurate records for compliance and track attendance.</p></h2>
        </div>

        <div class="container">
            <div class="cards">
            <div class="card"><h2><u>TOTAL INTERNS</u></h2><p><?= (int)$interns ?></p></div>
            <div class="card"><h2><u>TODAY'S ATTENDANCE LOGS</u></h2><p><?= (int)$todayLogs ?></p></div>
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

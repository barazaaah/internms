<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') { header("Location: login.php"); exit; }

require_once '../config/auth.php';
require_once "../config/db.php";

$counts = [
  'admins' => 0, 'hrs' => 0, 'supervisors' => 0, 'interns' => 0
];
$counts['admins']      = $conn->query("SELECT COUNT(*) c FROM users WHERE role='admin'")->fetch_assoc()['c'] ?? 0;
$counts['hrs']         = $conn->query("SELECT COUNT(*) c FROM users WHERE role='hr'")->fetch_assoc()['c'] ?? 0;
$counts['supervisors'] = $conn->query("SELECT COUNT(*) c FROM users WHERE role='supervisor'")->fetch_assoc()['c'] ?? 0;
$counts['interns']     = $conn->query("SELECT COUNT(*) c FROM users WHERE role='intern'")->fetch_assoc()['c'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>ADMIN'S DASHBOARD</title>
        <link rel="stylesheet" href="style.css">
        <script src="../script.js" defer></script>
    </head>

    <body onload="startClock()">
        <div class="navbar">
            <div><u>ADMIN'S DASHBOARD</u></div>
            <h4>
                <div>
                    <a href="index.php">HOME</a>
                    <a href="profile.php">PROFILE</a>
                    <a href="register_user.php">ADD USER</a>
                    <a href="dashboard_intern.php">INTERN</a>
                    <a href="dashboard_supervisor.php">SUPERVISOR</a>
                    <a href="dashboard_hr.php">HR</a>
                    <a href="logout.php">LOGOUT</a>
                    
                    <span id="clock"></span>
                </div>
            </h4>
        </div>

            <div class="table-section" style="margin-top: 30px;">
            <table border="1" cellpadding="50" cellspacing="60" style="margin: 0 auto; border-collapse: collapse; text-align: center;">
                <thead>
                    <tr>
                        <th>ROLES</th>
                        <th>COUNTS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>ADMIN'S</td>
                        <td><?= (int)$counts['admins'] ?></td>
                    </tr>
                    <tr>
                        <td>HR'S</td>
                        <td><?= (int)$counts['hrs'] ?></td>
                    </tr>
                    <tr>
                        <td>SUPERVISOR'S</td>
                        <td><?= (int)$counts['supervisors'] ?></td>
                    </tr>
                    <tr>
                        <td>INTERN'S</td>
                        <td><?= (int)$counts['interns'] ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
        <style>
            body {
                    background-image: url('images/modern.jpg');
                    background-repeat: no-repeat;
                    background-attachment: fixed;
                    background-size: cover;
                    }
        </style>
    </body>
</html>

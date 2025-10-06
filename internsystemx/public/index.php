<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$name = $_SESSION['name'] ?? 'User';
$role = $_SESSION['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>INTERN MANAGEMENT SYSTEM</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <div class="navbar">
                <div>INTERN MANAGEMENT SYSTEM</div>
                <div><h5>
                    <a href="profile.php">PROFILE</a>
                    <a href="dashboard_admin.php">ADMIN</a>
                    <a href="dashboard_intern.php">INTERN</a>
                    <a href="dashboard_supervisor.php">SUPERVISOR</a>
                    <a href="dashboard_hr.php">HR</a>
                    <a href="logout.php">LOGOUT</a>
                </div></h5>
        </div>

         <style>
            body {
            background-image: url('images/office gray.jpg');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
                    }
        </style>
        
         <div class="home-container">
            <h3 style="text-align: center">Welcome To <?= htmlspecialchars($name) ?>!</h3>
            <p>LOGGED IN AS; <b><?= htmlspecialchars($role) ?></b></p>
            <nav>
            <?php if ($role==='admin'): ?><a class="btn" href="dashboard_admin.php">ADMIN'S DASHBOARD</a><?php endif; ?>
            <?php if ($role==='hr'): ?><a class="btn" href="dashboard_hr.php">HR'S DASHBOARD</a><?php endif; ?>
            <?php if ($role==='supervisor'): ?><a class="btn" href="dashboard_supervisor.php">SUPERVISOR'S DASHBOARD</a><?php endif; ?>
            <?php if ($role==='intern'): ?><a class="btn" href="dashboard_intern.php">INTERN'S DASHBOARD</a><?php endif; ?>
            </nav>
        </div>
    </body>
</html>

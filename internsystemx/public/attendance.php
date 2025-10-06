<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

require_once "../config/db.php";

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

if ($role === 'intern') {
  $stmt = $conn->prepare("SELECT date, check_in, check_out, duration FROM attendance WHERE user_id=? ORDER BY date DESC");
  $stmt->bind_param("i", $user_id);
} else {
  $stmt = $conn->prepare("SELECT u.name, a.date, a.check_in, a.check_out, a.duration
                          FROM attendance a JOIN users u ON u.id=a.user_id
                          WHERE u.role='intern' ORDER BY a.date DESC, u.name ASC");
}
$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>ATTENDANCE</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="navbar">
            <div>ATTENDANCE</div>
            <div><h5>
                <a href="index.php">HOME</a>
                <a href="logout.php">LOGOUT</a>
                <span id="clock"></span>
            </h5>
            </div>
        </div>
        <div class="container">
            <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <?php if ($role!=='intern'): ?><th>INTERN</th><?php endif; ?>
                    <th>DATE</th><th>CHECK IN</th><th>CHECK OUT</th><th>DURATION</th>
                </tr>
                </thead>
                <tbody>
                <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                    <?php if ($role!=='intern'): ?><td><?= htmlspecialchars($row['name']) ?></td><?php endif; ?>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['check_in']) ?></td>
                    <td><?= htmlspecialchars($row['check_out']) ?></td>
                    <td><?= htmlspecialchars($row['duration']) ?></td>
                    </tr>
                <?php endwhile; ?>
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

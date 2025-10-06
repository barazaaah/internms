<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once "../config/db.php";

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$msg = "";

// Submit task (intern only)
if ($_SERVER["REQUEST_METHOD"] === "POST" && $role==='intern') {
  $task = trim($_POST['task'] ?? "");
  if ($task) {
    $date = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, task_description, task_date) VALUES (?,?,?)");
    $stmt->bind_param("iss", $user_id, $task, $date);
    $msg = $stmt->execute() ? "Task submitted." : ("Error: " . $stmt->error);
  } else { $msg = "Please enter a task."; }
}

// Fetch tasks
if ($role === 'intern') {
  $q = $conn->prepare("SELECT task_id, task_description, task_date, supervisor_comments FROM tasks WHERE user_id=? ORDER BY task_date DESC, task_id DESC");
  $q->bind_param("i", $user_id);
} else {
  $q = $conn->prepare("SELECT t.task_id, u.name, t.task_description, t.task_date, t.supervisor_comments
                       FROM tasks t JOIN users u ON u.id=t.user_id
                       WHERE u.role='intern'
                       ORDER BY t.task_date DESC, t.task_id DESC");
}
$q->execute();
$tasks = $q->get_result();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>TASKS</title>
        <link rel="stylesheet" href="style.css">
        <script src="../script.js" defer></script>
    </head>
    <body>
        <div class="navbar">
            <div>TASKS</div>
            <div><h4>
                <a href="index.php">HOME</a>
                <a href="logout.php">LOGOUT</a>
            </div></h4>
        </div>

        <div class="container">
            <?php if ($role==='intern'): ?>
            <?php if ($msg): ?><p class="<?= str_starts_with($msg,'Error')?'error':'ok' ?>"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
            <form method="post">
                <label>LOG TODAY'S TASKS</label>
                <textarea name="task" rows="4" placeholder="What did you work on?" required></textarea>
                <button type="submit">SUBMIT TASK</button>
            </form>
            <?php endif; ?>

            <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <?php if ($role!=='intern'): ?>
                        <th>INTERN</th>
                        <?php endif; ?>
                    <th>DATE</th>
                    <th>TASK</th>
                </tr>
                </thead>
                <tbody>
                <?php while($r = $tasks->fetch_assoc()): ?>
                <tr>
                    <?php if ($role!=='intern'): ?><td><?= htmlspecialchars($r['name']) ?></td><?php endif; ?>
                    <td><?= htmlspecialchars($r['task_date']) ?></td>
                    <td><?= nl2br(htmlspecialchars($r['task_description'])) ?></td>
                    <td><?= nl2br(htmlspecialchars($r['supervisor_comments'] ?? '')) ?></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            </div>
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

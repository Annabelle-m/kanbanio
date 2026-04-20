<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

$taskId = (int) ($_POST['task_id'] ?? $_GET['id'] ?? 0);
$task = fetch_user_task($taskId, (int) $_SESSION['user_id']);

if (!$task) {
    set_flash('error', 'Tâche introuvable.');
    redirect('boards.php');
}

$stmt = db()->prepare('DELETE FROM tasks WHERE id = ?');
$stmt->execute([$taskId]);
set_flash('success', 'Tâche supprimée.');
redirect('board.php?id=' . $task['board_id']);

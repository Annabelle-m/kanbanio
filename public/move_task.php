<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

if (!is_post()) {
    redirect('boards.php');
}

$taskId = (int) ($_POST['task_id'] ?? 0);
$newStatus = $_POST['status'] ?? '';
$allowedStatuses = ['todo', 'doing', 'done'];
$task = fetch_user_task($taskId, (int) $_SESSION['user_id']);

if (!$task || !in_array($newStatus, $allowedStatuses, true)) {
    set_flash('error', 'Déplacement impossible.');
    redirect('boards.php');
}

$stmt = db()->prepare('UPDATE tasks SET status = ? WHERE id = ?');
$stmt->execute([$newStatus, $taskId]);
set_flash('success', 'Tâche déplacée vers ' . status_label($newStatus) . '.');
redirect('board.php?id=' . $task['board_id']);

<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

$boardId = (int) ($_GET['id'] ?? 0);
$board = fetch_user_board($boardId, (int) $_SESSION['user_id']);

if (!$board) {
    set_flash('error', 'Projet introuvable ou accès refusé.');
    redirect('boards.php');
}

$stmt = db()->prepare('SELECT * FROM tasks WHERE board_id = ? ORDER BY CASE status WHEN "todo" THEN 1 WHEN "doing" THEN 2 ELSE 3 END, due_date IS NULL, due_date ASC, created_at DESC');
$stmt->execute([$boardId]);
$tasks = $stmt->fetchAll();

$columns = [
    'todo' => [],
    'doing' => [],
    'done' => [],
];

foreach ($tasks as $task) {
    $columns[$task['status']][] = $task;
}

$modalErrors = $_SESSION['task_modal_errors'] ?? [];
$taskForm = $_SESSION['task_modal_data'] ?? [
    'title' => '',
    'description' => '',
    'status' => 'todo',
    'due_date' => '',
    'tag_name' => '',
    'tag_color' => 'bleu',
    'has_tag' => '0',
];
unset($_SESSION['task_modal_errors'], $_SESSION['task_modal_data']);

$tagOptions = [
    'bleu' => '#5B8DEF',
    'jaune' => '#FFCE1C',
    'violet' => '#8B5CF6',
    'rose' => '#EC4899',
    'orange' => '#F59E0B',
    'vert' => '#22C55E',
    'rouge' => '#EF4444',
];

$currentPage = 'board';
$pageTitle = $board['title'] . ' - Kanbanio';
require_once __DIR__ . '/../views/board.view.php';

<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

if (!is_post()) {
    redirect('boards.php');
}

$boardId = (int) ($_POST['board_id'] ?? 0);
$board = fetch_user_board($boardId, (int) $_SESSION['user_id']);

if (!$board) {
    set_flash('error', 'Projet introuvable.');
    redirect('boards.php');
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$status = $_POST['status'] ?? 'todo';
$dueDate = $_POST['due_date'] ?? '';
$hasTag = ($_POST['has_tag'] ?? '0') === '1';
$tagName = trim($_POST['tag_name'] ?? '');
$tagColor = $_POST['tag_color'] ?? 'bleu';

$allowedStatuses = ['todo', 'doing', 'done'];
$allowedColors = ['bleu', 'jaune', 'violet', 'rose', 'orange', 'vert', 'rouge'];
$errors = [];

if ($title === '') {
    $errors[] = 'Le titre de la tâche est obligatoire.';
}
if (!in_array($status, $allowedStatuses, true)) {
    $errors[] = 'Le statut choisi est invalide.';
}
if ($dueDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate)) {
    $errors[] = 'La date limite est invalide.';
}
if ($hasTag && $tagName === '') {
    $errors[] = 'Le texte du tag est obligatoire.';
}
if (!in_array($tagColor, $allowedColors, true)) {
    $errors[] = 'La couleur du tag est invalide.';
}

if (!empty($errors)) {
    $_SESSION['task_modal_errors'] = $errors;
    $_SESSION['task_modal_data'] = [
        'title' => $title,
        'description' => $description,
        'status' => $status,
        'due_date' => $dueDate,
        'tag_name' => $tagName,
        'tag_color' => $tagColor,
        'has_tag' => $hasTag ? '1' : '0',
    ];
    redirect('board.php?id=' . $boardId . '&open=create-task');
}

$stmt = db()->prepare('INSERT INTO tasks (board_id, title, description, status, due_date, tag_name, tag_color, position) VALUES (?, ?, ?, ?, ?, ?, ?, 0)');
$stmt->execute([
    $boardId,
    $title,
    $description !== '' ? $description : null,
    $status,
    $dueDate !== '' ? $dueDate : null,
    $hasTag ? $tagName : null,
    $hasTag ? $tagColor : null,
]);

set_flash('success', 'Tâche créée avec succès.');
redirect('board.php?id=' . $boardId);

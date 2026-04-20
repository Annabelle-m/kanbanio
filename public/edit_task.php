<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

$taskId = (int) ($_GET['id'] ?? $_POST['task_id'] ?? 0);
$task = fetch_user_task($taskId, (int) $_SESSION['user_id']);

if (!$task) {
    set_flash('error', 'Tâche introuvable.');
    redirect('boards.php');
}

$errors = [];
$formData = [
    'title' => $task['title'],
    'description' => $task['description'] ?? '',
    'status' => $task['status'],
    'due_date' => $task['due_date'] ?? '',
    'tag_name' => $task['tag_name'] ?? '',
    'tag_color' => $task['tag_color'] ?? 'bleu',
    'has_tag' => $task['tag_name'] ? '1' : '0',
];

if (is_post()) {
    $formData['title'] = trim($_POST['title'] ?? '');
    $formData['description'] = trim($_POST['description'] ?? '');
    $formData['status'] = $_POST['status'] ?? 'todo';
    $formData['due_date'] = $_POST['due_date'] ?? '';
    $formData['tag_name'] = trim($_POST['tag_name'] ?? '');
    $formData['tag_color'] = $_POST['tag_color'] ?? 'bleu';
    $formData['has_tag'] = ($_POST['has_tag'] ?? '0') === '1' ? '1' : '0';

    $allowedStatuses = ['todo', 'doing', 'done'];
    $allowedColors = ['bleu', 'jaune', 'violet', 'rose', 'orange', 'vert', 'rouge'];

    if ($formData['title'] === '') {
        $errors[] = 'Le titre de la tâche est obligatoire.';
    }
    if (!in_array($formData['status'], $allowedStatuses, true)) {
        $errors[] = 'Le statut choisi est invalide.';
    }
    if ($formData['due_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $formData['due_date'])) {
        $errors[] = 'La date limite est invalide.';
    }
    if ($formData['has_tag'] === '1' && $formData['tag_name'] === '') {
        $errors[] = 'Le texte du tag est obligatoire.';
    }
    if (!in_array($formData['tag_color'], $allowedColors, true)) {
        $errors[] = 'La couleur du tag est invalide.';
    }

    if (empty($errors)) {
        $stmt = db()->prepare('UPDATE tasks SET title = ?, description = ?, status = ?, due_date = ?, tag_name = ?, tag_color = ? WHERE id = ?');
        $stmt->execute([
            $formData['title'],
            $formData['description'] !== '' ? $formData['description'] : null,
            $formData['status'],
            $formData['due_date'] !== '' ? $formData['due_date'] : null,
            $formData['has_tag'] === '1' ? $formData['tag_name'] : null,
            $formData['has_tag'] === '1' ? $formData['tag_color'] : null,
            $taskId,
        ]);

        set_flash('success', 'Tâche modifiée avec succès.');
        redirect('board.php?id=' . $task['board_id']);
    }
}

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
$pageTitle = 'Modifier la tâche - Kanbanio';
require_once __DIR__ . '/../views/edit_task.view.php';

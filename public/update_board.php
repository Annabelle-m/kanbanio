<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_auth();

if (!is_post()) {
    redirect('boards.php');
}

$boardId = (int) ($_POST['board_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$board = fetch_user_board($boardId, (int) $_SESSION['user_id']);

if (!$board) {
    set_flash('error', 'Projet introuvable.');
    redirect('boards.php');
}

if ($title === '') {
    set_flash('error', 'Le nom du projet est obligatoire.');
    redirect('board.php?id=' . $boardId);
}

$stmt = db()->prepare('UPDATE boards SET title = ? WHERE id = ?');
$stmt->execute([$title, $boardId]);
set_flash('success', 'Nom du projet modifié.');
redirect('board.php?id=' . $boardId);

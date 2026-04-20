<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

$boardId = (int) ($_POST['board_id'] ?? $_GET['id'] ?? 0);
$board = fetch_user_board($boardId, (int) $_SESSION['user_id']);

if (!$board) {
    set_flash('error', 'Projet introuvable.');
    redirect('boards.php');
}

$stmt = db()->prepare('DELETE FROM boards WHERE id = ?');
$stmt->execute([$boardId]);
set_flash('success', 'Projet supprimé.');
redirect('boards.php');

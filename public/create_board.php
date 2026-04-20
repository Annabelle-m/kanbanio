<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

if (!is_post()) {
    redirect('boards.php');
}

$title = trim($_POST['title'] ?? '');
if ($title === '') {
    set_flash('error', 'Le nom du projet est obligatoire.');
    redirect('boards.php');
}

$stmt = db()->prepare('INSERT INTO boards (user_id, title) VALUES (?, ?)');
$stmt->execute([$_SESSION['user_id'], $title]);
set_flash('success', 'Projet créé avec succès.');
redirect('boards.php');

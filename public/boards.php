<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

$user = current_user();
$stmt = db()->prepare('SELECT boards.*, COUNT(tasks.id) AS tasks_count,
    SUM(CASE WHEN tasks.status = "done" THEN 1 ELSE 0 END) AS done_count
    FROM boards
    LEFT JOIN tasks ON tasks.board_id = boards.id
    WHERE boards.user_id = ?
    GROUP BY boards.id
    ORDER BY boards.updated_at DESC, boards.created_at DESC');
$stmt->execute([$user['id']]);
$boards = $stmt->fetchAll();

$currentPage = 'projects';
$pageTitle = 'Projets - Kanbanio';
require_once __DIR__ . '/../views/boards.view.php';

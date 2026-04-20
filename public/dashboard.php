<?php
require_once __DIR__ . '/../config/database.php';
require_auth();

$user = current_user();

$stmt = db()->prepare('SELECT COUNT(*) FROM boards WHERE user_id = ?');
$stmt->execute([$user['id']]);
$boardsCount = (int) $stmt->fetchColumn();

$stmt = db()->prepare('SELECT COUNT(*) FROM tasks INNER JOIN boards ON boards.id = tasks.board_id WHERE boards.user_id = ?');
$stmt->execute([$user['id']]);
$tasksCount = (int) $stmt->fetchColumn();

$stmt = db()->prepare("SELECT COUNT(*) FROM tasks INNER JOIN boards ON boards.id = tasks.board_id WHERE boards.user_id = ? AND tasks.status = 'done'");
$stmt->execute([$user['id']]);
$doneCount = (int) $stmt->fetchColumn();

$stmt = db()->prepare('SELECT boards.*, COUNT(tasks.id) AS tasks_count
    FROM boards
    LEFT JOIN tasks ON tasks.board_id = boards.id
    WHERE boards.user_id = ?
    GROUP BY boards.id
    ORDER BY boards.updated_at DESC, boards.created_at DESC
    LIMIT 3');
$stmt->execute([$user['id']]);
$recentBoards = $stmt->fetchAll();

$currentPage = 'dashboard';
$pageTitle = 'Tableau de bord - Kanbanio';
require_once __DIR__ . '/../views/dashboard.view.php';

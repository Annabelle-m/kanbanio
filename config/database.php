<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const DB_HOST = '127.0.0.1';
const DB_PORT = '8889';
const DB_NAME = 'kanbanio';
const DB_USER = 'root';
const DB_PASS = 'root';

function db()
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données : ' . $e->getMessage());
        }
    }

    return $pdo;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function escape(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function require_auth(): void
{
    if (!isset($_SESSION['user_id'])) {
        redirect('index.php?modal=login');
    }

    $stmt = db()->prepare('SELECT id FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        session_unset();
        session_destroy();
        redirect('index.php?modal=login');
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function refresh_session_user(int $userId): void
{
    $stmt = db()->prepare('SELECT id, first_name, last_name, email FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];
    } else {
        session_unset();
        session_destroy();
    }
}

function current_user(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['user_id'],
        'first_name' => $_SESSION['first_name'] ?? '',
        'last_name' => $_SESSION['last_name'] ?? '',
        'email' => $_SESSION['email'] ?? '',
    ];
}

function user_initials(array $user): string
{
    $first = mb_substr(trim($user['first_name'] ?? ''), 0, 1);
    $last = mb_substr(trim($user['last_name'] ?? ''), 0, 1);

    return mb_strtoupper($first . $last);
}

function fetch_user_board(int $boardId, int $userId): ?array
{
    $stmt = db()->prepare('SELECT * FROM boards WHERE id = ? AND user_id = ?');
    $stmt->execute([$boardId, $userId]);

    $board = $stmt->fetch();

    if (!$board) {
        return null;
    }

    return $board;
}

function fetch_user_task(int $taskId, int $userId): ?array
{
    $sql = 'SELECT tasks.*, boards.user_id, boards.title AS board_title
            FROM tasks
            INNER JOIN boards ON boards.id = tasks.board_id
            WHERE tasks.id = ? AND boards.user_id = ?';

    $stmt = db()->prepare($sql);
    $stmt->execute([$taskId, $userId]);

    $task = $stmt->fetch();

    if (!$task) {
        return null;
    }

    return $task;
}

function status_label(string $status): string
{
    if ($status === 'todo') {
        return 'À faire';
    }

    if ($status === 'doing') {
        return 'En cours';
    }

    if ($status === 'done') {
        return 'Terminé';
    }

    return 'Inconnu';
}

function format_deadline(?string $date): string
{
    if (empty($date)) {
        return 'Sans date limite';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return $date;
    }

    return date('d/m/Y', $timestamp);
}
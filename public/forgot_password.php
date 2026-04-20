<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/mail.php';

if (!is_post()) {
    redirect('index.php');
}

$email = trim($_POST['email'] ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Veuillez saisir une adresse email valide.');
    redirect('index.php?modal=forgot');
}

$stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    $token = bin2hex(random_bytes(32));

    $stmt = db()->prepare('UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?');
    $stmt->execute([$token, $user['id']]);

    $resetLink = 'http://localhost/kanbanio/public/reset_password.php?token=' . $token;

    sendResetPasswordMail($email, $resetLink);
}

set_flash('success', 'Si un compte existe avec cette adresse email, un lien de réinitialisation a été envoyé.');
redirect('index.php?modal=login');
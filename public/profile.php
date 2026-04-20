<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/mail.php';
require_auth();

$user = current_user();
$emailErrors = [];
$passwordErrors = [];

if (is_post()) {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_email') {
        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErrors[] = 'Veuillez saisir une adresse email valide.';
        } else {
            $stmt = db()->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $stmt->execute([$email, $user['id']]);

            if ($stmt->fetch()) {
                $emailErrors[] = 'Cet email est déjà utilisé.';
            }
        }

        if (empty($emailErrors)) {
            $stmt = db()->prepare('UPDATE users SET email = ? WHERE id = ?');
            $stmt->execute([$email, $user['id']]);

            refresh_session_user($user['id']);
            set_flash('success', 'Votre adresse email a été mise à jour.');
            redirect('profile.php');
        }
    }

    if ($action === 'update_password') {
        $currentPassword = trim($_POST['current_password'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmPassword = trim($_POST['confirm_password'] ?? '');

        $stmt = db()->prepare('SELECT email, password_hash FROM users WHERE id = ?');
        $stmt->execute([$user['id']]);
        $currentUser = $stmt->fetch();

        $passwordHash = (string) ($currentUser['password_hash'] ?? '');

        if (!password_verify($currentPassword, $passwordHash)) {
            $passwordErrors[] = 'Le mot de passe actuel est incorrect.';
        }

        if (mb_strlen($newPassword) < 6) {
            $passwordErrors[] = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
        }

        if ($newPassword !== $confirmPassword) {
            $passwordErrors[] = 'La confirmation du mot de passe ne correspond pas.';
        }

        if (empty($passwordErrors)) {
            $stmt = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $user['id']]);
            sendPasswordChangedMail($currentUser['email']);

            set_flash('success', 'Votre mot de passe a été mis à jour.');
            redirect('profile.php');
        }
    }

    if ($action === 'delete_account') {
        $confirmation = trim($_POST['confirmation'] ?? '');

        if ($confirmation !== 'SUPPRIMER') {
            set_flash('error', 'Tapez SUPPRIMER pour confirmer la suppression du compte.');
            redirect('profile.php');
        }

        $stmt = db()->prepare('SELECT email, first_name FROM users WHERE id = ?');
        $stmt->execute([$user['id']]);
        $currentUser = $stmt->fetch();

        if ($currentUser) {
            sendAccountDeletedMail(
                $currentUser['email'],
                $currentUser['first_name']
            );
        }

        $stmt = db()->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$user['id']]);

        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}

$currentPage = 'profile';
$pageTitle = 'Mon profil - Kanbanio';
require_once __DIR__ . '/../views/profile.view.php';
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/mail.php';

if (isset($_SESSION['user_id'])) {
    refresh_session_user($_SESSION['user_id']);

    if (isset($_SESSION['user_id'])) {
        redirect('dashboard.php');
    }
}

$modal = $_GET['modal'] ?? '';

$loginErrors = [];
$registerErrors = [];
$forgotErrors = [];
$resetErrors = [];

$loginEmail = '';

$registerData = [
    'first_name' => '',
    'last_name' => '',
    'birth_date' => '',
    'email' => '',
];

$resetToken = trim($_GET['token'] ?? $_POST['token'] ?? '');
$resetUser = null;

/* =======================
=== TOKEN VERIFICATION ===
=========================*/
if ($modal === 'reset' && $resetToken !== '') {
    $stmt = db()->prepare('
        SELECT id, email, reset_expires
        FROM users
        WHERE reset_token = ?
        LIMIT 1
    ');
    $stmt->execute([$resetToken]);
    $resetUser = $stmt->fetch();

    if (!$resetUser) {
        set_flash('error', 'Lien de réinitialisation invalide.');
        redirect('index.php?modal=forgot');
    }

    if (
        empty($resetUser['reset_expires']) ||
        strtotime($resetUser['reset_expires']) < time()
    ) {
        set_flash('error', 'Ce lien de réinitialisation a expiré.');
        redirect('index.php?modal=forgot');
    }
}

/* =======================
========== FORMS =========
=========================*/
if (is_post()) {
    $formType = $_POST['form_type'] ?? '';

    /* =======================
    ======= CONNEXION ========
    =========================*/
    if ($formType === 'login') {
        $loginEmail = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $modal = 'login';

        if ($loginEmail === '' || $password === '') {
            $loginErrors[] = 'Veuillez remplir tous les champs.';
        } else {
            $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$loginEmail]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['email'] = $user['email'];

                redirect('dashboard.php');
            }

            $loginErrors[] = 'Email ou mot de passe incorrect.';
        }
    }

    /* =======================
    ======== REGISTER ========
    =========================*/
    if ($formType === 'register') {
        $registerData['first_name'] = trim($_POST['first_name'] ?? '');
        $registerData['last_name'] = trim($_POST['last_name'] ?? '');
        $registerData['birth_date'] = $_POST['birth_date'] ?? '';
        $registerData['email'] = trim($_POST['email'] ?? '');

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $modal = 'register';

        if (
            $registerData['first_name'] === '' ||
            $registerData['last_name'] === '' ||
            $registerData['email'] === '' ||
            $password === '' ||
            $confirmPassword === ''
        ) {
            $registerErrors[] = 'Tous les champs obligatoires doivent être remplis.';
        }

        if ($registerData['email'] !== '' && !filter_var($registerData['email'], FILTER_VALIDATE_EMAIL)) {
            $registerErrors[] = 'Veuillez saisir une adresse email valide.';
        }

        if ($password !== $confirmPassword) {
            $registerErrors[] = 'Les mots de passe ne correspondent pas.';
        }

        if (mb_strlen($password) < 6) {
            $registerErrors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        if ($registerData['email'] !== '') {
            $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$registerData['email']]);

            if ($stmt->fetch()) {
                $registerErrors[] = 'Cet email est déjà utilisé.';
            }
        }

        if (empty($registerErrors)) {
            $stmt = db()->prepare('
                INSERT INTO users (first_name, last_name, birth_date, email, password_hash)
                VALUES (?, ?, ?, ?, ?)
            ');

            $stmt->execute([
                $registerData['first_name'],
                $registerData['last_name'],
                $registerData['birth_date'] !== '' ? $registerData['birth_date'] : null,
                $registerData['email'],
                password_hash($password, PASSWORD_DEFAULT),
            ]);

            sendAccountCreatedMail(
                $registerData['email'],
                $registerData['first_name']
            );

            set_flash('success', 'Compte créé avec succès. Vous pouvez maintenant vous connecter.');
            redirect('index.php?modal=login');
        }
    }

    /* =======================
    ========== RESET =========
    =========================*/
    if ($formType === 'reset_password') {
        $modal = 'reset';
        $resetToken = trim($_POST['token'] ?? '');

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($resetToken === '') {
            $resetErrors[] = 'Token de réinitialisation manquant.';
        } else {
            $stmt = db()->prepare('
                SELECT id, email, reset_expires
                FROM users
                WHERE reset_token = ?
                LIMIT 1
            ');
            $stmt->execute([$resetToken]);
            $resetUser = $stmt->fetch();

            if (!$resetUser) {
                $resetErrors[] = 'Lien de réinitialisation invalide.';
            } elseif (
                empty($resetUser['reset_expires']) ||
                strtotime($resetUser['reset_expires']) < time()
            ) {
                $resetErrors[] = 'Ce lien de réinitialisation a expiré.';
            }
        }

        if ($password === '' || $confirmPassword === '') {
            $resetErrors[] = 'Veuillez remplir tous les champs.';
        }

        if ($password !== '' && mb_strlen($password) < 6) {
            $resetErrors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        if ($password !== $confirmPassword) {
            $resetErrors[] = 'Les mots de passe ne correspondent pas.';
        }

        if (empty($resetErrors) && $resetUser) {
            $stmt = db()->prepare('
                UPDATE users
                SET password_hash = ?, reset_token = NULL, reset_expires = NULL
                WHERE id = ?
            ');
            $stmt->execute([
                password_hash($password, PASSWORD_DEFAULT),
                $resetUser['id']
            ]);

            sendPasswordChangedMail($resetUser['email']);

            set_flash('success', 'Votre mot de passe a bien été réinitialisé. Vous pouvez maintenant vous connecter.');
            redirect('index.php?modal=login');
        }
    }
}

require_once __DIR__ . '/../views/index.view.php';
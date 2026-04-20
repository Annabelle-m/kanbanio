<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/mail.php';

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$errors = [];

if ($token === '') {
    set_flash('error', 'Lien de réinitialisation invalide.');
    redirect('index.php?modal=forgot');
}

$stmt = db()->prepare('SELECT id, first_name, email, reset_expires FROM users WHERE reset_token = ? LIMIT 1');
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    set_flash('error', 'Lien de réinitialisation invalide ou introuvable.');
    redirect('index.php?modal=forgot');
}

if (empty($user['reset_expires']) || strtotime($user['reset_expires']) < time()) {
    set_flash('error', 'Ce lien de réinitialisation a expiré.');
    redirect('index.php?modal=forgot');
}

if (is_post()) {
    $password = trim($_POST['password'] ?? '');
    $passwordConfirm = trim($_POST['password_confirm'] ?? '');

    if ($password === '' || $passwordConfirm === '') {
        $errors[] = 'Veuillez remplir tous les champs.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if ($password !== $passwordConfirm) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }

    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $update = db()->prepare('
            UPDATE users
            SET password = ?, reset_token = NULL, reset_expires = NULL
            WHERE id = ?
        ');
        $update->execute([$passwordHash, $user['id']]);

        set_flash('success', 'Votre mot de passe a bien été réinitialisé. Vous pouvez maintenant vous connecter.');
        redirect('index.php?modal=login');
    }
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe - Kanbanio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .reset-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .reset-wrap {
            width: min(560px, 100%);
        }

        .reset-card {
            padding: 2rem;
        }

        .reset-header {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .reset-header .brand-mark {
            justify-content: center;
            margin-bottom: 1rem;
        }

        .reset-title {
            margin: 0 0 0.5rem;
            font-size: clamp(1.8rem, 4vw, 2.3rem);
            color: var(--text-dark);
        }

        .reset-subtitle {
            margin: 0;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .reset-form {
            display: grid;
            gap: 1rem;
        }

        .form-group {
            display: grid;
            gap: 0.45rem;
        }

        .reset-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-top: 0.5rem;
        }

        .reset-actions .btn {
            flex: 1;
        }

        .errors {
            margin-bottom: 1rem;
        }

        .back-link {
            margin-top: 1rem;
            text-align: center;
        }

        .back-link a {
            color: var(--btn-main);
            font-weight: 600;
        }

        .back-link a:hover {
            color: var(--btn-main-hover);
        }

        @media (max-width: 575.98px) {
            .reset-card {
                padding: 1.5rem;
            }

            .reset-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body class="app-body">
    <main class="reset-page">
        <div class="reset-wrap">
            <section class="auth-card card-contrast reset-card">
                <div class="reset-header">
                    <a class="brand-mark" href="index.php">
                        <span class="brand-icon-lg">K</span>
                        <span>Kanbanio</span>
                    </a>

                    <h1 class="reset-title">Réinitialiser le mot de passe</h1>
                    <p class="reset-subtitle">
                        Choisissez un nouveau mot de passe pour sécuriser votre compte.
                    </p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="errors">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="reset_password.php" class="reset-form">
                    <input type="hidden" name="token" value="<?php echo e($token); ?>">

                    <div class="form-group">
                        <label class="form-label" for="reset-password">Nouveau mot de passe</label>
                        <input
                            class="form-control"
                            type="password"
                            id="reset-password"
                            name="password"
                            placeholder="Au moins 8 caractères"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="reset-confirm-password">Confirmer le mot de passe</label>
                        <input
                            class="form-control"
                            type="password"
                            id="reset-confirm-password"
                            name="password_confirm"
                            placeholder="Saisissez à nouveau le mot de passe"
                            required>
                    </div>

                    <div class="reset-actions">
                        <a href="index.php" class="btn btn-soft">Annuler</a>
                        <button type="submit" class="btn btn-primary">Modifier le mot de passe</button>
                    </div>
                </form>

                <div class="back-link">
                    <a href="index.php">Retour à la connexion</a>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
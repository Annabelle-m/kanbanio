<?php require __DIR__ . '/partials/app_header.php'; ?>
<div class="app-shell px-3 px-lg-4 mt-4 mt-lg-5">
    <div class="d-flex justify-content-end mb-4">
        <a href="dashboard.php" class="btn btn-outline-light">Revenir au dashboard</a>
    </div>

    <section class="row g-4">
        <div class="col-lg-4">
            <div class="profile-card profile-card-contrast p-4 h-100 text-center">
                <div class="profile-avatar mx-auto mb-3" style="width: 88px; height: 88px; font-size: 1.5rem;">
                    <?php echo escape(user_initials($user)); ?>
                </div>
                <h1 class="h3 mb-2"><?php echo escape(trim($user['first_name'] . ' ' . $user['last_name'])); ?></h1>
                <p class="text-muted-app mb-0"><?php echo escape($user['email']); ?></p>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="dashboard-card card-contrast p-4 mb-4">
                <h2 class="h4 mb-3">Modifier l'email</h2>
                <?php if (!empty($emailErrors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($emailErrors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post" class="row g-3">
                    <input type="hidden" name="action" value="update_email">
                    <div class="col-md-8">
                        <label class="form-label" for="email">Nouvel email</label>
                        <input class="form-control" type="email" id="email" name="email" value="<?php echo escape($user['email']); ?>" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-lg w-100">Mettre à jour</button>
                    </div>
                </form>
            </div>

            <div class="dashboard-card card-contrast p-4 mb-4">
                <h2 class="h4 mb-3">Modifier le mot de passe</h2>
                <?php if (!empty($passwordErrors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($passwordErrors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post" class="row g-3">
                    <input type="hidden" name="action" value="update_password">
                    <div class="col-md-4">
                        <label class="form-label" for="current_password">Mot de passe actuel</label>
                        <input class="form-control" type="password" id="current_password" name="current_password" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="new_password">Nouveau mot de passe</label>
                        <input class="form-control" type="password" id="new_password" name="new_password" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="confirm_password">Confirmation</label>
                        <input class="form-control" type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-lg w-30">Changer le mot de passe</button>
                    </div>
                </form>
            </div>

            <div class="dashboard-card card-contrast p-4 account-danger">
                <h2 class="h4 mb-3">Supprimer le profil</h2>
                <p class="text-muted-app">Cette action est définitive. Tous vos projets et toutes vos tâches seront supprimés.</p>
                <form method="post" class="row g-3" onsubmit="return confirm('Supprimer définitivement votre compte ?');">
                    <input type="hidden" name="action" value="delete_account">
                    <div class="col-md-8">
                        <label class="form-label" for="confirmation">Tapez SUPPRIMER pour confirmer</label>
                        <input class="form-control" type="text" id="confirmation" name="confirmation" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-danger btn-lg w-100">Supprimer le profil</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
<?php require __DIR__ . '/partials/app_footer.php'; ?>

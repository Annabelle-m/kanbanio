<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true" <?php echo $modal === 'login' ? 'data-auto-open="true"' : ''; ?>>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h2 class="modal-title h4 mb-0">Connexion</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($loginErrors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($loginErrors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php?modal=login" class="d-grid gap-3">
                    <input type="hidden" name="form_type" value="login">

                    <div>
                        <label class="form-label" for="login-email">Email</label>
                        <input
                            class="form-control"
                            type="email"
                            id="login-email"
                            name="email"
                            value="<?php echo escape($loginEmail); ?>"
                            required>
                    </div>

                    <div>
                        <label class="form-label" for="login-password">Mot de passe</label>
                        <input class="form-control" type="password" id="login-password" name="password" required>
                    </div>

                    <div class="auth-links d-flex flex-column gap-2">
                        <button
                            type="button"
                            class="btn btn-link auth-switch p-0 text-start"
                            data-bs-target="#registerModal"
                            data-bs-toggle="modal"
                            data-bs-dismiss="modal">
                            Vous n'avez pas de compte ? Créer un compte
                        </button>
                        <button
                            type="button"
                            class="btn btn-link auth-switch p-0 text-start"
                            data-bs-target="#forgotPasswordModal"
                            data-bs-toggle="modal"
                            data-bs-dismiss="modal">
                            Mot de passe oublié ?
                        </button>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Se connecter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
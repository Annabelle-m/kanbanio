<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true" <?php echo $modal === 'register' ? 'data-auto-open="true"' : ''; ?>>
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h2 class="modal-title h4 mb-0">Créer un compte</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($registerErrors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($registerErrors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php?modal=register" class="row g-3">
                    <input type="hidden" name="form_type" value="register">

                    <div class="col-md-6">
                        <label class="form-label" for="first_name">Prénom</label>
                        <input
                            class="form-control"
                            type="text"
                            id="first_name"
                            name="first_name"
                            value="<?php echo escape($registerData['first_name']); ?>"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="last_name">Nom</label>
                        <input
                            class="form-control"
                            type="text"
                            id="last_name"
                            name="last_name"
                            value="<?php echo escape($registerData['last_name']); ?>"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="birth_date">Date de naissance</label>
                        <input
                            class="form-control"
                            type="date"
                            id="birth_date"
                            name="birth_date"
                            value="<?php echo escape($registerData['birth_date']); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="register-email">Email</label>
                        <input
                            class="form-control"
                            type="email"
                            id="register-email"
                            name="email"
                            value="<?php echo escape($registerData['email']); ?>"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="password">Mot de passe</label>
                        <input class="form-control" type="password" id="password" name="password" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="confirm_password">Confirmer le mot de passe</label>
                        <input
                            class="form-control"
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            required>
                    </div>

                    <div class="col-12">
                        <button
                            type="button"
                            class="btn btn-link auth-switch p-0"
                            data-bs-target="#loginModal"
                            data-bs-toggle="modal"
                            data-bs-dismiss="modal">
                            Vous avez déjà un compte ? Se connecter
                        </button>
                    </div>

                    <div class="col-12 d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer mon compte</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
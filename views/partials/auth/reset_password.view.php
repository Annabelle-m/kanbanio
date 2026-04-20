<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true" <?php echo $modal === 'reset' ? 'data-auto-open="true"' : ''; ?>>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h2 class="modal-title h4 mb-0">Réinitialiser le mot de passe</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($resetErrors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($resetErrors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php?modal=reset" class="d-grid gap-3">
                    <input type="hidden" name="form_type" value="reset_password">
                    <input type="hidden" name="token" value="<?php echo escape($resetToken); ?>">

                    <div>
                        <label class="form-label" for="reset-password">Nouveau mot de passe</label>
                        <input
                            class="form-control"
                            type="password"
                            id="reset-password"
                            name="password"
                            required>
                    </div>

                    <div>
                        <label class="form-label" for="reset-confirm-password">Confirmer le mot de passe</label>
                        <input
                            class="form-control"
                            type="password"
                            id="reset-confirm-password"
                            name="confirm_password"
                            required>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Modifier le mot de passe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
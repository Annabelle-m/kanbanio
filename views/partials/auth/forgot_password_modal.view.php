<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true" <?php echo $modal === 'forgot' ? 'data-auto-open="true"' : ''; ?>>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h2 class="modal-title h4 mb-0">Mot de passe oublié</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted-app mb-3">
                    Saisissez votre adresse email. <br>
                    Un lien de réinitialisation vous sera envoyé si vous possédez un
                    compte.
                </p>

                <form method="post" action="forgot_password.php" class="d-grid gap-3">
                    <div>
                        <label class="form-label" for="forgot-email">Email</label>
                        <input class="form-control" type="email" id="forgot-email" name="email" required>
                    </div>

                    <div class="d-flex gap-2 justify-content-between flex-wrap">
                        <button type="button" class="btn btn-link auth-switch p-0" data-bs-target="#loginModal"
                            data-bs-toggle="modal" data-bs-dismiss="modal">
                            Retour à la connexion
                        </button>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Fermer</button>
                            <button type="submit" class="btn btn-primary">Valider</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
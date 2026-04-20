<?php require __DIR__ . '/partials/app_header.php'; ?>
<div class="app-shell px-3 px-lg-4 mt-4 mt-lg-5">
    <section class="hero-card mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
            <div>
                <p class="text-uppercase small text-muted-app mb-2">Espace projets</p>
                <h1 class="display-6 fw-bold mb-2">Gérez tous vos projets</h1>
                <p class="text-muted-app mb-0">Organisez votre travail avec une vue claire et intuitive. Créez des projets, structurez vos idées en tâches, et suivez leur progression en temps réel grâce à un tableau kanban fluide et moderne.
                </p>
            </div>
            <div class="glass-panel p-3 p-md-4 w-100" style="max-width: 420px;">
                <form method="post" action="create_board.php" class="d-grid gap-3">
                    <div>
                        <label class="form-label" for="title">Nom du projet</label>
                        <input class="form-control" type="text" id="title" name="title"
                            placeholder="Ex. Lancement nouveau produit" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Créer un projet</button>
                </form>
            </div>
        </div>
    </section>

    <section class="row g-4">
        <?php if (empty($boards)): ?>
            <div class="col-12">
                <div class="dashboard-card empty-state">Vous n'avez pas encore de projet.</div>
            </div>
        <?php else: ?>
            <?php foreach ($boards as $board): ?>
                <div class="col-md-6 col-xl-4">
                    <article class="project-card h-100">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <h2 class="h4 mb-1"><?php echo escape($board['title']); ?></h2>
                                <p class="project-meta mb-0"><?php echo (int) $board['tasks_count']; ?> tâche(s) •
                                    <?php echo (int) ($board['done_count'] ?? 0); ?> terminée(s)</p>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="board.php?id=<?php echo (int) $board['id']; ?>" class="btn btn-primary">Continuer</a>
                            <form method="post" action="delete_board.php" onsubmit="return confirm('Supprimer ce projet ?');">
                                <input type="hidden" name="board_id" value="<?php echo (int) $board['id']; ?>">
                                <button type="submit" class="btn btn-outline-light">Supprimer</button>
                            </form>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/partials/app_footer.php'; ?>
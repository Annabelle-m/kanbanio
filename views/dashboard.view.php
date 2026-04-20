<?php require __DIR__ . '/partials/app_header.php'; ?>
<div class="app-shell px-3 px-lg-4 mt-4 mt-lg-5">
    <section class="hero-card mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-12">
                <p class="text-uppercase small text-muted-app mb-2">Bienvenue
                    <?php echo escape($_SESSION['first_name'] ?? ''); ?>
                </p>
                <h1 class="display-5 fw-bold mb-3">Pilotez vos projets simplement, du début à la livraison</h1>
                <p class="text-muted-app mb-0">
                    Centralisez vos projets, suivez leur progression et concentrez-vous sur l’essentiel.
                </p>
            </div>
        </div>
    </section>

    <section class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="dashboard-card dashboard-stat h-100">
                <span>Projets en cours</span>
                <strong><?php echo $boardsCount; ?></strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card dashboard-stat h-100">
                <span>Tâches ouvertes</span>
                <strong><?php echo $tasksCount; ?></strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card dashboard-stat h-100">
                <span>Tâches terminées</span>
                <strong><?php echo $doneCount; ?></strong>
            </div>
        </div>
    </section>

    <section class="row g-4 align-items-start">
        <div class="col-xl-8">
            <div class="dashboard-card p-4 h-100">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h2 class="h3 mb-1">Derniers projets</h2>
                        <p class="text-muted-app mb-0">Reprenez rapidement là où vous vous êtes arrêté.</p>
                    </div>
                    <a href="create_board.php" class="btn btn-soft">Créer un projet</a>
                    <a href="boards.php" class="btn btn-primary">Voir tous les projets</a>
                </div>

                <?php if (empty($recentBoards)): ?>
                    <div class="empty-state glass-panel">Aucun projet pour le moment. Créez votre premier projet dans
                        l'onglet Projets.</div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($recentBoards as $board): ?>
                            <div class="col-md-6">
                                <div class="project-card h-100">
                                    <h3 class="h5"><?php echo escape($board['title']); ?></h3>
                                    <p class="project-meta mb-3"><?php echo (int) $board['tasks_count']; ?> tâche(s)</p>
                                    <a href="board.php?id=<?php echo (int) $board['id']; ?>"
                                        class="btn btn-outline-light">Continuer</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="dashboard-card p-4 h-100">
                <h2 class="h4 mb-3">Conseil</h2>
                <p class="text-muted-app mb-0">
                    Gardez vos projets simples : une structure claire, des priorités définies et des délais réalistes.
                    Moins de complexité, plus d’efficacité.
                </p>
            </div>
        </div>
    </section>
</div>
<?php require __DIR__ . '/partials/app_footer.php'; ?>
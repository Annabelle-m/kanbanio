<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kanbanio - Organisez vos tâches simplement</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <?php if ($flash = get_flash()): ?>
        <div class="flash-toast-wrap">
            <div class="flash-toast flash-toast-<?php echo escape($flash['type'] === 'success' ? 'success' : 'danger'); ?>"
                data-flash-toast>
                <span class="flash-toast-icon"><?php echo $flash['type'] === 'success' ? '✓' : '!'; ?></span>
                <div class="flash-toast-content">
                    <strong class="flash-toast-title">
                        <?php echo $flash['type'] === 'success' ? 'Mise à jour effectuée' : 'Attention'; ?>
                    </strong>
                    <div><?php echo escape($flash['message']); ?></div>
                </div>
                <button type="button" class="flash-toast-close" data-flash-close aria-label="Fermer">&times;</button>
            </div>
        </div>
    <?php endif; ?>

    <div class="app-body">
        <header class="topbar">
            <div class="app-shell d-flex align-items-center justify-content-between py-3">
                <a href="index.php" class="brand-mark">
                    <span class="brand-icon-lg">K</span>
                    <div>
                        <strong class="d-block fs-5">Kanbanio</strong>
                        <small class="text-muted-app">Organisation simple et claire</small>
                    </div>
                </a>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-soft" data-bs-toggle="modal" data-bs-target="#loginModal">
                        Se connecter
                    </button>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal">
                        Créer un compte
                    </button>
                </div>
            </div>
        </header>

        <main class="app-shell py-4 py-lg-5">
            <section class="hero-card mb-4 mb-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="tag-badge mb-3">Application kanban</span>
                        <h1 class="display-5 fw-bold mb-3">Pilotez vos projets sans vous disperser.</h1>
                        <p class="lead text-muted-app mb-4">
                            Kanbanio vous aide à visualiser vos tâches, suivre leur avancement et garder une
                            organisation claire au quotidien.
                        </p>

                        <div class="hero-actions">
                            <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#registerModal">
                                Commencer
                            </button>
                            <button type="button" class="btn btn-soft btn-lg" data-bs-toggle="modal" data-bs-target="#loginModal">
                                J’ai déjà un compte
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="row g-3 mb-4 mb-lg-5">
                <div class="col-md-4">
                    <div class="dashboard-stat glass-panel h-100">
                        <span>Organisation</span>
                        <strong>Simple</strong>
                        <p class="text-muted-app mb-0 mt-2">
                            Une interface lisible pour gérer vos tâches sans surcharge visuelle.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-stat glass-panel h-100">
                        <span>Suivi</span>
                        <strong>Clair</strong>
                        <p class="text-muted-app mb-0 mt-2">
                            Faites avancer vos cartes entre les statuts et gardez une vue immédiate sur le travail en cours.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-stat glass-panel h-100">
                        <span>Usage</span>
                        <strong>Rapide</strong>
                        <p class="text-muted-app mb-0 mt-2">
                            Créez un compte, ouvrez un projet et commencez à organiser vos tâches en quelques minutes.
                        </p>
                    </div>
                </div>
            </section>

            <section class="glass-panel p-4 p-lg-5">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-6">
                        <h2 class="h3 fw-bold mb-3">Ce que vous pouvez faire</h2>
                        <ul class="list-clean d-grid gap-3">
                            <li class="d-flex gap-3">
                                <span class="brand-icon">1</span>
                                <div>
                                    <strong class="d-block mb-1">Créer vos projets</strong>
                                    <span class="text-muted-app">Chaque espace regroupe vos tâches dans une vue claire et structurée.</span>
                                </div>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="brand-icon">2</span>
                                <div>
                                    <strong class="d-block mb-1">Suivre l’avancement</strong>
                                    <span class="text-muted-app">Passez facilement une tâche de “À faire” à “En cours”, puis à “Terminé”.</span>
                                </div>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="brand-icon">3</span>
                                <div>
                                    <strong class="d-block mb-1">Rester organisé</strong>
                                    <span class="text-muted-app">Ajoutez une description, une deadline et gardez l’essentiel visible au bon endroit.</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <?php require __DIR__ . '/partials/auth/login_modal.view.php'; ?>
    <?php require __DIR__ . '/partials/auth/register_modal.view.php'; ?>
    <?php require __DIR__ . '/partials/auth/forgot_password_modal.view.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/index.js"></script>
</body>

</html>
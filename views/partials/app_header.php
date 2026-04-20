<?php
$user = current_user();
$currentPage = $currentPage ?? '';
$pageTitle = $pageTitle ?? 'Kanbanio';
$flash = $flash ?? get_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="app-body">
<?php if ($user): ?>
<header class="topbar sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container-fluid app-shell px-3 px-lg-4">
            <a class="navbar-brand brand-mark d-flex align-items-center me-3" href="dashboard.php">
                <span class="brand-icon">K</span>
                <span>Kanbanio</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse mt-3 mt-lg-0" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-3 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link nav-pill <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>" href="dashboard.php">
                            Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-pill <?php echo $currentPage === 'projects' || $currentPage === 'board' ? 'active' : ''; ?>" href="boards.php">
                            Mes projets
                        </a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 ms-lg-auto">
                    <a href="profile.php" class="profile-chip text-decoration-none d-flex align-items-center gap-3">
                        <span class="profile-avatar"><?php echo escape(user_initials($user)); ?></span>

                        <span class="profile-text d-flex flex-column">
                            <strong><?php echo escape(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))); ?></strong>
                            <small><?php echo escape($user['email'] ?? ''); ?></small>
                        </span>
                    </a>

                    <a href="logout.php" class="logout-chip text-decoration-none d-inline-flex align-items-center justify-content-center" title="Se déconnecter" aria-label="Se déconnecter">
                        <span class="logout-icon">⎋</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
<?php endif; ?>

<?php if ($flash): ?>
    <div class="flash-toast-wrap">
        <div class="flash-toast flash-toast-<?php echo escape($flash['type'] === 'success' ? 'success' : 'danger'); ?>" data-flash-toast>
            <span class="flash-toast-icon"><?php echo $flash['type'] === 'success' ? '✓' : '!'; ?></span>
            <div class="flash-toast-content">
                <strong class="flash-toast-title"><?php echo $flash['type'] === 'success' ? 'Mise à jour effectuée' : 'Attention'; ?></strong>
                <div><?php echo escape($flash['message']); ?></div>
            </div>
            <button type="button" class="flash-toast-close" data-flash-close aria-label="Fermer">&times;</button>
        </div>
    </div>
<?php endif; ?>

<main class="pb-5"></main>
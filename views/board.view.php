<?php require __DIR__ . '/partials/app_header.php'; ?>

<div class="app-shell px-3 px-lg-4 mt-4 mt-lg-5">
    <section class="hero-card mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
            <div>
                <p class="text-uppercase small text-muted-app mb-2">Projet</p>

                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <h1 class="board-header-title"><?php echo escape($board['title']); ?></h1>

                    <div class="dropdown">
                        <button
                            class="btn btn-soft icon-dropdown"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Options du projet">
                            ▾
                        </button>

                        <div class="dropdown-menu p-3" style="min-width: 320px;">
                            <form method="post" action="update_board.php" class="d-grid gap-2 mb-3">
                                <input type="hidden" name="board_id" value="<?php echo (int) $board['id']; ?>">

                                <label class="form-label mb-0" for="rename-board">Modifier le nom</label>
                                <input
                                    class="form-control"
                                    type="text"
                                    id="rename-board"
                                    name="title"
                                    value="<?php echo escape($board['title']); ?>"
                                    required>

                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </form>

                            <form
                                method="post"
                                action="delete_board.php"
                                onsubmit="return confirm('Annuler ce projet et supprimer toutes ses tâches ?');">
                                <input type="hidden" name="board_id" value="<?php echo (int) $board['id']; ?>">
                                <button type="submit" class="btn btn-outline-danger w-100">Annuler le projet</button>
                            </form>
                        </div>
                    </div>
                </div>

                <p class="text-muted-app mb-0 mt-2">
                    Suivez vos tâches, vos priorités et vos échéances depuis un tableau clair et rapide à utiliser.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="boards.php" class="btn btn-outline-light">Retour aux projets</a>
            </div>
        </div>
    </section>

    <section class="board-columns">
        <?php foreach (['todo' => 'À faire', 'doing' => 'En cours', 'done' => 'Terminé'] as $status => $label): ?>
            <article class="board-column dashboard-card">
                <header class="column-header <?php echo escape($status); ?> d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <h2><?php echo escape($label); ?></h2>
                        <small><?php echo count($columns[$status]); ?> tâche(s)</small>
                    </div>

                    <?php if (in_array($status, ['todo', 'doing'], true)): ?>
                        <button
                            type="button"
                            class="btn btn-primary btn-sm open-create-task-modal"
                            data-bs-toggle="modal"
                            data-bs-target="#createTaskModal"
                            data-default-status="<?php echo escape($status); ?>">
                            Créer une tâche
                        </button>
                    <?php endif; ?>
                </header>

                <div class="column-body">
                    <?php if (empty($columns[$status])): ?>
                        <div class="empty-state glass-panel">Aucune tâche dans cette colonne.</div>
                    <?php else: ?>
                        <?php foreach ($columns[$status] as $task): ?>
                            <article class="task-card <?php echo $task['status'] === 'done' ? 'task-card-done' : ''; ?>">
                                <div class="task-top">
                                    <div>
                                        <h3 class="task-title"><?php echo escape($task['title']); ?></h3>
                                    </div>

                                    <div class="dropdown">
                                        <button
                                            class="btn btn-sm btn-task-menu"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            aria-label="Options de la tâche">
                                            ▾
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <button
                                                    type="button"
                                                    class="dropdown-item"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editTaskModal-<?php echo (int) $task['id']; ?>">
                                                    Modifier
                                                </button>
                                            </li>
                                            <li>
                                                <form
                                                    method="post"
                                                    action="delete_task.php"
                                                    onsubmit="return confirm('Supprimer cette tâche ?');">
                                                    <input type="hidden" name="task_id" value="<?php echo (int) $task['id']; ?>">
                                                    <button type="submit" class="dropdown-item text-danger">Supprimer</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <p class="task-description mb-0">
                                    <?php echo escape($task['description'] ?: 'Aucune description pour cette tâche.'); ?>
                                </p>

                                <?php if (!empty($task['tag_name']) || !empty($task['due_date'])): ?>
                                    <div class="task-meta mt-3">
                                        <?php if (!empty($task['tag_name'])): ?>
                                            <span
                                                class="tag-badge"
                                                style="background: <?php echo escape($tagOptions[$task['tag_color']] ?? '#5B8DEF'); ?>; color: #fff;">
                                                <?php echo escape($task['tag_name']); ?>
                                            </span>
                                        <?php endif; ?>

                                        <?php if (!empty($task['due_date'])): ?>
                                            <span class="deadline-badge">
                                                Date Limite : <?php echo escape(format_deadline($task['due_date'])); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="move-actions">
                                    <?php foreach (['todo' => 'À faire', 'doing' => 'En cours', 'done' => 'Terminé'] as $targetStatus => $targetLabel): ?>
                                        <?php if ($targetStatus !== $task['status']): ?>
                                            <form class="inline-form" method="post" action="move_task.php">
                                                <input type="hidden" name="task_id" value="<?php echo (int) $task['id']; ?>">
                                                <input type="hidden" name="status" value="<?php echo escape($targetStatus); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                    <?php echo escape($targetLabel); ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</div>

<?php require __DIR__ . '/partials/board/create_task_modal.view.php'; ?>
<?php require __DIR__ . '/partials/board/edit_task_modal.view.php'; ?>

<script src="assets/js/board.js"></script>

<?php require __DIR__ . '/partials/app_footer.php'; ?>
<div
    class="modal fade"
    id="createTaskModal"
    tabindex="-1"
    aria-hidden="true"
    <?php echo (!empty($modalErrors) || (($_GET['open'] ?? '') === 'create-task')) ? 'data-auto-open="true"' : ''; ?>>
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <p class="text-uppercase small text-muted-app mb-1">Créer une tâche</p>
                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <?php if (!empty($modalErrors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($modalErrors as $error): ?>
                                <li><?php echo escape($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="create_task.php" class="row g-3">
                    <input type="hidden" name="board_id" value="<?php echo (int) $board['id']; ?>">

                    <div class="col-md-6">
                        <label class="form-label" for="create-title">Titre</label>
                        <input
                            class="form-control"
                            type="text"
                            id="create-title"
                            name="title"
                            value="<?php echo escape($taskForm['title']); ?>"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="create-status">Colonne de départ</label>
                        <select class="form-select" id="create-status" name="status">
                            <option value="todo" <?php echo $taskForm['status'] === 'todo' ? 'selected' : ''; ?>>À faire</option>
                            <option value="doing" <?php echo $taskForm['status'] === 'doing' ? 'selected' : ''; ?>>En cours</option>
                            <option value="done" <?php echo $taskForm['status'] === 'done' ? 'selected' : ''; ?>>Terminé</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="create-description">Description</label>
                        <textarea
                            class="form-control"
                            id="create-description"
                            name="description"
                            rows="4"><?php echo escape($taskForm['description']); ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="create-due-date">Deadline</label>
                        <input
                            class="form-control"
                            type="date"
                            id="create-due-date"
                            name="due_date"
                            value="<?php echo escape($taskForm['due_date']); ?>">
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input
                                class="form-check-input task-tag-toggle"
                                type="checkbox"
                                role="switch"
                                id="create-has-tag"
                                name="has_tag"
                                value="1"
                                data-target="#create-tag-fields"
                                <?php echo $taskForm['has_tag'] === '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="create-has-tag">Ajouter un tag</label>
                        </div>
                    </div>

                    <div
                        id="create-tag-fields"
                        class="col-12 row g-3 <?php echo $taskForm['has_tag'] === '1' ? '' : 'd-none'; ?>">
                        <div class="col-md-6">
                            <label class="form-label" for="create-tag-name">Texte du tag</label>
                            <input
                                class="form-control"
                                type="text"
                                id="create-tag-name"
                                name="tag_name"
                                value="<?php echo escape($taskForm['tag_name']); ?>"
                                placeholder="Ex. Marketing">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="create-tag-color">Couleur</label>
                            <select class="form-select" id="create-tag-color" name="tag_color">
                                <?php foreach ($tagOptions as $colorName => $hex): ?>
                                    <option
                                        value="<?php echo escape($colorName); ?>"
                                        <?php echo $taskForm['tag_color'] === $colorName ? 'selected' : ''; ?>>
                                        <?php echo ucfirst(escape($colorName)); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer la tâche</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
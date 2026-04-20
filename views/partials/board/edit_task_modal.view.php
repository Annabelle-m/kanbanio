<?php foreach (['todo', 'doing', 'done'] as $modalStatus): ?>
    <?php foreach ($columns[$modalStatus] as $task): ?>
        <?php
        $editFormData = [
            'title' => $task['title'] ?? '',
            'status' => $task['status'] ?? 'todo',
            'description' => $task['description'] ?? '',
            'due_date' => $task['due_date'] ?? '',
            'has_tag' => !empty($task['tag_name']) ? '1' : '0',
            'tag_name' => $task['tag_name'] ?? '',
            'tag_color' => $task['tag_color'] ?? 'bleu',
        ];
        ?>

        <div class="modal fade" id="editTaskModal-<?php echo (int) $task['id']; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <div>
                            <p class="text-uppercase small text-muted-app mb-1">Modifier une tâche</p>
                        </div>
                        <button
                            type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal"
                            aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body">
                        <form method="post" action="edit_task.php" class="row g-3">
                            <input type="hidden" name="task_id" value="<?php echo (int) $task['id']; ?>">

                            <div class="col-md-6">
                                <label class="form-label" for="edit-title-<?php echo (int) $task['id']; ?>">Titre</label>
                                <input
                                    class="form-control"
                                    type="text"
                                    id="edit-title-<?php echo (int) $task['id']; ?>"
                                    name="title"
                                    value="<?php echo escape($editFormData['title']); ?>"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="edit-status-<?php echo (int) $task['id']; ?>">Statut</label>
                                <select
                                    class="form-select"
                                    id="edit-status-<?php echo (int) $task['id']; ?>"
                                    name="status">
                                    <option value="todo" <?php echo $editFormData['status'] === 'todo' ? 'selected' : ''; ?>>À faire</option>
                                    <option value="doing" <?php echo $editFormData['status'] === 'doing' ? 'selected' : ''; ?>>En cours</option>
                                    <option value="done" <?php echo $editFormData['status'] === 'done' ? 'selected' : ''; ?>>Terminé</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="edit-description-<?php echo (int) $task['id']; ?>">Description</label>
                                <textarea
                                    class="form-control"
                                    id="edit-description-<?php echo (int) $task['id']; ?>"
                                    name="description"
                                    rows="4"><?php echo escape($editFormData['description']); ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="edit-due-date-<?php echo (int) $task['id']; ?>">Deadline</label>
                                <input
                                    class="form-control"
                                    type="date"
                                    id="edit-due-date-<?php echo (int) $task['id']; ?>"
                                    name="due_date"
                                    value="<?php echo escape($editFormData['due_date']); ?>">
                            </div>

                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input task-tag-toggle"
                                        type="checkbox"
                                        role="switch"
                                        id="edit-has-tag-<?php echo (int) $task['id']; ?>"
                                        name="has_tag"
                                        value="1"
                                        data-target="#edit-tag-fields-<?php echo (int) $task['id']; ?>"
                                        <?php echo $editFormData['has_tag'] === '1' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="edit-has-tag-<?php echo (int) $task['id']; ?>">
                                        Ajouter un tag
                                    </label>
                                </div>
                            </div>

                            <div
                                id="edit-tag-fields-<?php echo (int) $task['id']; ?>"
                                class="col-12 row g-3 <?php echo $editFormData['has_tag'] === '1' ? '' : 'd-none'; ?>">
                                <div class="col-md-6">
                                    <label class="form-label" for="edit-tag-name-<?php echo (int) $task['id']; ?>">Texte du tag</label>
                                    <input
                                        class="form-control"
                                        type="text"
                                        id="edit-tag-name-<?php echo (int) $task['id']; ?>"
                                        name="tag_name"
                                        value="<?php echo escape($editFormData['tag_name']); ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="edit-tag-color-<?php echo (int) $task['id']; ?>">Couleur</label>
                                    <select
                                        class="form-select"
                                        id="edit-tag-color-<?php echo (int) $task['id']; ?>"
                                        name="tag_color">
                                        <?php foreach ($tagOptions as $colorName => $hex): ?>
                                            <option
                                                value="<?php echo escape($colorName); ?>"
                                                <?php echo $editFormData['tag_color'] === $colorName ? 'selected' : ''; ?>>
                                                <?php echo ucfirst(escape($colorName)); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endforeach; ?>
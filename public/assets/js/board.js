document.addEventListener('DOMContentLoaded', function () {
    const createTaskModalElement = document.getElementById('createTaskModal');
    const createTaskStatusSelect = document.getElementById('create-status');

    document.querySelectorAll('.open-create-task-modal').forEach(function (button) {
        button.addEventListener('click', function () {
            const defaultStatus = button.getAttribute('data-default-status');

            if (createTaskStatusSelect && defaultStatus) {
                createTaskStatusSelect.value = defaultStatus;
            }
        });
    });

    if (createTaskModalElement && createTaskModalElement.hasAttribute('data-auto-open')) {
        const modalInstance = new bootstrap.Modal(createTaskModalElement);
        modalInstance.show();
    }

    document.addEventListener('change', function (event) {
        if (!event.target.classList.contains('task-tag-toggle')) {
            return;
        }

        const targetSelector = event.target.getAttribute('data-target');
        const targetElement = document.querySelector(targetSelector);

        if (!targetElement) {
            return;
        }

        if (event.target.checked) {
            targetElement.classList.remove('d-none');
        } else {
            targetElement.classList.add('d-none');
        }
    });
});
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const autoOpenModal = document.querySelector('[data-auto-open="true"]');
        if (autoOpenModal) {
            const modal = new bootstrap.Modal(autoOpenModal);
            modal.show();
        }

        const tagEnabled = document.getElementById('has_tag');
        const tagFields = document.getElementById('tag-fields');

        if (tagEnabled && tagFields) {
            const toggleTagFields = () => {
                tagFields.classList.toggle('d-none', !tagEnabled.checked);
            };

            tagEnabled.addEventListener('change', toggleTagFields);
            toggleTagFields();
        }

        const createTaskModal = document.getElementById('createTaskModal');
        const statusSelect = document.getElementById('status');

        if (createTaskModal && statusSelect) {
            createTaskModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) {
                    return;
                }

                const defaultStatus = trigger.getAttribute('data-default-status');
                if (defaultStatus) {
                    statusSelect.value = defaultStatus;
                }
            });
        }

        const flashToast = document.querySelector('[data-flash-toast]');

        if (flashToast) {
            const closeToast = () => {
                flashToast.classList.add('is-hiding');
                window.setTimeout(() => flashToast.parentElement?.remove(), 350);
            };

            const closeButton = flashToast.querySelector('[data-flash-close]');
            if (closeButton) {
                closeButton.addEventListener('click', closeToast);
            }

            window.setTimeout(closeToast, 3500);
        }
    });
</script>
<footer class="text-center py-4 text-muted-app">
    © <?php echo date('Y'); ?> Kanbanio
</footer>
</body>

</html>
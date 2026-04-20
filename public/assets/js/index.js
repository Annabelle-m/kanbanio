document.addEventListener('DOMContentLoaded', function () {
    const autoOpenModal = document.querySelector('[data-auto-open="true"]');

    if (autoOpenModal) {
        const modal = new bootstrap.Modal(autoOpenModal);
        modal.show();
    }

    const flashToast = document.querySelector('[data-flash-toast]');

    if (flashToast) {
        const closeToast = function () {
            flashToast.classList.add('is-hiding');

            window.setTimeout(function () {
                if (flashToast.parentElement) {
                    flashToast.parentElement.remove();
                }
            }, 350);
        };

        const closeButton = flashToast.querySelector('[data-flash-close]');

        if (closeButton) {
            closeButton.addEventListener('click', closeToast);
        }

        window.setTimeout(closeToast, 3500);
    }
});

/**
 * showConfirmDialog (lib.confirm-modal-dialog)
 * @param {*} message 
 * @returns 
 */
function showConfirmDialog(message = "Are you sure ?") {
    return new Promise((resolve) => {
        const modalEl = document.getElementById('confirmModalDialog');
        modalEl.querySelector('.modal-body').textContent = message;

        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        const okBtn = document.getElementById('confirmOkBtn');

        const cleanup = () => {
            okBtn.removeEventListener('click', onConfirm);
            modalEl.removeEventListener('hidden.bs.modal', onCancel);
        };

        const onConfirm = () => {
            cleanup();
            modal.hide();
            resolve(true);
        };

        const onCancel = () => {
            cleanup();
            resolve(false);
        };

        okBtn.addEventListener('click', onConfirm);
        modalEl.addEventListener('hidden.bs.modal', onCancel);
    });
}

/**
 * task_video_reminder
 * @param {*} reminderInterval 
 * @param {*} alertMessage 
 */
function task_video_reminder(reminderInterval, alertMessage) {
    if (reminderInterval) {
        const video = document.getElementById('task-video');

        if (video) {
            reminderInterval = parseInt(reminderInterval) * 6;

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    inactiveTimer = setTimeout(async () => {
                        video.pause();
                        const confirmed = await showConfirmDialog(alertMessage);
                        if (confirmed) {
                            video.play();
                        } else {
                            let lastCurrentTime = Math.floor(video.currentTime - reminderInterval);
                            let currentTime = lastCurrentTime > 0 ? lastCurrentTime : 0;
                            video.currentTime = currentTime;
                            video.play();
                        }
                    }, reminderInterval * 1000);
                } else {
                    clearTimeout(inactiveTimer);
                }
            });
        }
    }
}

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[data-bs-toggle-tooltip]").forEach(function (el) {
        new bootstrap.Tooltip(el, {
            title: el.getAttribute("data-bs-toggle-tooltip")
        });
    });
});


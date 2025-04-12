
/**
 * task_video_reminder
 */
function task_video_reminder(reminderInterval, alertMessage) {
    if (reminderInterval) {
        const video = document.getElementById('task-video');

        if (video) {
            reminderInterval = parseInt(reminderInterval) * 60;

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    inactiveTimer = setTimeout(() => {
                        video.pause();
                        if (confirm(alertMessage)) {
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

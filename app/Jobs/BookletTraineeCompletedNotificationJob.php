<?php

namespace App\Jobs;

use App\Mail\BookletTraineeCompletedEmail;
use App\Models\UserTraining;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class BookletTraineeCompletedNotificationJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public UserTraining $userTraining;

    public function __construct(UserTraining $userTraining)
    {
        $this->userTraining = $userTraining;
    }

    public function handle(): void
    {
        if (!$this->canSendMail('BookletTraineeCompletedNotificationJob')) {
            return;
        }

        $userTraining = $this->userTraining->load(['training', 'user.company', 'instructors.user.company']);

        foreach ($userTraining->instructors as $instructor) {
            $instructorUser = $instructor->user;
            if (!$instructorUser) {
                continue;
            }

            $recipients = array_filter(array_unique([$instructorUser->email, $instructorUser->email2]));
            if (empty($recipients)) {
                continue;
            }

            try {
                Mail::to($recipients)->send(new BookletTraineeCompletedEmail(
                    $instructorUser,
                    $userTraining->training,
                    $userTraining->user
                ));
            } catch (\Exception $e) {
                $this->handleMailException($e, 'BookletTraineeCompletedNotificationJob - instructor: ' . $instructorUser->id);
            }
        }
    }
}

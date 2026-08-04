<?php

namespace App\Jobs;

use App\Mail\BookletInstructorCompletedEmail;
use App\Models\UserTraining;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class BookletInstructorCompletedNotificationJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public UserTraining $userTraining;

    public function __construct(UserTraining $userTraining)
    {
        $this->userTraining = $userTraining;
    }

    public function handle(): void
    {
        if (!$this->canSendMail('BookletInstructorCompletedNotificationJob')) {
            return;
        }

        $userTraining = $this->userTraining->load(['training', 'user.company', 'supervisors.user.company']);

        foreach ($userTraining->supervisors as $supervisor) {
            $supervisorUser = $supervisor->user;
            if (!$supervisorUser) {
                continue;
            }

            $recipients = array_filter(array_unique([$supervisorUser->email, $supervisorUser->email2]));
            if (empty($recipients)) {
                continue;
            }

            try {
                Mail::to($recipients)->send(new BookletInstructorCompletedEmail(
                    $supervisorUser,
                    $userTraining->training,
                    $userTraining->user
                ));
            } catch (\Exception $e) {
                $this->handleMailException($e, 'BookletInstructorCompletedNotificationJob - supervisor: ' . $supervisorUser->id);
            }
        }
    }
}

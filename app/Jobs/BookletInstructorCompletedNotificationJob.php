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

        $userTraining = $this->userTraining->load(['training', 'supervisors.user.company']);

        foreach ($userTraining->supervisors as $supervisor) {
            $supervisorUser = $supervisor->user;
            if (!$supervisorUser) {
                continue;
            }

            $email = $supervisorUser->email ?: $supervisorUser->email2;
            if (!$email) {
                continue;
            }

            $mailBuilder = Mail::to($email);
            if ($supervisorUser->email2 && $email !== $supervisorUser->email2) {
                $mailBuilder->cc($supervisorUser->email2);
            }

            try {
                $mailBuilder->send(new BookletInstructorCompletedEmail(
                    $supervisorUser,
                    $userTraining->training
                ));
            } catch (\Exception $e) {
                $this->handleMailException($e, 'BookletInstructorCompletedNotificationJob - supervisor: ' . $supervisorUser->id);
            }
        }
    }
}

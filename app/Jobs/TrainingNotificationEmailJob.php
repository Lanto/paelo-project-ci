<?php

namespace App\Jobs;

use App\Mail\NotificationCompletedEmail;
use App\Mail\NotificationDocumentAttachedEmail;
use App\Mail\TrainingNotificationEmail;
use App\Models\Notification;
use App\Models\User;
use App\Models\Training;
use App\Models\UserTraining;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class TrainingNotificationEmailJob implements ShouldQueue
{
    use Queueable;

    public $notification;
    public $userTraining;
    public $notify_on;
    public $data;

    /**
     * Create a new job instance.
     */
    public function __construct(Notification $notification, UserTraining $userTraining, $notify_on, $data = null)
    {
        $this->notification = $notification;
        $this->userTraining = $userTraining;
        $this->notify_on = $notify_on;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // send the notification
        $this->sendEmail($this->userTraining, $this->notify_on, $this->data);
    }

    private function sendEmail(UserTraining $userTraining, $notify_on, $data = null)
    {
        $user = $this->notification->user;
        $training = $userTraining->training;
        $email = $user->email ? $user->email : $user->email2;
        $mailBuilder = Mail::to($email);

        if($mailBuilder != null && !is_null($user->email2) && $email != $user->email2) {
            $mailBuilder->cc($user->email2);
        }

        if($mailBuilder != null) {

            switch ($notify_on) {
                case Notification::NOTIFY_ON_COMPLETED:
                    $mailBuilder->send(new NotificationCompletedEmail($user, $training, $userTraining->user, $data));
                    break;
                case Notification::NOTIFY_ON_DOCUMENT_ATTACHED:
                    $data['documents'] = unserialize($userTraining->documents);
                    $data['userTraining'] = $userTraining;
                    $mailBuilder->send(new NotificationDocumentAttachedEmail($user, $training, $userTraining->user, $data));
                    break;
                default:
                    break;
            }
        }
    }
}

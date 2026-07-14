<?php

namespace App\Jobs;

use App\Helper\MailHelper;
use App\Mail\FriendlyReminderToCompleteMail;
use App\Models\User;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class FriendlyReminderToCompleteMailJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public $user_id;

    public ?string $managerMessage;

    /**
     * Create a new job instance.
     */
    public function __construct($user_id, ?string $managerMessage = null)
    {
        $this->user_id = $user_id;
        $this->managerMessage = $managerMessage;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = User::find($this->user_id);

        if (!$user || !$this->canSendMail('FriendlyReminderToCompleteMailJob - user: ' . ($user->email ?? $user->id))) {
            return;
        }

        $recipients = MailHelper::resolveUserRecipients($user);
        $email = $recipients['to'];

        if (is_null($email) || $email === '') {
            return;
        }

        $mailBuilder = Mail::to($email);
        if ($recipients['cc']) {
            $mailBuilder->cc($recipients['cc']);
        }

        try {
            $mailBuilder->send(new FriendlyReminderToCompleteMail($user, $this->managerMessage, $recipients['cc']));
        } catch (\Exception $e) {
            $this->handleMailException($e, 'FriendlyReminderToCompleteMailJob - user: ' . $email);
        }
    }
}

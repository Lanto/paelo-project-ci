<?php

namespace App\Jobs;

use App\Mail\FriendlyReminderToCompleteMail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class FriendlyReminderToCompleteMailJob implements ShouldQueue
{
    use Queueable;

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
        
        $mailBuilder = null;
        $email = $user->email ? $user->email : $user->email2;
        
        if(!is_null($email) && $email != '') {
            $mailBuilder = Mail::to($email);
        }

        if($mailBuilder != null && !is_null($user->email2) && $email != $user->email2) {
            $mailBuilder->cc($user->email2);
        }

        if($mailBuilder != null) {
            $mailBuilder->send(new FriendlyReminderToCompleteMail($user, $this->managerMessage));
        }
    }
}

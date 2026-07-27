<?php

namespace App\Jobs;

use App\Mail\AssignTrainingEmail;
use App\Mail\PresentielTrainingEmail;
use App\Mail\ReAssignTrainingEmail;
use App\Models\User;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class TrainingEmailPresentielJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public $trainee_id;
    public $data;

    /**
     * Create a new job instance.
     */
    public function __construct($trainee_id, $data = null)
    {
        $this->trainee_id = $trainee_id;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = User::find($this->trainee_id);
        if (!$user || $user->isInactive()) {
            return;
        }

        if (!$this->canSendMail('TrainingEmailPresentielJob - user: ' . ($user->email ?? $user->id))) {
            return;
        }

        $email = $user->email ? $user->email : $user->email2;
        
        // Envoyer aux deux adresses email
        $recipients = array_filter([$user->email, $user->email2]);
        $recipients = array_unique($recipients);
        $mailBuilder = null;

        if(!empty($recipients)){
            $mailBuilder = Mail::to($recipients);
        }

        if($mailBuilder != null) {
            try {
                $mailBuilder->send(new PresentielTrainingEmail($user, $this->data));
            } catch (\Exception $e) {
                $this->handleMailException($e, 'TrainingEmailPresentielJob - user: ' . ($user->email ?? $user->id));
            }
        }
    }
}

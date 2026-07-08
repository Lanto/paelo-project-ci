<?php

namespace App\Jobs;

use App\Models\User;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\AssignGroupTrainingEmail;


class GroupTrainingEmailJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public $type;
    public $user;
    public $training_type;


    /**
     * Create a new job instance.
     */
    public function __construct($type, User $user, $training_type)
    {
        $this->type = $type;
        $this->user = $user;
        $this->training_type = $training_type;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Recharger le statut depuis la base (le user sérialisé dans la file peut être périmé)
        $this->user = User::find($this->user->id) ?? $this->user;
        if ($this->user->isInactive()) {
            return;
        }

        if (!$this->canSendMail('GroupTrainingEmailJob - user: ' . $this->user->email)) {
            return;
        }

        $email = $this->user->email ? $this->user->email : $this->user->email2;

        $mailBuilder = null;

        if(!is_null($email) && $email != ''){
            $mailBuilder = Mail::to($email);
        }

        if($mailBuilder != null && !is_null($this->user->email2) && $email != $this->user->email2) {
            $mailBuilder->cc($this->user->email2);
        }

        if($mailBuilder != null) {
            try {
                $mailBuilder->send(new AssignGroupTrainingEmail($this->user, $this->training_type));
            } catch (\Exception $e) {
                $this->handleMailException($e, 'GroupTrainingEmailJob - user: ' . $email);
            }
        }
    }
}

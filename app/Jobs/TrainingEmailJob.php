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

class TrainingEmailJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public $type;
    public $user;
    public $trainings;
    public $data;

    /**
     * Create a new job instance.
     */
    public function __construct($type, User $user, $trainings, $data = null)
    {
        $this->type = $type;
        $this->user = $user;
        $this->trainings = $trainings;
        $this->data = $data;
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

        if (!$this->canSendMail('TrainingEmailJob - type: ' . $this->type . ' - user: ' . $this->user->email)) {
            return;
        }

        $email = $this->user->email ? $this->user->email : $this->user->email2;
        $mailBuilder = null;

        if($email){
            $mailBuilder = Mail::to($email);
        }

        if($mailBuilder != null && !is_null($this->user->email2) && $email != $this->user->email2) {
            $mailBuilder->cc($this->user->email2);
        }

        if($mailBuilder != null) {
            try {
                if($this->type == 'new_training'){
                    $mailBuilder->send(new AssignTrainingEmail($this->user, $this->trainings));
                }

                if($this->type == 'renewal_training'){
                    $mailBuilder->send(new ReAssignTrainingEmail($this->user, $this->trainings));
                }
                
                if($this->type == 'training_update'){
                    $mailBuilder->send(new ReAssignTrainingEmail($this->user, $this->trainings));
                }
            } catch (\Exception $e) {
                $this->handleMailException($e, 'TrainingEmailJob - type: ' . $this->type . ' - user: ' . $email);
            }
        }
    }
}

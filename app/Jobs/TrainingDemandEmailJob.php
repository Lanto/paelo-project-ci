<?php

namespace App\Jobs;

use App\Mail\AssignationFormationLMSUnique;
use App\Mail\AssignTrainingEmail;
use App\Mail\TrainingDemandEmail;
use App\Models\TrainingDemand;
use App\Models\User;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class TrainingDemandEmailJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public $user_ids;
    public $training_demand;
    /**
     * Create a new job instance.
     */
    public function __construct($user_ids, TrainingDemand $training_demand)
    {
        $this->user_ids = $user_ids;
        $this->training_demand = $training_demand;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!$this->canSendMail('TrainingDemandEmailJob - demand: ' . $this->training_demand->id)) {
            return;
        }

        foreach($this->user_ids as $user_id)
        {
            $user = User::find($user_id);

            if($user instanceof User)
            {
                $this->sendEmail($user);
            }
        }
        
    }

    private function sendEmail(User $user)
    {
        // Envoyer aux deux adresses email
        $recipients = array_filter([$user->email, $user->email2]);
        $recipients = array_unique($recipients);
        if (empty($recipients)) return;
        
        $mailBuilder = Mail::to($recipients);

        if($mailBuilder != null) {
            try {
                $mailBuilder->send(new TrainingDemandEmail($user, $this->training_demand));
            } catch (\Exception $e) {
                $this->handleMailException($e, 'TrainingDemandEmailJob - user: ' . ($user->email ?? $user->id));
            }
        } 
    }
}

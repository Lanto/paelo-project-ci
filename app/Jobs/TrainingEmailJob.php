<?php

namespace App\Jobs;

use App\Mail\AssignationFormationLMSUnique;
use App\Mail\AssignTrainingEmail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class TrainingEmailJob implements ShouldQueue
{
    use Queueable;

    public $type;
    public $user;
    public $trainings;
    /**
     * Create a new job instance.
     */
    public function __construct($type, User $user, $trainings)
    {
        $this->type = $type;
        $this->user = $user;
        $this->trainings = $trainings;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $email = $this->user->email ? $this->user->email : $this->user->email2;
        if($this->type == 'new_training'){
            Mail::to($email)->send(new AssignTrainingEmail($this->user, $this->trainings));
        }
    }
}

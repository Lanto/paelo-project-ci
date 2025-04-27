<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\AssignGroupTrainingEmail;


class GroupTrainingEmailJob implements ShouldQueue
{
    use Queueable;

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
        $email = $this->user->email ? $this->user->email : $this->user->email2;
        if($this->type == 'new_training'){
            Mail::to($email)->send(new AssignGroupTrainingEmail($this->user, $this->training_type));
        }
    }
}

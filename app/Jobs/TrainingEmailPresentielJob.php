<?php

namespace App\Jobs;

use App\Mail\AssignTrainingEmail;
use App\Mail\PresentielTrainingEmail;
use App\Mail\ReAssignTrainingEmail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class TrainingEmailPresentielJob implements ShouldQueue
{
    use Queueable;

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
        
        $email = $user->email ? $user->email : $user->email2;
        $mailBuilder = null;

        if($email){
            $mailBuilder = Mail::to($email);
        }
        $email = $user->email ? $user->email : $user->email2;
        $mailBuilder = null;

        if($email){
            $mailBuilder = Mail::to($email);
        }

        if($mailBuilder != null && !is_null($user->email2) && $email != $user->email2) {
            $mailBuilder->cc($user->email2);
        }

        if($mailBuilder != null) {
            $mailBuilder->send(new PresentielTrainingEmail($user, $this->data));   
        }
    }
}

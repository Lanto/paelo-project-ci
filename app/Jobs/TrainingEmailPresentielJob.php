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

    public $trainees;
    public $training;
    public $data;

    /**
     * Create a new job instance.
     */
    public function __construct($trainees, $training, $data = null)
    {
        $this->trainees = $trainees;
        $this->training = $training;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->trainees as $user_id) {
            $user = User::find($user_id);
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
                $mailBuilder->send(new PresentielTrainingEmail($user, $this->training, $this->data));   
            }
        }
    }
}

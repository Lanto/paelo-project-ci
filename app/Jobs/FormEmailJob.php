<?php

namespace App\Jobs;

use App\Mail\AssignFormEmail;
use App\Models\Form;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class FormEmailJob implements ShouldQueue
{
    use Queueable;

    public User $user;
    public Form $form;

    public function __construct(User $user, Form $form)
    {
        $this->user = $user;
        $this->form = $form;
    }

    public function handle(): void
    {
        // Recharger le statut depuis la base pour bloquer les profils inactifs.
        $this->user = User::find($this->user->id) ?? $this->user;
        if ($this->user->isInactive()) {
            return;
        }

        $email = $this->user->email ?: $this->user->email2;
        if (!$email) {
            return;
        }

        $mailBuilder = Mail::to($email);

        if (!is_null($this->user->email2) && $email !== $this->user->email2) {
            $mailBuilder->cc($this->user->email2);
        }

        $mailBuilder->send(new AssignFormEmail($this->user, $this->form));
    }
}

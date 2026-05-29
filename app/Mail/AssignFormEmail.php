<?php

namespace App\Mail;

use App\Models\Form;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AssignFormEmail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public Form $trainings;

    public function __construct(User $user, Form $form)
    {
        $this->user = $user;
        $this->trainings = $form;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Nouveau formulaire / New form',
            from: new Address('support@paelo.ca', 'LMS Formation'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.users_assign_form',
            with: [
                'user' => $this->user,
                'trainings' => $this->trainings,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

<?php

namespace App\Mail;

use App\Models\Training;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookletAttestorCompletedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $attestor;
    public $training;
    public $trainee;

    public function __construct(User $attestor, Training $training, User $trainee)
    {
        $this->attestor = $attestor;
        $this->training = $training;
        $this->trainee = $trainee;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Carnet d\'apprentissage complété / Completed Apprentice Booklet',
            from: new Address('support@paelo.ca', 'LMS Formation'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notification_booklet_attestor_completed',
            with: [
                'user' => $this->attestor,
                'training' => $this->training,
                'trainee' => $this->trainee,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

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

class BookletInstructorCompletedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $supervisor;
    public $training;
    public $trainee;

    public function __construct(User $supervisor, Training $training, User $trainee)
    {
        $this->supervisor = $supervisor;
        $this->training = $training;
        $this->trainee = $trainee;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Carnet complété par l\'instructeur / Apprentice Booklet completed by the instructor',
            from: new Address('support@paelo.ca', 'LMS Formation'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notification_booklet_instructor_completed',
            with: [
                'user' => $this->supervisor,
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

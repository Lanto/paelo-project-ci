<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PresentielTrainingEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $trainings;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $trainings, $data)
    {
        $this->user = $user;
        $this->trainings = $trainings;
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Nouvelle formation présentielle / New presential training',
            from: new Address('support@paelo.ca', "LMS Formation"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $this->data['user'] = $this->user;
        $this->data['trainings'] = $this->trainings;
        $data = $this->data;
        return new Content(
            view: 'emails.users_presentiel_training',
            with: $this->data
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

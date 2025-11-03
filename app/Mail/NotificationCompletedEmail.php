<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Training;
use App\Models\UserTraining;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class NotificationCompletedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $training;
    public $userTraining;
    public $attachments;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Training $training, $attachments = [], $data = null)
    {
        $this->user = $user;
        $this->training = $training;
        $this->attachments = $attachments;
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Formation complétée / Completed training',
            from: new Address('support@paelo.ca', "LMS Formation"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notification_completed_training',
            with: [
                'user' => $this->user,
                'training' => $this->training,
                'data' => $this->data,
            ],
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

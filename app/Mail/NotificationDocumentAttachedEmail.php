<?php

namespace App\Mail;

use App\Models\Training;
use App\Models\UserTraining;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class NotificationDocumentAttachedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $training;
    public $userAssigned;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Training $training, User $userAssigned, $data = null)
    {
        $this->user = $user;
        $this->training = $training;
        $this->userAssigned = $userAssigned;
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Document joint à la formation / Document attached to the training',
            from: new Address('support@paelo.ca', "LMS Formation"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notification_document_attached',
            with: [
                'user' => $this->user,
                'userAssigned' => $this->userAssigned,
                'training' => $this->training,
                'documents' => $this->data['documents'],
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

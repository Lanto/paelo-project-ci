<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FriendlyReminderToCompleteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public ?string $managerMessage;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, ?string $managerMessage = null)
    {
        $this->user = $user;
        $trimmed = $managerMessage !== null ? trim($managerMessage) : '';
        $this->managerMessage = $trimmed !== '' ? $trimmed : null;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Rappel de formation / Training reminder',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.users_friendly_reminder_to_complete',
            with: [
                'user' => $this->user,
                'managerMessage' => $this->managerMessage,
            ]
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

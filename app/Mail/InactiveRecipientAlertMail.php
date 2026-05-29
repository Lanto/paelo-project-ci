<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InactiveRecipientAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $recipient;
    public string $context;
    public string $errorMessage;

    /**
     * Create a new message instance.
     */
    public function __construct(string $recipient, string $errorMessage, string $context = '')
    {
        $this->recipient = $recipient;
        $this->context = $context;
        $this->errorMessage = $errorMessage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[ALERTE] Adresse courriel inactive - ' . $this->recipient,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.inactive-recipient-alert',
        );
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PostmarkOutboundAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $context;

    /**
     * Create a new message instance.
     */
    public function __construct(string $context = '')
    {
        $this->context = $context;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[ALERTE] Service Postmark Outbound en panne - ' . config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.postmark-outbound-alert',
        );
    }
}

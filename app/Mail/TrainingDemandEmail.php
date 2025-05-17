<?php

namespace App\Mail;

use App\Models\TrainingDemand;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrainingDemandEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $training_demand;
    /**
     * Create a new message instance.
     */
    public function __construct(User $user, TrainingDemand $training_demand)
    {
        $this->user = $user;
        $this->training_demand = $training_demand;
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
        return new Content(
            view: 'emails.training_demand',
            with: [
                'user' => $this->user,
                'training_demand' => $this->training_demand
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

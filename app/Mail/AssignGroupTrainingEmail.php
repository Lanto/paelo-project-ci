<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AssignGroupTrainingEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $training_type;
    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $training_type)
    {
        $this->user = $user;
        $this->training_type = $training_type;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = 'PAELO - Nouveau groupe de formation / New group training';  
        switch($this->training_type) {
            case 'training_group':
                $subject = 'PAELO - Nouveau groupe de formation / New group training';
                break;
            case 'job_itinerary':
                $subject = 'PAELO - Nouveau parcours de formation / New job itinerary';
                break;
            case 'department':
                $subject = 'PAELO - Nouveau département de formation / New department training';
                break;
        }

        return new Envelope(
            subject: $subject,
            from: new Address('support@paelo.ca', "LMS Formation"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.users_assign_group_training',
            with: [
                'user' => $this->user,
                'training_type' => $this->training_type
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

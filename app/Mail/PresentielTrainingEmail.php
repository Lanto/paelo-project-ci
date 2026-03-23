<?php

namespace App\Mail;

use App\Http\Controllers\AppController;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PresentielTrainingEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $data)
    {
        $this->user = $user;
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
        $title = $this->data['training_name'];
        $start_date = $this->data['start_date'] . ' ' . $this->data['time_start'] . ':00';
        $end_date = $this->data['end_date'] . ' ' . $this->data['time_stop'] . ':00';
        $description = $this->data['comments'] ?? '';
        $location = $this->data['training_location_name'];

        $ics_content = AppController::generate_ics($title, $start_date, $end_date, $description, $location);

        return [
            Attachment::fromData(fn () => $ics_content, 'event.ics')
                ->withMime('text/calendar; charset=UTF-8; method=REQUEST'),
        ];
    }
}

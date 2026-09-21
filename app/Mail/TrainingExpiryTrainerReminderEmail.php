<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class TrainingExpiryTrainerReminderEmail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public Collection $items;
    public string $horizon;

    public function __construct(User $user, Collection $items, string $horizon)
    {
        $this->user = $user;
        $this->items = $items;
        $this->horizon = $horizon === 'day' ? 'day' : 'month';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->horizon === 'day'
                ? 'PAELO - Formations expirant demain / Trainings expiring tomorrow'
                : 'PAELO - Formations expirant dans 1 mois / Trainings expiring in 1 month',
            from: new Address('support@paelo.ca', 'LMS Formation'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trainers_expiry_reminder',
            with: [
                'user' => $this->user,
                'items' => $this->items,
                'horizon' => $this->horizon,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

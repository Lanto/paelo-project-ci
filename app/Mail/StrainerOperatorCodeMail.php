<?php

namespace App\Mail;

use App\Models\StrainerOperator;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email d'envoi d'un code temporaire à un opérateur Strainer.
 *
 * Utilisé aussi bien à la création d'un opérateur qu'à la réinitialisation.
 * Le code est transmis en clair UNIQUEMENT dans l'email au destinataire,
 * jamais stocké ni loggé en clair côté application.
 */
class StrainerOperatorCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public StrainerOperator $operator;
    public string $temporaryCode;
    public int $validityHours;

    /**
     * @param  bool  $isReset  true si c'est une réinitialisation, false si création
     */
    public function __construct(
        StrainerOperator $operator,
        string $temporaryCode,
        int $validityHours = 24,
        public bool $isReset = false
    ) {
        $this->operator = $operator;
        $this->temporaryCode = $temporaryCode;
        $this->validityHours = $validityHours;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Code d\'accès opérateur Strainer / Strainer operator access code',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.strainer_operator_code',
            with: [
                'operator' => $this->operator,
                'temporaryCode' => $this->temporaryCode,
                'validityHours' => $this->validityHours,
                'isReset' => $this->isReset,
            ],
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

<?php

namespace App\Mail;

use App\Models\CompetencyCard;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CompetencyCardApprovalRequest extends Mailable
{
    use Queueable, SerializesModels;

    public CompetencyCard $competencyCard;
    public User $approver;
    public User $requester;

    public function __construct(CompetencyCard $competencyCard, User $approver, User $requester)
    {
        $this->competencyCard = $competencyCard;
        $this->approver = $approver;
        $this->requester = $requester;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Demande d'approbation - Carte de competence / Approval Request - Competency Card",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.competency_card_approval_request',
            with: [
                'competencyCard' => $this->competencyCard,
                'approver' => $this->approver,
                'requester' => $this->requester,
                'user' => $this->approver,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

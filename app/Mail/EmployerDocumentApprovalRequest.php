<?php

namespace App\Mail;

use App\Models\EmployerDocument;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployerDocumentApprovalRequest extends Mailable
{
    use Queueable, SerializesModels;

    public EmployerDocument $document;
    public User $approver;

    public function __construct(EmployerDocument $document, User $approver)
    {
        $this->document = $document;
        $this->approver = $approver;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('employer_documents.approval_request_subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.employer_document_approval_request',
            with: [
                'document' => $this->document,
                'approver' => $this->approver,
                'user' => $this->approver,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

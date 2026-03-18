<?php

namespace App\Mail;

use App\Models\Notification;
use App\Models\User;
use App\Models\Training;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class NotificationCompletedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $training;
    public $userAssigned;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Training $training, User $userAssigned, $data = null)
    {
        $this->user = $user;
        $this->training = $training;
        $this->userAssigned = $userAssigned;
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - Formation complétée / Completed training',
            from: new Address('support@paelo.ca', "LMS Formation"),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notification_completed_training',
            with: [
                'user' => $this->user,
                'userAssigned' => $this->userAssigned,
                'training' => $this->training,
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
        $attachments = [];
        $config = (int) ($this->data['attachments_config'] ?? Notification::ATTACHMENTS_NONE);

        // Joindre les documents seulement si "Documents" (4) est choisi — pas d'attestation dans ce cas
        if ($config === Notification::ATTACHMENTS_DOCUMENTS) {
            $documentsTraining = $this->data['documents_training'] ?? [];
            $documentsUserTraining = $this->data['documents_user_training'] ?? [];
            if (is_array($documentsTraining)) {
                foreach ($documentsTraining as $fileName => $filePath) {
                    if ($filePath && Storage::exists($filePath)) {
                        $attachments[] = Attachment::fromPath(Storage::path($filePath))
                            ->as($fileName);
                    }
                }
            }
            if (is_array($documentsUserTraining)) {
                foreach ($documentsUserTraining as $fileName => $filePath) {
                    if ($filePath && Storage::exists($filePath)) {
                        $attachments[] = Attachment::fromPath(Storage::path($filePath))
                            ->as($fileName);
                    }
                }
            }
        }

        // Joindre l'attestation seulement si "Attestation" (1) ou "Attestation + Réponses" (2) — pas de documents
        if ($config === Notification::ATTACHMENTS_ATTESTATION || $config === Notification::ATTACHMENTS_ATTESTATION_AND_ANSWERS) {
            $attestationFile = $this->data['attestation_file'] ?? null;
            if ($attestationFile && Storage::exists($attestationFile)) {
                $attachments[] = Attachment::fromPath(Storage::path($attestationFile))
                    ->as('Attestation - ' . ($this->userAssigned->fname ?? '') . ' ' . ($this->userAssigned->lname ?? '') . '.pdf');
            }
        }

        // Joindre la feuille d'examen (réponses) seulement si "Attestation + Réponses" (2)
        if ($config === Notification::ATTACHMENTS_ATTESTATION_AND_ANSWERS) {
            $examSheetFile = $this->data['exam_sheet_file'] ?? null;
            if ($examSheetFile && Storage::exists($examSheetFile)) {
                $attachments[] = Attachment::fromPath(Storage::path($examSheetFile))
                    ->as('Feuille d\'examen - ' . ($this->userAssigned->fname ?? '') . ' ' . ($this->userAssigned->lname ?? '') . '.pdf');
            }
        }

        return $attachments;
    }
}

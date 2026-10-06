<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email d'un rapport de formation programmé (récurrent).
 *
 * Les pièces jointes (PDF/CSV/Excel) sont fournies sous forme de données
 * binaires pré-générées pour éviter de recalculer le rapport ici.
 */
class ScheduledReportEmail extends Mailable
{
    use Queueable, SerializesModels;

    public string $reportName;
    public string $companyName;
    public array $period;
    public array $kpis;

    /**
     * @param array<int, array{content:string, name:string}> $files
     */
    public array $files;

    public function __construct(string $reportName, string $companyName, array $period, array $kpis, array $files)
    {
        $this->reportName = $reportName;
        $this->companyName = $companyName;
        $this->period = $period;
        $this->kpis = $kpis;
        $this->files = $files;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'PAELO - ' . $this->reportName . ' (' . ($this->period['from'] ?? '') . ' → ' . ($this->period['to'] ?? '') . ')',
            from: new Address('support@paelo.ca', 'PAELO'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.scheduled_report',
            with: [
                'reportName' => $this->reportName,
                'companyName' => $this->companyName,
                'period' => $this->period,
                'kpis' => $this->kpis,
            ],
        );
    }

    public function attachments(): array
    {
        $attachments = [];
        foreach ($this->files as $file) {
            $attachments[] = Attachment::fromData(fn() => $file['content'], $file['name']);
        }
        return $attachments;
    }
}

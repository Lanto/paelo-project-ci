<?php

namespace App\Mail;

use App\Models\User;
use App\Models\UserTraining;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ApsmTrainingEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $training;
    public $score;
    public $userTraining;
    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $training, $score = null, UserTraining $userTraining = null)
    {
        $this->user = $user;
        $this->training = $training;
        $this->score = $score;
        $this->userTraining = $userTraining;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Déterminer le sujet selon le préfixe de la formation
        if ($this->training->prefix === 'APSM-FI-25') {
            $subject = 'PAELO - Formation TMD Malala réussie / TMD Malala Training Completed';
        } elseif (str_starts_with($this->training->prefix, 'APSM-F')) {
            $subject = 'PAELO - Formation APSM-F réussie / APSM-F Training Completed';
        } else {
            $subject = 'PAELO - Formation réussie / Training Completed';
        }

        // Récupérer les responsables en copie selon la compagnie
        $ccAddresses = $this->getCompanyResponsibles();

        return new Envelope(
            subject: $subject,
            from: new Address('support@paelo.ca', "LMS Formation"),
            cc: $ccAddresses,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Déterminer quelle vue utiliser selon le préfixe de la formation
        if ($this->training->prefix === 'APSM-FI-25') {
            $view = 'emails.apsm_tmd_training';
        } elseif (str_starts_with($this->training->prefix, 'APSM-F')) {
            $view = 'emails.apsm_training';
        } else {
            $view = 'emails.apsm_training'; // Vue par défaut
        }

        return new Content(
            view: $view,
            with: [
                'user' => $this->user,
                'training' => $this->training,
                'score' => $this->score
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
        
        // Générer et attacher le certificat si nous avons un UserTraining
        if ($this->userTraining) {
            try {
                $certificate = $this->generateCertificate();
                if ($certificate) {
                    $attachments[] = Attachment::fromData(
                        fn() => $certificate,
                        $this->getCertificateFileName()
                    );
                }
            } catch (\Exception $e) {
                // Log l'erreur mais ne pas faire échouer l'email
                \Log::error('Erreur lors de la génération du certificat pour l\'email: ' . $e->getMessage());
            }
        }
        
        return $attachments;
    }
    
    /**
     * Génère le certificat PDF
     */
    private function generateCertificate()
    {
        if (!$this->userTraining) {
            return null;
        }
        
        try {
            // Récupérer les données nécessaires pour le certificat
            $data = [
                'user_training' => $this->userTraining,
                'training' => $this->training,
                'user' => $this->user,
                'company' => $this->userTraining->company ?? null,
                'title' => 'Attestation de formation',
                'background_image_base64' => $this->getBackgroundImageBase64(),
            ];
            
            // Déterminer quelle vue utiliser selon le préfixe de la formation
            $view_name = 'pdf.user-training-attestation';
            
            if ($this->training->prefix === 'APSM-FI-25') {
                $view_name = 'pdf.user-training-attestation-apsm-tmd'; // Vue spéciale pour TMD Malala
            } elseif (str_starts_with($this->training->prefix, 'APSM-F')) {
                $view_name = 'pdf.user-training-attestation-apsm'; // Vue pour autres formations APSM-F
            }
            
            // Générer le PDF
            $pdf = Pdf::loadView($view_name, $data);
            $pdf->setPaper('letter', 'landscape');
            
            return $pdf->output();
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la génération du certificat: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Récupère l'image de fond en base64
     */
    private function getBackgroundImageBase64()
    {
        try {
            // Utiliser une image APSM existante comme image de fond
            if ($this->training->prefix === 'APSM-FI-25') {
                $imagePath = public_path('images/APSM_TMD_Competency_Card.jpg');
            } else {
                $imagePath = public_path('images/APSM_TMD_Attestation_3 (1).jpg');
            }
            
            if (file_exists($imagePath)) {
                $imageData = file_get_contents($imagePath);
                return base64_encode($imageData);
            }
            
            // Image par défaut si le fichier n'existe pas
            return '';
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la récupération de l\'image de fond: ' . $e->getMessage());
            return '';
        }
    }
    
    /**
     * Génère le nom du fichier du certificat
     */
    private function getCertificateFileName()
    {
        $user_name = $this->user->fname . '_' . $this->user->lname;
        $training_name = preg_replace('/[^A-Za-z0-9 -]/', '', $this->training->name);
        $date = date('Y-m-d');
        
        return "Certificat_{$user_name}_{$training_name}_{$date}.pdf";
    }
    
    /**
     * Récupère les responsables en copie selon la compagnie de l'utilisateur
     */
    private function getCompanyResponsibles(): array
    {
        $ccAddresses = [];
        
        // Récupérer la compagnie de l'utilisateur
        $company = $this->user->company;
        
        if (!$company) {
            return $ccAddresses;
        }
        
        // Déterminer les responsables selon le nom de la compagnie
        $companyName = strtolower(trim($company->name));
        
        switch ($companyName) {
            case 'Nemaska Lithium':
                $ccAddresses[] = new Address('nathalie.st-louis@nemaskalithium.com', 'Nathalie St-Louis');
                $ccAddresses[] = new Address('alexandra.laplante@nemaskalithium.com', 'Alexandra Laplante');
                break;
                
            case 'Sel Windsor | Mines Seleine':
                $ccAddresses[] = new Address('drenaud@windsorsalt.com', 'D. Renaud');
                break;
                
            case 'Niobec':
                $ccAddresses[] = new Address('michael_huet@niobec.com', 'Michael Huet');
                break;

            case 'DEMO':
                $ccAddresses[] = new Address('mario@paelo.ca', 'Mario Paelo');
                break;
        }
        
        return $ccAddresses;
    }
}

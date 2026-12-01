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

        // Construire la liste des destinataires principaux (to)
        $toAddresses = [];
        
        // Ajouter l'email principal
        if (!empty($this->user->email)) {
            $toAddresses[] = new Address($this->user->email, $this->user->fname . ' ' . $this->user->lname);
        }
        
        // Ajouter l'email secondaire (email2) s'il existe
        if (!empty($this->user->email2)) {
            $toAddresses[] = new Address($this->user->email2, $this->user->fname . ' ' . $this->user->lname);
        }

        // Récupérer les responsables en copie selon la compagnie
        $ccAddresses = $this->getCompanyResponsibles();

        \Log::info('Configuration email APSM', [
            'user_email' => $this->user->email,
            'user_email2' => $this->user->email2,
            'training_name' => $this->training->name,
            'company_name' => $this->user->company?->name,
            'to_count' => count($toAddresses),
            'to_addresses' => array_map(function($addr) {
                return $addr->address;
            }, $toAddresses),
            'cc_count' => count($ccAddresses),
            'cc_addresses' => array_map(function($addr) {
                return $addr->address;
            }, $ccAddresses)
        ]);

        return new Envelope(
            subject: $subject,
            from: new Address('support@paelo.ca', "LMS Formation"),
            to: $toAddresses,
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
                'background_image_path' => $this->getBackgroundImagePath(),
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
     * Récupère le chemin de l'image de fond
     */
    private function getBackgroundImagePath()
    {
        try {
            // Utiliser une image APSM existante comme image de fond
            if ($this->training->prefix === 'APSM-FI-25') {
                $imagePath = public_path('images/APSM_TMD_Competency_Card.jpg');
            } else {
                $imagePath = public_path('images/APSM_TMD_Attestation_3 (1).jpg');
            }
            
            if (file_exists($imagePath)) {
                return $imagePath;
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
            \Log::warning('Aucune compagnie trouvée pour l\'utilisateur', [
                'user_id' => $this->user->id,
                'user_email' => $this->user->email
            ]);
            return $ccAddresses;
        }
        
        // Déterminer les responsables selon le nom de la compagnie (comparaison case-insensitive)
        $companyName = strtolower(trim($company->name));
        
        \Log::info('Recherche responsables CC pour compagnie', [
            'company_id' => $company->id,
            'company_name_original' => $company->name,
            'company_name_lowercase' => $companyName
        ]);
        
        switch ($companyName) {
            case 'nemaska lithium':
                $ccAddresses[] = new Address('formation@nemaskalithium.com', 'Nemaska Lithium');
                \Log::info('Responsables Nemaska Lithium ajoutés en CC');
                break;
                
            case 'sel windsor | mines seleine':
                $ccAddresses[] = new Address('drenaud@windsorsalt.com', 'D. Renaud');
                \Log::info('Responsable Sel Windsor ajouté en CC');
                break;
                
            case 'niobec':
                $ccAddresses[] = new Address('michael_huet@niobec.com', 'Michael Huet');
                \Log::info('Responsable Niobec ajouté en CC');
                break;

            case 'demo':
                $ccAddresses[] = new Address('mario@paelo.ca', 'Mario Paelo');
                \Log::info('Responsable DEMO ajouté en CC');
                break;

            case 'Eldorado Gold Québec':
                $ccAddresses[] = new Address('Stephanie.Bouchard@eldoradogold.com', 'Stephanie Bouchard');
                \Log::info('Responsable Eldorado ajouté en CC');
                break;

            case 'Galaxy Lithium (Canada) Inc. | Rio Tinto':            
                $ccAddresses[] = new Address('marc.rivest@riotinto.com', 'Marc Rivest');
                \Log::info('Responsable Galaxy Lithium ajouté en CC');
                break;

            case 'Nouveau Monde Graphite':
                $ccAddresses[] = new Address('aboffredo@nmg.com', 'A. Boffredo');
                \Log::info('Responsable Nouveau Monde Graphite ajouté en CC');
                break;

            case 'Mine Westwood IAMGOLD':
                $ccAddresses[] = new Address('marilyn_chartier@iamgold.com', 'Marilyn Chartier');
                \Log::info('Responsable Mine Westwood IAMGOLD ajouté en CC');
                break;

            case 'Groupe Minier Windfall':
                $ccAddresses[] = new Address('Marie-Josee.Tremblay@goldfields.com', 'Marie-Josée Tremblay');
                $ccAddresses[] = new Address('formation@goldfields.com', 'Formation Goldfields');
                \Log::info('Responsables Groupe Minier Windfall ajoutés en CC');
                break;
                
            default:
                \Log::info('Aucun responsable CC trouvé pour cette compagnie', [
                    'company_name' => $company->name,
                    'company_name_lowercase' => $companyName
                ]);
                break;
        }
        
        \Log::info('Résultat getCompanyResponsibles', [
            'cc_count' => count($ccAddresses),
            'cc_emails' => array_map(function($addr) {
                return $addr->address;
            }, $ccAddresses)
        ]);
        
        return $ccAddresses;
    }
}

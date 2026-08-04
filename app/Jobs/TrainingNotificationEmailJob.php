<?php

namespace App\Jobs;

use App\Http\Controllers\Controller;
use App\Mail\NotificationCompletedEmail;
use App\Mail\NotificationDocumentAttachedEmail;
use App\Mail\TrainingNotificationEmail;
use App\Models\Notification;
use App\Models\User;
use App\Models\Training;
use App\Models\UserTraining;
use App\Services\AttestationService;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Traits\SafeMailSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class TrainingNotificationEmailJob implements ShouldQueue
{
    use Queueable, SafeMailSender;

    public $notification;
    public $userTraining;
    public $notify_on;
    public $data;

    /**
     * Create a new job instance.
     */
    public function __construct(Notification $notification, UserTraining $userTraining, $notify_on, $data = null)
    {
        $this->notification = $notification;
        $this->userTraining = $userTraining;
        $this->notify_on = $notify_on;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!$this->canSendMail('TrainingNotificationEmailJob - notify_on: ' . $this->notify_on)) {
            return;
        }

        try {
            // send the notification
            $this->sendEmail($this->userTraining, $this->notify_on, $this->data);
        } catch (\Exception $e) {
            $this->handleMailException($e, 'TrainingNotificationEmailJob - notify_on: ' . $this->notify_on);
        }
    }

    private function sendEmail(UserTraining $userTraining, $notify_on, $data = null)
    {
        $user = $this->notification->user;
        $training = $userTraining->training;
        
        // Envoyer aux deux adresses email
        $recipients = array_filter([$user->email, $user->email2]);
        $recipients = array_unique($recipients);
        if (empty($recipients)) return;
        
        $mailBuilder = Mail::to($recipients);

        if($mailBuilder != null) {

            switch ($notify_on) {
                case Notification::NOTIFY_ON_COMPLETED:
                    $data = $data ?? [];
                    // Recharger la notification depuis la BDD pour avoir la valeur à jour de "Pièces jointes"
                    $notification = Notification::find($this->notification->id);
                    $attachmentsConfig = $notification !== null
                        ? (int) $notification->attachments
                        : (int) ($this->notification->attachments ?? Notification::ATTACHMENTS_NONE);

                    // Pièces jointes : documents uniquement si "Documents" (4) est choisi
                    $data['documents_training'] = [];
                    $data['documents_user_training'] = [];
                    if ($attachmentsConfig === Notification::ATTACHMENTS_DOCUMENTS) {
                        $data['documents_training'] = Controller::unserialize_static($training->documents ?? '');
                        $data['documents_user_training'] = Controller::unserialize_static($userTraining->documents ?? '');
                    }

                    // Pièces jointes : attestation uniquement si "Attestation" (1) ou "Attestation + Réponses" (2)
                    $data['attestation_file'] = null;
                    if ($attachmentsConfig === Notification::ATTACHMENTS_ATTESTATION
                        || $attachmentsConfig === Notification::ATTACHMENTS_ATTESTATION_AND_ANSWERS) {
                        try {
                            $attestationPath = $this->generateAttestationPdf($userTraining);
                            if ($attestationPath) {
                                $data['attestation_file'] = $attestationPath;
                            }
                        } catch (\Throwable $e) {
                            \Log::error('Erreur génération attestation PDF pour notification complétée : ' . $e->getMessage(), [
                                'user_training_id' => $userTraining->id ?? null,
                            ]);
                        }
                    }

                    // Pièces jointes : feuille d'examen (réponses) uniquement si "Attestation + Réponses" (2)
                    $data['exam_sheet_file'] = null;
                    if ($attachmentsConfig === Notification::ATTACHMENTS_ATTESTATION_AND_ANSWERS) {
                        try {
                            $examSheetPath = $this->generateExamSheetPdf($userTraining);
                            if ($examSheetPath) {
                                $data['exam_sheet_file'] = $examSheetPath;
                            }
                        } catch (\Throwable $e) {
                            \Log::error('Erreur génération feuille d\'examen PDF pour notification complétée : ' . $e->getMessage(), [
                                'user_training_id' => $userTraining->id ?? null,
                            ]);
                        }
                    }

                    $data['attachments_config'] = $attachmentsConfig;
                    $mailBuilder->send(new NotificationCompletedEmail($user, $training, $userTraining->user, $data));
                    break;
                case Notification::NOTIFY_ON_DOCUMENT_ATTACHED:
                    $data['documents'] = unserialize($userTraining->documents);
                    $data['userTraining'] = $userTraining;
                    $mailBuilder->send(new NotificationDocumentAttachedEmail($user, $training, $userTraining->user, $data));
                    break;
                default:
                    break;
            }
        }
    }

    /**
     * Génère l'attestation (même PDF que /user-training/view-attestation) et la sauvegarde pour la PJ.
     * Retourne le chemin relatif Storage ou null en cas d'erreur.
     */
    private function generateAttestationPdf(UserTraining $userTraining): ?string
    {
        $result = AttestationService::generate($userTraining, $userTraining->company ?? null);
        if (!$result) {
            return null;
        }

        $title = $result['title'];
        $safeTitle = preg_replace('/[^A-Za-z0-9\- ]/', '', $title) ?: 'attestation';
        $relativePath = 'public/attestations/' . $userTraining->id . '-' . time() . '-' . $safeTitle . '.pdf';

        Storage::put($relativePath, $result['pdf']->output());

        return $relativePath;
    }

    /**
     * Génère la feuille d'examen (même PDF que /user-training/view-exam-sheet) et la sauvegarde pour la PJ.
     * Retourne le chemin relatif Storage ou null en cas d'erreur.
     */
    private function generateExamSheetPdf(UserTraining $userTraining): ?string
    {
        $training = $userTraining->training;
        if (!$training) {
            return null;
        }

        $assignedUser = $userTraining->user;
        $title = trim(($assignedUser->fname ?? '') . ' ' . ($assignedUser->lname ?? '') . ' - ' . $training->name);
        $safeTitle = preg_replace('/[^A-Za-z0-9\- ]/', '', $title) ?: 'exam-sheet';

        $pdf = Pdf::loadView('pdf.user-training-exam-sheet', [
            'user_training' => $userTraining,
            'training' => $training,
            'title' => $safeTitle,
        ]);
        $pdf->setPaper('letter', 'landscape');

        $relativePath = 'public/exam-sheets/' . $userTraining->id . '-' . time() . '-' . $safeTitle . '.pdf';
        Storage::put($relativePath, $pdf->output());

        return $relativePath;
    }
}

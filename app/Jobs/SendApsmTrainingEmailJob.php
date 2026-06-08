<?php

namespace App\Jobs;

use App\Mail\ApsmTrainingEmail;
use App\Models\User;
use App\Models\Training;
use App\Models\UserTraining;
use App\Traits\SafeMailSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendApsmTrainingEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, SafeMailSender;

    public $user;
    public $training;
    public $score;
    public $userTraining;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user, Training $training, $score, UserTraining $userTraining)
    {
        $this->user = $user;
        $this->training = $training;
        $this->score = $score;
        $this->userTraining = $userTraining;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!$this->canSendMail('SendApsmTrainingEmailJob - user: ' . $this->user->email . ' - training: ' . $this->training->name)) {
            return;
        }

        try {
            // Construire la liste des destinataires (email et email2)
            $recipients = array_filter([$this->user->email, $this->user->email2]);
            
            // Envoyer l'email de félicitations avec le certificat
            // Les destinataires sont définis dans la méthode envelope() du mailable
            Mail::to($recipients)->send(new ApsmTrainingEmail(
                $this->user, 
                $this->training, 
                $this->score,
                $this->userTraining
            ));
            
            // Log de l'envoi d'email réussi
            Log::info('Email de réussite APSM-F envoyé avec succès à ' . implode(', ', $recipients) . ' pour la formation ' . $this->training->name);
            
        } catch (\Exception $e) {
            // Log de l'erreur d'envoi d'email
            Log::error('Erreur lors de l\'envoi de l\'email de réussite APSM-F: ' . $e->getMessage());
            
            // Gérer l'erreur via le trait SafeMailSender
            $this->handleMailException($e, 'SendApsmTrainingEmailJob - user: ' . $this->user->email);
        }
    }
} 
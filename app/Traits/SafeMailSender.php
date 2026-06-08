<?php

namespace App\Traits;

use App\Services\PostmarkService;
use Illuminate\Support\Facades\Log;

/**
 * Trait pour vérifier le statut de Postmark avant l'envoi de mails.
 * 
 * Utilisation dans un Job :
 *   use SafeMailSender;
 *   
 *   public function handle(): void {
 *       if (!$this->canSendMail('Contexte du mail')) {
 *           return; // Le mail ne sera pas envoyé, l'erreur est loggée
 *       }
 *       // ... envoi normal du mail
 *   }
 */
trait SafeMailSender
{
    /**
     * Vérifie si le service de mail est opérationnel.
     * Si non, notifie le support et log l'erreur.
     *
     * @param string $context Description du mail qu'on essaie d'envoyer
     * @return bool true si on peut envoyer, false sinon
     */
    protected function canSendMail(string $context = ''): bool
    {
        if (!PostmarkService::isOutboundOperational()) {
            Log::warning('SafeMailSender: Envoi de mail annulé - Postmark outbound indisponible', [
                'context' => $context,
                'job' => static::class,
            ]);

            PostmarkService::notifySupport($context);

            // Relancer le job plus tard (retry dans 5 minutes)
            if (method_exists($this, 'release')) {
                $this->release(300);
            }

            return false;
        }

        return true;
    }

    /**
     * Gère une exception d'envoi de mail.
     * Log l'erreur et notifie le support si nécessaire.
     *
     * @param \Exception $e
     * @param string $context
     * @return void
     */
    protected function handleMailException(\Exception $e, string $context = ''): void
    {
        Log::error('SafeMailSender: Erreur lors de l\'envoi du mail', [
            'context' => $context,
            'job' => static::class,
            'error' => $e->getMessage(),
        ]);

        // Si c'est une erreur de connexion/transport, notifier le support
        if (str_contains($e->getMessage(), 'Connection') || 
            str_contains($e->getMessage(), 'timeout') ||
            str_contains($e->getMessage(), '503') ||
            str_contains($e->getMessage(), '502')) {
            
            // Invalider le cache du statut
            PostmarkService::forceCheckOutboundStatus();
            PostmarkService::notifySupport($context . ' - Erreur: ' . $e->getMessage());
        }

        // Relancer le job plus tard
        if (method_exists($this, 'release')) {
            $this->release(300);
        }
    }
}

<?php

namespace App\Helper;

use App\Services\PostmarkService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Helper pour l'envoi de mails avec vérification du statut Postmark.
 * 
 * Utilisation :
 *   use App\Helper\MailHelper;
 *   
 *   $result = MailHelper::send('user@example.com', new MyMailable(...));
 *   if (!$result['success']) {
 *       // Afficher $result['message'] à l'utilisateur
 *   }
 * 
 *   // Avec CC :
 *   $result = MailHelper::send('user@example.com', new MyMailable(...), 'cc@example.com');
 */
class MailHelper
{
    /**
     * Envoie un mail en vérifiant d'abord le statut de Postmark.
     *
     * @param string|array $to Adresse(s) email du destinataire
     * @param \Illuminate\Mail\Mailable $mailable L'objet mailable à envoyer
     * @param string|array|null $cc Adresse(s) email en copie
     * @param string $context Description du contexte pour le logging
     * @return array ['success' => bool, 'message' => string]
     */
    public static function send($to, $mailable, $cc = null, string $context = ''): array
    {
        // Vérifier si Postmark outbound est opérationnel
        if (!PostmarkService::isOutboundOperational()) {
            $errorContext = $context ?: 'Envoi à ' . (is_array($to) ? implode(', ', $to) : $to);
            
            Log::warning('MailHelper: Envoi annulé - Postmark outbound indisponible', [
                'to' => $to,
                'context' => $errorContext,
            ]);

            PostmarkService::notifySupport($errorContext);

            return [
                'success' => false,
                'message' => __('message.mail_service_unavailable'),
            ];
        }

        try {
            $mailBuilder = Mail::to($to);

            if ($cc) {
                $mailBuilder->cc($cc);
            }

            $mailBuilder->send($mailable);

            return [
                'success' => true,
                'message' => '',
            ];
        } catch (\Exception $e) {
            Log::error('MailHelper: Erreur lors de l\'envoi du mail', [
                'to' => $to,
                'context' => $context,
                'error' => $e->getMessage(),
            ]);

            // Adresse inactive (hard bounce, spam complaint, suppression manuelle)
            if (str_contains($e->getMessage(), 'inactive') || 
                str_contains($e->getMessage(), 'Inactive')) {
                
                // Notifier le support que l'adresse est inactive
                self::notifySupportInactiveRecipient($to, $e->getMessage(), $context);
                
                return [
                    'success' => false,
                    'message' => __('message.mail_recipient_inactive'),
                ];
            }

            // Si c'est une erreur de transport, notifier le support
            if (str_contains($e->getMessage(), 'Connection') || 
                str_contains($e->getMessage(), 'timeout') ||
                str_contains($e->getMessage(), '503') ||
                str_contains($e->getMessage(), '502') ||
                str_contains($e->getMessage(), '422')) {
                
                PostmarkService::forceCheckOutboundStatus();
                PostmarkService::notifySupport($context . ' - Erreur: ' . $e->getMessage());
            }

            return [
                'success' => false,
                'message' => __('message.mail_send_failed'),
            ];
        }
    }

    /**
     * Notifie le support quand un destinataire est marqué comme inactif dans Postmark.
     *
     * @param string|array $to Adresse(s) du destinataire inactif
     * @param string $errorMessage Message d'erreur Postmark
     * @param string $context Contexte de l'envoi
     * @return void
     */
    private static function notifySupportInactiveRecipient($to, string $errorMessage, string $context): void
    {
        $recipient = is_array($to) ? implode(', ', $to) : $to;
        
        Log::warning('MailHelper: Destinataire inactif détecté', [
            'to' => $recipient,
            'error' => $errorMessage,
            'context' => $context,
        ]);

        try {
            $subject = '[ALERTE] Adresse courriel inactive - ' . $recipient;
            $body = "Une tentative d'envoi de courriel a échoué car le destinataire est marqué comme inactif dans Postmark.\n\n"
                . "Destinataire : {$recipient}\n"
                . "Contexte : {$context}\n"
                . "Erreur : {$errorMessage}\n"
                . "Date : " . now()->format('Y-m-d H:i:s') . "\n\n"
                . "Action requise : Vérifier l'adresse dans Postmark (Suppressions) et dans le profil de l'utilisateur.";

            Mail::raw($body, function ($message) use ($subject) {
                $message->to('support@paelo.ca')
                    ->cc('mfabrice@paelo.ca')
                    ->subject($subject);
            });
        } catch (\Exception $mailException) {
            // Si le mailer principal échoue aussi, essayer via le mailer log
            Log::critical('MailHelper: Impossible de notifier le support - destinataire inactif', [
                'inactive_recipient' => $recipient,
                'context' => $context,
                'original_error' => $errorMessage,
                'notification_error' => $mailException->getMessage(),
            ]);
        }
    }
}

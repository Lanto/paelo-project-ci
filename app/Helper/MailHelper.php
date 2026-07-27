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
     * Résout les destinataires à partir du profil utilisateur.
     * Les deux emails (professionnel et personnel) reçoivent la notification.
     * Retourne un tableau d'adresses pour le champ TO.
     *
     * @param object $user Utilisateur avec les propriétés email et email2
     * @return array{to: string|array|null, cc: ?string}
     */
    public static function resolveUserRecipients($user): array
    {
        $email = !empty($user->email) ? trim((string) $user->email) : null;
        $email2 = !empty($user->email2) ? trim((string) $user->email2) : null;

        // Si les deux emails existent et sont différents, envoyer aux deux
        if ($email && $email2 && $email !== $email2) {
            return ['to' => [$email, $email2], 'cc' => null];
        }

        // Sinon, envoyer à celui qui existe
        $to = $email ?: $email2;
        return ['to' => $to ?: null, 'cc' => null];
    }

    /**
     * Convertit le destinataire (string ou array) en string pour le logging.
     */
    public static function recipientToString($to): string
    {
        return is_array($to) ? implode(', ', $to) : (string) ($to ?? '');
    }

    /**
     * Envoie un mail en vérifiant d'abord le statut de Postmark.
     *
     * @param string|array $to Adresse(s) email du destinataire
     * @param \Illuminate\Mail\Mailable $mailable L'objet mailable à envoyer
     * @param string|array|null $cc Adresse(s) email en copie
     * @param string|array $context Description du contexte pour le logging
     * @return array ['success' => bool, 'message' => string]
     */
    public static function send($to, $mailable, $cc = null, string $context = ''): array
    {
        // Normaliser le contexte (peut contenir un array si $to est passé en concaténation)
        if (is_array($context)) {
            $context = implode(', ', $context);
        }
        $context = (string) $context;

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
            Mail::to('support@paelo.ca')
                ->cc('mfabrice@paelo.ca')
                ->send(new \App\Mail\InactiveRecipientAlertMail($recipient, $errorMessage, $context));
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

<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\PostmarkOutboundAlertMail;

class PostmarkService
{
    /**
     * Durée du cache pour le statut Postmark (en secondes)
     */
    const CACHE_TTL = 300; // 5 minutes

    const CACHE_KEY = 'postmark_outbound_status';

    /**
     * Vérifie si le service d'envoi sortant (outbound) de Postmark est opérationnel.
     * Utilise un cache pour éviter de spammer l'API de statut.
     *
     * @return bool true si le service est opérationnel, false sinon
     */
    public static function isOutboundOperational(): bool
    {
        // Ne vérifier Postmark que si le mailer est configuré sur postmark
        if (config('mail.default') !== 'postmark') {
            return true;
        }

        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return self::checkOutboundStatus();
        });
    }

    /**
     * Vérifie le statut outbound via l'API de statut Postmark
     *
     * @return bool
     */
    private static function checkOutboundStatus(): bool
    {
        try {
            $response = Http::timeout(5)->get('https://status.postmarkapp.com/api/v1/status');

            if ($response->successful()) {
                $data = $response->json();
                // Le statut global ou le statut des services
                $status = $data['status'] ?? null;

                // Postmark retourne "UP" quand tout est opérationnel
                if ($status && strtoupper($status) === 'UP') {
                    return true;
                }

                // Vérifier aussi les services individuels si disponibles
                $services = $data['services'] ?? [];
                foreach ($services as $service) {
                    $name = strtolower($service['name'] ?? '');
                    if (str_contains($name, 'smtp') || str_contains($name, 'api') || str_contains($name, 'outbound')) {
                        if (strtoupper($service['status'] ?? '') !== 'UP') {
                            Log::warning('PostmarkService: Service outbound dégradé', [
                                'service' => $service['name'],
                                'status' => $service['status'],
                            ]);
                            return false;
                        }
                    }
                }

                // Si on n'a pas trouvé de problème spécifique, considérer comme opérationnel
                return true;
            }

            // Si l'API de statut ne répond pas correctement, on considère que c'est OK
            // pour ne pas bloquer les envois inutilement
            Log::warning('PostmarkService: API de statut non disponible', [
                'status_code' => $response->status(),
            ]);
            return true;

        } catch (\Exception $e) {
            // En cas d'erreur réseau sur l'API de statut, on laisse passer les mails
            Log::warning('PostmarkService: Erreur lors de la vérification du statut', [
                'error' => $e->getMessage(),
            ]);
            return true;
        }
    }

    /**
     * Force la vérification du statut (ignore le cache)
     *
     * @return bool
     */
    public static function forceCheckOutboundStatus(): bool
    {
        Cache::forget(self::CACHE_KEY);
        return self::isOutboundOperational();
    }

    /**
     * Envoie une alerte au support quand le service outbound est en panne
     *
     * @param string $context Description du contexte (quel mail on essayait d'envoyer)
     * @return void
     */
    public static function notifySupport(string $context = ''): void
    {
        // Éviter de spammer le support - max 1 alerte par heure
        $alertCacheKey = 'postmark_outbound_alert_sent';
        if (Cache::has($alertCacheKey)) {
            return;
        }

        try {
            // Envoyer via un canal alternatif (log) si Postmark est down
            Mail::mailer('log')->to('mario@paelo.ca')
                ->cc('mfabrice@paelo.ca')
                ->send(new PostmarkOutboundAlertMail($context));

            // Aussi logger pour avoir une trace
            Log::critical('PostmarkService: Service outbound Postmark en panne', [
                'context' => $context,
                'timestamp' => now()->toIso8601String(),
            ]);

            Cache::put($alertCacheKey, true, 3600); // 1 heure
        } catch (\Exception $e) {
            Log::error('PostmarkService: Impossible d\'envoyer l\'alerte au support', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}

<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Logique de programmation des rapports V2 récurrents :
 * calcul de la prochaine date d'exécution et de la période couverte
 * selon la fréquence choisie.
 */
class ReportScheduleService
{
    /**
     * Fréquences supportées et leur durée en mois.
     */
    public const FREQUENCIES = [
        'monthly' => 1,
        'bimonthly' => 2,
        'quarterly' => 3,
        'semiannual' => 6,
        'annual' => 12,
    ];

    /**
     * Calcule la prochaine date d'exécution (à 00:00) après $from.
     * Les rapports sont exécutés le 1er jour de la période suivante.
     */
    public static function computeNextRun(string $frequency, ?Carbon $from = null): Carbon
    {
        $from = $from ? $from->copy() : Carbon::now();
        $months = self::FREQUENCIES[$frequency] ?? 1;

        // Prochaine exécution : début de la prochaine période, à minuit.
        return $from->copy()
            ->startOfMonth()
            ->addMonths($months)
            ->startOfDay();
    }

    /**
     * Détermine la période à analyser pour une exécution donnée.
     *
     * - period_mode = 'previous' : période civile complète précédente
     *   (ex. mensuel exécuté le 1er août -> du 1er au 31 juillet).
     * - period_mode = 'cumulative' : du cumulative_start jusqu'à la veille
     *   de l'exécution.
     *
     * @return array{from:string,to:string}
     */
    public static function computePeriod(
        string $frequency,
        string $periodMode,
        ?Carbon $runDate = null,
        ?Carbon $cumulativeStart = null
    ): array {
        $runDate = $runDate ? $runDate->copy() : Carbon::now();
        $months = self::FREQUENCIES[$frequency] ?? 1;

        if ($periodMode === 'cumulative' && $cumulativeStart) {
            return [
                'from' => $cumulativeStart->copy()->startOfDay()->toDateString(),
                'to' => $runDate->copy()->subDay()->toDateString(),
            ];
        }

        // Période précédente : les N mois civils complets avant le mois d'exécution.
        $periodEnd = $runDate->copy()->startOfMonth()->subDay();           // dernier jour du mois précédent
        $periodStart = $periodEnd->copy()->startOfMonth()->subMonths($months - 1); // début de la période

        return [
            'from' => $periodStart->toDateString(),
            'to' => $periodEnd->toDateString(),
        ];
    }
}

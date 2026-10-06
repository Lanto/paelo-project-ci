<?php

namespace App\Jobs;

use App\Mail\ScheduledReportEmail;
use App\Models\Company;
use App\Models\ReportV2Config;
use App\Services\ReportScheduleService;
use App\Services\ReportV2Service;
use App\Traits\SafeMailSender;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Génère un rapport V2 programmé et l'envoie par email au destinataire,
 * puis replanifie la prochaine exécution.
 */
class SendScheduledReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, SafeMailSender;

    public int $tries = 3;
    public int $backoff = 300;

    public int $configId;
    public ?string $runDate;

    public function __construct(int $configId, ?string $runDate = null)
    {
        $this->configId = $configId;
        $this->runDate = $runDate;
    }

    public function handle(): void
    {
        $config = ReportV2Config::find($this->configId);

        if (!$config || !$config->is_active || $config->mode !== 'scheduled') {
            return;
        }

        if (!$this->canSendMail('Rapport programmé #' . $config->id)) {
            return;
        }

        $company = Company::find($config->company_id);
        if (!$company) {
            Log::warning('SendScheduledReport: compagnie introuvable', ['config_id' => $config->id]);
            return;
        }

        $runDate = $this->runDate ? Carbon::parse($this->runDate) : Carbon::now();

        // Calculer la période couverte selon la fréquence et le mode de période.
        $period = ReportScheduleService::computePeriod(
            $config->frequency,
            $config->period_mode ?? 'previous',
            $runDate,
            $config->cumulative_start ? Carbon::parse($config->cumulative_start) : null
        );

        // Reconstruire les paramètres du rapport avec la période calculée.
        $params = $config->params ?? [];
        $params['date_from'] = $period['from'];
        $params['date_to'] = $period['to'];
        $params['mode'] = 'scheduled';

        try {
            // Respecter la langue de l'utilisateur créateur si disponible.
            $this->applyLocale($config);

            $results = ReportV2Service::generate($params, $config->company_id);

            // Construire les pièces jointes selon le format demandé.
            $files = $this->buildFiles($config, $results, $params, $company);

            Mail::to($config->recipient)->send(new ScheduledReportEmail(
                $config->name,
                $company->name ?? 'PAELO',
                $period,
                $results['kpis'] ?? [],
                $files
            ));

            // Replanifier la prochaine exécution.
            $next = ReportScheduleService::computeNextRun($config->frequency, $runDate);
            $config->update([
                'last_run_at' => now(),
                'next_run_at' => $next,
            ]);

            Log::info('SendScheduledReport: rapport envoyé', [
                'config_id' => $config->id,
                'recipient' => $config->recipient,
                'period' => $period,
                'next_run_at' => $next->toDateTimeString(),
            ]);
        } catch (\Exception $e) {
            $this->handleMailException($e, 'Rapport programmé #' . $config->id);
        }
    }

    /**
     * Applique la locale de l'utilisateur créateur pour les libellés du rapport.
     */
    protected function applyLocale(ReportV2Config $config): void
    {
        $user = $config->user;
        if ($user && !empty($user->lang)) {
            $lang = $user->lang;
            // Le champ lang peut contenir un ID ou un code : normaliser via Langs.
            if (is_numeric($lang)) {
                $langModel = \App\Models\Langs::find($lang);
                $lang = $langModel->code ?? 'fr';
            }
            if (in_array($lang, ['fr', 'en', 'es', 'pt'])) {
                App::setLocale($lang);
            }
        }
    }

    /**
     * Construit les pièces jointes (PDF / CSV / Excel) selon le format.
     *
     * @return array<int, array{content:string, name:string}>
     */
    protected function buildFiles(ReportV2Config $config, array $results, array $params, Company $company): array
    {
        $files = [];
        $format = $config->format ?? 'pdf_csv';
        $base = 'rapport_formation_' . date('Ymd');

        if (in_array($format, ['pdf', 'pdf_csv'])) {
            try {
                // Thème : réglage du créateur du rapport, sinon thème de l'entreprise.
                $colorTheme = optional(\App\Models\UserSetting::where('user_id', $config->user_id)->first())->color_theme
                    ?: ReportV2Service::resolveCompanyColorTheme($company);
                $files[] = [
                    'content' => ReportV2Service::buildPdfContent($results, $params, $company, $colorTheme),
                    'name' => $base . '.pdf',
                ];
            } catch (\Exception $e) {
                Log::error('SendScheduledReport: échec génération PDF', ['error' => $e->getMessage()]);
            }
        }

        if (in_array($format, ['csv', 'pdf_csv'])) {
            $files[] = [
                'content' => ReportV2Service::buildCsvContent($results),
                'name' => $base . '.csv',
            ];
        }

        return $files;
    }
}

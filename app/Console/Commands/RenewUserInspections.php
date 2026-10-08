<?php

namespace App\Console\Commands;

use App\Models\UserInspection;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RenewUserInspections extends Command
{
    protected $signature = 'app:renew-user-inspections';
    protected $description = 'Crée de nouvelles UserInspection selon la périodicité';

    public function handle(): int
    {
        $today = Carbon::today();

        $this->info('Renouvellement des inspections...');

        $expired = UserInspection::query()
            ->whereNotNull('periodicity')
            ->whereNotNull('assigned_date')
            ->whereNotNull('expiration_date')
            ->whereDate('expiration_date', '<=', $today)
            ->whereIn('status', ['Assigned', 'In Progress', 'Completed'])
            ->get();

        foreach ($expired as $ui) {
            $periodMonths = (int) $ui->periodicity;

            if ($periodMonths < 1) {
                continue;
            }

            $alreadyRenewed = UserInspection::query()
                ->where('user_id', $ui->user_id)
                ->where('inspection_id', $ui->inspection_id)
                ->where('company_id', $ui->company_id)
                ->where('id', '!=', $ui->id)
                ->whereDate('assigned_date', '>=', $ui->expiration_date)
                ->exists();

            if ($alreadyRenewed) {
                continue;
            }

            $previousStatus = $ui->status;
            $assignedDate = $ui->assigned_date->copy()->startOfDay();
            $expirationDate = $assignedDate->copy()->addMonths($periodMonths);

            while ($expirationDate->lte($today)) {
                $assignedDate = $expirationDate->copy();
                $expirationDate = $assignedDate->copy()->addMonths($periodMonths);
            }

            UserInspection::create([
                'user_id' => $ui->user_id,
                'inspection_id' => $ui->inspection_id,
                'periodicity' => $ui->periodicity,
                'assigned_date' => $assignedDate->toDateString(),
                'expiration_date' => $expirationDate->toDateString(),
                'status' => 'Assigned',
                'company_id' => $ui->company_id,
            ]);

            if (in_array($previousStatus, ['Assigned', 'In Progress'], true)) {
                $ui->status = 'Closed';
                $ui->save();
            }

            $this->info("Nouvelle inspection créée pour user_id={$ui->user_id}, inspection_id={$ui->inspection_id}, ancien statut={$previousStatus}");
        }

        return self::SUCCESS;
    }
}

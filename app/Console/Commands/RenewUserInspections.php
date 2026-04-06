<?php

namespace App\Console\Commands;

use App\Models\UserInspection;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RenewUserInspections extends Command
{
    protected $signature = 'app:renew-user-inspections';
    protected $description = 'Crée de nouvelles UserInspection selon la périodicité';

    public function handle()
    {
        $this->info("Renouvellement des inspections...");
        // Récupère toutes les inspections qui ont une date d'échéance passée
        $expired = UserInspection::whereNotNull('periodicity')
            ->whereNotNull('expiration_date')
            ->where('status', '!=', 'Closed')
            ->where('status', '!=', 'Completed')
            ->where('expiration_date', '<=', Carbon::today())
            ->whereNull('deleted_at')
            ->get();

        // dd($expired);

        foreach ($expired as $ui) {
            // Calcule la prochaine date d'assignation selon la périodicité (en mois)
            $nextDate = $ui->expiration_date->addMonths((int)$ui->periodicity);

            UserInspection::create([
                'user_id'       => $ui->user_id,
                'inspection_id' => $ui->inspection_id,
                'periodicity'   => $ui->periodicity,
                'assigned_date' => Carbon::today(),
                'status'        => 'Assigned',
                'company_id'    => $ui->company_id,
                'expiration_date' => $nextDate
            ]);

            //close the previous user inspection
            $ui->status = 'Closed';
            $ui->save();

            $this->info("Nouvelle inspection créée pour user_id={$ui->user_id}, inspection_id={$ui->inspection_id}");
        }
    }
}

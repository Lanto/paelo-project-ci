<?php

namespace Database\Seeders;

use App\Models\Mechanisms;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MechanismSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mechanisms = [
            [
                'type' => 'type1',
                'icon' => 'icon1',
                'company_id' => 1,
            ],
            [
                'type' => 'type2',
                'icon' => 'icon2',
                'company_id' => 1,
            ],
            [
                'type' => 'type3',
                'icon' => 'icon3',
                'company_id' => 1,
            ],
        ];

        foreach ($mechanisms as ['type' => $type, 'icon' => $icon, 'company_id' => $company_id]) {
            \DB::table('mechanisms')->insert([
                'type' => $type,
                'icon' => $icon,
                'company_id' => $company_id,
            ]);
        }
    }
}

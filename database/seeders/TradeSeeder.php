<?php

namespace Database\Seeders;

use App\Models\Trades;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Trades::create([
            'name' => 'Electrician',
            'details' => 'Electrician',
            'company_id' => 1,
        ]);

        Trades::create([
            'name' => 'Plumber',
            'details' => 'Plumber',
            'company_id' => 1,
        ]);

        Trades::create([
            'name' => 'Carpenter',
            'details' => 'Carpenter',
            'company_id' => 1,
        ]);

        Trades::create([
            'name' => 'Painter',
            'details' => 'Painter',
            'company_id' => 1,
        ]);

        Trades::create([
            'name' => 'Mason',
            'details' => 'Mason',
            'company_id' => 1,
        ]);

        Trades::create([
            'name' => 'Other',
            'details' => 'Other',
            'company_id' => 1,
        ]);
    }
}

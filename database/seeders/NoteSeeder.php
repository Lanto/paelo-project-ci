<?php

namespace Database\Seeders;

use App\Models\Notes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Notes::create([
            'label_fr' => 'Note de préparation',
            'label_en' => 'Preparation note',
            'image' => null,
            'company_id' => 1,
        ]);

        Notes::create([
            'label_fr' => 'Note de finition',
            'label_en' => 'Finishing note',
            'image' => null,
            'company_id' => 1,
        ]);

        Notes::create([
            'label_fr' => 'Autre',
            'label_en' => 'Other',
            'image' => null,
            'company_id' => 1,
        ]);
    }
}

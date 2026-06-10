<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('competency_cards')
            ->where('approved', 0)
            ->update(['approved_by' => null]);
    }

    public function down(): void
    {
        // Non réversible sans sauvegarde des anciennes valeurs.
    }
};

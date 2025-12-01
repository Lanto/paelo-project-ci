<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = Carbon::now();

        DB::table('form_field_types')->updateOrInsert(
            ['id' => 20],
            [
                'name' => 'Multimodal Input Field',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('form_field_types')
            ->where('id', 20)
            ->orWhere('name', 'Multimodal Input Field')
            ->delete();
    }
};


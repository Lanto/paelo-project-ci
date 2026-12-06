<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competency_cards', function (Blueprint $table) {
            $table->text('approvers')->nullable()->after('approved_by');
        });

        foreach (DB::table('competency_cards')->whereNotNull('approved_by')->get() as $card) {
            DB::table('competency_cards')
                ->where('id', $card->id)
                ->update([
                    'approvers' => json_encode([(int) $card->approved_by]),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('competency_cards', function (Blueprint $table) {
            $table->dropColumn('approvers');
        });
    }
};

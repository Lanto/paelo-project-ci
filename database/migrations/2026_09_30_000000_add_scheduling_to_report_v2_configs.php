<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ajoute les colonnes de programmation (rapport récurrent envoyé par email)
 * à la table des configurations de rapport V2.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('report_v2_configs', function (Blueprint $table) {
            $table->string('recipient')->nullable()->after('mode');
            $table->string('frequency')->nullable()->after('recipient');      // monthly, bimonthly, quarterly, semiannual, annual
            $table->string('delivery_day')->nullable()->after('frequency');
            $table->string('format')->default('pdf_csv')->after('delivery_day'); // pdf_csv, pdf, csv
            $table->string('period_mode')->default('previous')->after('format'); // previous, cumulative
            $table->date('cumulative_start')->nullable()->after('period_mode');
            $table->boolean('is_active')->default(false)->after('cumulative_start');
            $table->timestamp('next_run_at')->nullable()->after('is_active');
            $table->timestamp('last_run_at')->nullable()->after('next_run_at');
        });
    }

    public function down(): void
    {
        Schema::table('report_v2_configs', function (Blueprint $table) {
            $table->dropColumn([
                'recipient',
                'frequency',
                'delivery_day',
                'format',
                'period_mode',
                'cumulative_start',
                'is_active',
                'next_run_at',
                'last_run_at',
            ]);
        });
    }
};

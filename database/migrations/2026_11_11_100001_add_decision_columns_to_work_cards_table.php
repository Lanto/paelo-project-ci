<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_cards', function (Blueprint $table) {
            $table->string('decision_understanding')->nullable();
            $table->string('decision_safety')->nullable();
            $table->string('decision_authorize')->nullable();
            $table->text('decision_authorize_detail')->nullable();
            $table->text('decision_conditions')->nullable();
            $table->text('decision_actions')->nullable();
            $table->text('decision_contact')->nullable();
            $table->string('contact_radio_moment')->nullable();
            $table->time('contact_radio_time_am')->nullable();
            $table->time('contact_radio_time_pm')->nullable();
            $table->string('contact_radio_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('work_cards', function (Blueprint $table) {
            $table->dropColumn([
                'decision_understanding',
                'decision_safety',
                'decision_authorize',
                'decision_authorize_detail',
                'decision_conditions',
                'decision_actions',
                'decision_contact',
                'contact_radio_moment',
                'contact_radio_time_am',
                'contact_radio_time_pm',
                'contact_radio_by',
            ]);
        });
    }
};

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
            $table->text('task_analyzed')->nullable();
            $table->text('task_observed')->nullable();
            $table->string('safe_zone')->nullable();
            $table->text('safe_zone_comment')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('work_cards', function (Blueprint $table) {
            $table->dropColumn([
                'task_analyzed',
                'task_observed',
                'safe_zone',
                'safe_zone_comment',
            ]);
        });
    }
};

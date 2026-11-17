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
            $table->string('message_next_shift')->nullable();
            $table->text('message_next_shift_detail')->nullable();
            $table->string('workplace_safe')->nullable();
            $table->text('workplace_safe_detail')->nullable();
            $table->string('incident')->nullable();
            $table->text('incident_detail')->nullable();
            $table->string('notified_supervisor')->nullable();
            $table->text('notified_supervisor_detail')->nullable();
            $table->text('daily_report')->nullable();
            $table->string('tablet_returned')->nullable();
            $table->text('tablet_returned_detail')->nullable();
            $table->string('lock_removed')->nullable();
            $table->text('lock_removed_detail')->nullable();
            $table->text('sst_comments')->nullable();
            $table->string('met_supervisor')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('work_cards', function (Blueprint $table) {
            $table->dropColumn([
                'message_next_shift',
                'message_next_shift_detail',
                'workplace_safe',
                'workplace_safe_detail',
                'incident',
                'incident_detail',
                'notified_supervisor',
                'notified_supervisor_detail',
                'daily_report',
                'tablet_returned',
                'tablet_returned_detail',
                'lock_removed',
                'lock_removed_detail',
                'sst_comments',
                'met_supervisor',
            ]);
        });
    }
};

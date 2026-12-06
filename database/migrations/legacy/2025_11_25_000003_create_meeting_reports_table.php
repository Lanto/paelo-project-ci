<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('meeting_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained()->cascadeOnDelete();
            $table->foreignId('meeting_activity_id')->constrained()->cascadeOnDelete();
            $table->date('meeting_date');
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->string('attachment_path')->nullable();
            $table->timestamps();
        });

        Schema::create('meeting_report_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['meeting_report_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_report_user');
        Schema::dropIfExists('meeting_reports');
    }
};


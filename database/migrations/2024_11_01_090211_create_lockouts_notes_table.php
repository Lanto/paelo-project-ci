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
        Schema::create('lockouts_notes', function (Blueprint $table) {
            $table->id();
            $table->integer('order')->default(1);
            $table->integer('lockout_id')->index('fk_lockouts_notes_lockouts');
            $table->integer('note_id')->index('fk_lockouts_notes_notes');
            $table->enum('type', ['PREPA', 'DECAD'])->default('PREPA');
            $table->timestamps();

            $table->foreign('lockout_id')->references('id')->on('lockouts')->onDelete('cascade');
            $table->foreign('note_id')->references('id')->on('notes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockouts_notes');
    }
};

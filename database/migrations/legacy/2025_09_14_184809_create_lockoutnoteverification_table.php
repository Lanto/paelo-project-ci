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
        Schema::create('lockout_note_verification', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lockout_id');
            $table->text('note');
            $table->timestamp('date')->nullable();
            $table->integer('state')->default(0);
            $table->string('user', 255)->nullable();
            $table->timestamps();

            $table->foreign('lockout_id')
                  ->references('id')
                  ->on('lockouts')
                  ->onDelete('cascade');

            $table->index('lockout_id');
            $table->index('state');
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockoutnoteverification');
    }
};

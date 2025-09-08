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
        Schema::create('lockout_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lockout_id');
            $table->string('user_id', 64);
            $table->timestamp('date_verified')->nullable();
            $table->text('comment_delete')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();

            // Clés étrangères
            $table->foreign('lockout_id')
                  ->references('id')
                  ->on('lockouts')
                  ->onDelete('cascade');

            $table->foreign('user_id')
                  ->references('userID')
                  ->on('users')
                  ->onDelete('cascade');

            // Index pour les performances
            $table->index(['lockout_id', 'user_id']);
            $table->index('is_deleted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockout_verifications');
    }
};

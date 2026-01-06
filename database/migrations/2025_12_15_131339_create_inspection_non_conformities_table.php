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
        Schema::create('inspection_non_conformities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_detail_id')->constrained('inspection_details')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->date('observation_date')->nullable();
            $table->date('deadline_date')->nullable();
            $table->foreignId('responsible_id')->nullable()->constrained('users')->onDelete('set null');
            // Champs auto-remplis (stockés pour référence)
            $table->string('level_name')->nullable();
            $table->string('location_name')->nullable();
            $table->string('component_name')->nullable();
            // Images
            $table->string('non_conform_image')->nullable();
            $table->string('resolved_image')->nullable();
            // Résolution
            $table->foreignId('resolved_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('resolution_date')->nullable();
            $table->boolean('resolved')->default(false);
            $table->text('resolution_comments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_non_conformities');
    }
};

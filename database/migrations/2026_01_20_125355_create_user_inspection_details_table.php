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
        Schema::create('user_inspection_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_inspection_id')->constrained('user_inspections')->onDelete('cascade');
            $table->foreignId('inspection_detail_id')->constrained('inspection_details')->onDelete('cascade');
            $table->tinyInteger('is_conform')->nullable()->default(1)->comment('1 = conforme, 0 = non conforme, null = non défini');
            $table->timestamps();
            
            // Index unique pour éviter les doublons
            $table->unique(['user_inspection_id', 'inspection_detail_id'], 'user_inspection_detail_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_inspection_details');
    }
};

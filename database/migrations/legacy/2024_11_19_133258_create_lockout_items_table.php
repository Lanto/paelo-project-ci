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
        Schema::create('lockout_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lockout_id')->constrained()->onDelete('cascade');
            $table->morphs('itemable'); // Crée itemable_type et itemable_id
            $table->integer('order')->default(1);
            // Colonnes spécifiques aux devices
            $table->foreignId('position_operation_id')->nullable()->constrained('positions')->onDelete('cascade');
            $table->foreignId('position_cad_id')->nullable()->constrained('positions')->onDelete('cascade');
            $table->foreignId('instruction_id')->nullable()->constrained('instructions')->onDelete('cascade');
            $table->foreignId('mechanism_id')->nullable()->constrained('mechanisms')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockout_items');
    }
};

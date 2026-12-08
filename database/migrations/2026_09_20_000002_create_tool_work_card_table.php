<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_work_card', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_card_id')->constrained('work_cards')->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained('tools')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['work_card_id', 'tool_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_work_card');
    }
};

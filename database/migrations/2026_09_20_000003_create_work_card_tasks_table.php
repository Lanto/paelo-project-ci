<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_card_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_card_id')->constrained('work_cards')->cascadeOnDelete();
            $table->text('description');
            $table->unsignedInteger('position')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_card_tasks');
    }
};

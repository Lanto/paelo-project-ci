<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_card_places', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->foreignId('work_card_id')->constrained('work_cards')->cascadeOnDelete();
            $table->string('place');
            $table->time('visited_at');
            $table->string('initials')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_card_places');
    }
};

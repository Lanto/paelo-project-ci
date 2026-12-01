<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_card_planning_lines', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->foreignId('work_card_id')->constrained('work_cards')->cascadeOnDelete();
            $table->foreignId('work_card_task_id')->nullable()->constrained('work_card_tasks')->nullOnDelete();
            $table->text('task_label');
            $table->unsignedInteger('task_number');
            $table->foreignId('work_card_question_id')->nullable()->constrained('work_card_questions')->nullOnDelete();
            $table->text('question_label');
            $table->unsignedInteger('question_number');
            $table->boolean('is_highlighted')->default(false);
            $table->foreignId('risk_id')->nullable()->constrained('risks')->nullOnDelete();
            $table->string('risk_name');
            $table->foreignId('control_way_id')->nullable()->constrained('control_ways')->nullOnDelete();
            $table->string('control_way_name');
            $table->unsignedInteger('position')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->restrictOnDelete();
            $table->index('work_card_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_card_planning_lines');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_card_inspection_answers', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->foreignId('work_card_id')->constrained('work_cards')->cascadeOnDelete();
            $table->foreignId('work_card_question_id')->nullable()->constrained('work_card_questions')->nullOnDelete();
            $table->string('respondent');
            $table->text('answer')->nullable();
            $table->text('comment')->nullable();
            $table->text('question_label');
            $table->string('question_type');
            $table->boolean('is_highlighted')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->restrictOnDelete();
            $table->index(['work_card_id', 'respondent']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_card_inspection_answers');
    }
};

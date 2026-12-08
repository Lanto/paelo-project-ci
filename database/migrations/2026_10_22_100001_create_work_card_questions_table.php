<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_card_questions', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->integer('department_id');
            $table->text('label');
            $table->string('type');
            $table->boolean('is_required')->default(true);
            $table->string('comment_trigger')->default('none');
            $table->boolean('is_highlighted')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->restrictOnDelete();
            $table->foreign('department_id')->references('id')->on('departments')->restrictOnDelete();
            $table->index(['company_id', 'department_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_card_questions');
    }
};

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
        Schema::create('job_training_group_competency', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_training_group_id');
            $table->unsignedBigInteger('competency_id');
            $table->timestamps();

            $table->foreign('job_training_group_id')
                ->references('id')
                ->on('job_training_group')
                ->onDelete('cascade');

            $table->foreign('competency_id')
                ->references('id')
                ->on('competency')
                ->onDelete('cascade');

            $table->unique(['job_training_group_id', 'competency_id'], 'jtg_competency_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_training_group_competency');
    }
};

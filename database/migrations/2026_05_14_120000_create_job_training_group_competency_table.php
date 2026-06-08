<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_training_group_competency', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('job_training_group_id');
            $table->unsignedInteger('competency_id');
            $table->timestamps();

            $table->unique(['job_training_group_id', 'competency_id'], 'job_training_group_competency_unique');

            $table->foreign('job_training_group_id', 'jtgc_job_training_group_fk')
                ->references('id')
                ->on('job_training_group')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('competency_id', 'jtgc_competency_fk')
                ->references('id')
                ->on('competency')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_training_group_competency');
    }
};

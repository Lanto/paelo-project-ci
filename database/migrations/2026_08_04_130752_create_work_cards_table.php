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
        Schema::create('work_cards', function (Blueprint $table) {
            $table->id();
            $table->integer('created_by')->nullable();
            $table->boolean('quart')->default(0);
            $table->integer('affected_to')->nullable();
            $table->string('status')->default('draft');
            $table->integer('company_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('subdepartment_id')->nullable();

            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('affected_to')->references('id')->on('users')->nullOnDelete();
            $table->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
            $table->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
            $table->foreign('subdepartment_id')->references('id')->on('subdepartments')->nullOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_cards');
    }
};

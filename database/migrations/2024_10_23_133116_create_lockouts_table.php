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
        Schema::create('lockouts', function (Blueprint $table) {
            $table->id();
            $table->string('equipment_id');
            $table->string('equipment_description')->nullable();
            $table->string('equipment_image')->nullable();
            $table->string('code')->nullable();
            $table->string('version')->nullable();
            $table->string('equipment_location')->nullable();
            $table->string('title')->nullable();
            $table->enum('status', ['draft','writed','verified','approved','in_verification'])->default('draft');
            $table->integer('location_id')->nullable()->index('fk_lockouts_locations');
            $table->integer('department_id')->index('fk_lockouts_departments');
            $table->integer('sub_department_id')->index('fk_lockouts_sub_departments');
            $table->integer('created_by')->index('fk_lockouts_users_created_by');
            $table->integer('approved_by')->nullable()->index('fk_lockouts_users_approved_by');
            $table->dateTime('approved_at')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->dateTime('affected_at')->nullable();
            $table->integer('company_id')->index('fk_lockouts_companies');
            $table->timestamps();
            $table->softDeletes();


            $table->foreign('company_id')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('set null');
            $table->foreign('sub_department_id')->references('id')->on('subdepartments')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockouts');
    }
};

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
        if (!Schema::hasTable('contents')) {
            Schema::create('contents', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('prefix')->nullable();
                $table->integer('department_id')->nullable()->index('fk_contents_departments');
                $table->integer('subdepartment_id')->nullable()->index('fk_contents_subdepartments');
                $table->integer('work_id')->nullable()->index('fk_contents_works');
                $table->integer('equipement_id')->nullable()->index('fk_contents_equipements');
                $table->text('details')->nullable();
                $table->enum('content_type', ['pdf', 'video'])->default('pdf');
                $table->string('file_path')->nullable();
                $table->string('file_name')->nullable();
                $table->bigInteger('file_size')->nullable();
                $table->string('mime_type')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('company_id')->index('fk_contents_companies');
                $table->integer('created_by')->nullable()->index('fk_contents_created_by');
                $table->integer('updated_by')->nullable()->index('fk_contents_updated_by');
                $table->timestamps();

                // Index pour les recherches fréquentes
                $table->index(['company_id', 'is_active']);
                $table->index(['company_id', 'content_type']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table de synthèse (snapshot) du tableau de bord itinéraires par poste.
     * Une ligne = un utilisateur + un itinéraire + une formation ou une carte de compétence.
     */
    public function up(): void
    {
        Schema::create('itinerary_job_snapshot', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('job_training_group_id');
            $table->string('item_type', 20);
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('assigned_training_id')->nullable();
            $table->unsignedBigInteger('user_training_id')->nullable();
            $table->unsignedBigInteger('user_training_job_id')->nullable();

            $table->string('uid', 50)->nullable();
            $table->string('lname', 100)->nullable();
            $table->string('fname', 100)->nullable();
            $table->string('username', 100)->nullable();
            $table->string('person_id', 50)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('email2', 190)->nullable();
            $table->integer('user_status')->nullable();
            $table->string('user_status_label', 30)->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->string('role_name', 100)->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->string('department_name', 150)->nullable();
            $table->unsignedBigInteger('subdepartment_id')->nullable();
            $table->string('subdepartment_name', 150)->nullable();
            $table->unsignedBigInteger('employer_id')->nullable();
            $table->string('employer_name', 150)->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->string('location_name', 150)->nullable();
            $table->unsignedBigInteger('team_id')->nullable();
            $table->string('team_name', 150)->nullable();
            $table->unsignedBigInteger('employe_category_id')->nullable();
            $table->string('employe_category_name', 150)->nullable();
            $table->unsignedBigInteger('section_id')->nullable();
            $table->string('section_name', 150)->nullable();
            $table->unsignedBigInteger('work_id')->nullable();
            $table->string('work_name', 150)->nullable();
            $table->unsignedBigInteger('subjob_id')->nullable();
            $table->string('subjob_name', 150)->nullable();
            $table->unsignedBigInteger('job_family_id')->nullable();
            $table->string('job_family_name', 150)->nullable();
            $table->unsignedBigInteger('place_of_birth_id')->nullable();
            $table->string('place_of_birth_name', 150)->nullable();
            $table->integer('job_status')->nullable();
            $table->string('job_status_name', 150)->nullable();
            $table->string('supervisor_ids', 255)->nullable();
            $table->string('supervisor_names', 500)->nullable();
            $table->string('sex', 10)->nullable();
            $table->tinyInteger('minority')->nullable();
            $table->tinyInteger('is_procedure_resp')->nullable();
            $table->tinyInteger('is_lockout_resp')->nullable();
            $table->string('lang', 10)->nullable();
            $table->date('datestart')->nullable();
            $table->date('datestop')->nullable();
            $table->date('dateofbirth')->nullable();
            $table->date('seniority_date')->nullable();
            $table->string('nas', 50)->nullable();
            $table->unsignedBigInteger('port_attach_id')->nullable();
            $table->string('port_attach_name', 150)->nullable();

            $table->string('itinerary_prefix', 50)->nullable();
            $table->string('itinerary_name', 190)->nullable();
            $table->text('itinerary_description')->nullable();
            $table->date('itinerary_assigned_at')->nullable();
            $table->tinyInteger('itinerary_completed')->default(0);

            $table->string('item_prefix', 50)->nullable();
            $table->string('item_name', 255)->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('category_name', 150)->nullable();
            $table->unsignedBigInteger('platform_id')->nullable();
            $table->string('platform_name', 100)->nullable();
            $table->string('type_id', 30)->nullable();

            $table->decimal('progress_percent', 5, 2)->nullable();
            $table->string('progress_color', 20)->nullable();
            $table->tinyInteger('is_assigned')->default(0);
            $table->tinyInteger('is_valid')->nullable();
            $table->date('assigned_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->date('refresh_date')->nullable();

            $table->dateTime('snapshot_at');
            $table->timestamps();

            $table->unique(
                ['company_id', 'user_id', 'job_training_group_id', 'item_type', 'item_id'],
                'uq_snapshot_line'
            );
            $table->index('company_id', 'idx_snapshot_company');
            $table->index('user_id', 'idx_snapshot_user');
            $table->index('job_training_group_id', 'idx_snapshot_itinerary');
            $table->index('role_id', 'idx_snapshot_role');
            $table->index('department_id', 'idx_snapshot_department');
            $table->index('work_id', 'idx_snapshot_work');
            $table->index('uid', 'idx_snapshot_uid');
            $table->index('snapshot_at', 'idx_snapshot_at');
            $table->index(['item_type', 'item_id'], 'idx_snapshot_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('itinerary_job_snapshot');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255)->nullable();
            $table->integer('assigned_training_id')->index('assigned_training_id');
            $table->date('date')->nullable();
            $table->string('type', 10)->nullable();
            $table->boolean('completed')->default(false);
            $table->integer('trainer_id')->nullable();
            $table->integer('duration')->nullable();
            $table->string('status', 255)->nullable();
            $table->string('notes', 255)->nullable();
            $table->text('documents')->nullable();
            $table->integer('activity_presentiel_id')->nullable()->index('activity_presentiel_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('activities_backup_20260922_1800', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255)->nullable();
            $table->integer('assigned_training_id')->index('assigned_training_id');
            $table->date('date')->nullable();
            $table->string('type', 10)->nullable();
            $table->boolean('completed')->default(false);
            $table->integer('trainer_id')->nullable();
            $table->integer('duration')->nullable();
            $table->string('status', 255)->nullable();
            $table->string('notes', 255)->nullable();
            $table->text('documents')->nullable();
            $table->integer('activity_presentiel_id')->nullable()->index('activity_presentiel_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('activities_presentiel', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255)->nullable();
            $table->integer('presentiel_id')->index('fk_activities_assigned_trainings_fk');
            $table->date('date')->nullable();
            $table->string('type', 10)->nullable();
            $table->boolean('completed')->default(false);
            $table->integer('trainer_id')->nullable();
            $table->integer('duration')->nullable();
            $table->string('status', 255)->nullable();
            $table->string('notes', 255)->nullable();
            $table->text('documents')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('admin_view', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id')->nullable()->index('admin_view_companies_fk');
            $table->string('column_name', 64);
            $table->string('full_name', 64);
            $table->boolean('visible')->default(true);
            $table->tinyInteger('visible_total')->default(1);
            $table->tinyInteger('visible_users')->default(1);
            $table->tinyInteger('visible_results')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('admin_view_training', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id')->nullable()->index('company_id');
            $table->string('column_name', 64);
            $table->string('full_name', 64);
            $table->tinyInteger('visible_trainings')->default(1);
            $table->tinyInteger('visible_results')->default(1);
            $table->tinyInteger('visible_dashboard')->default(1);
            $table->tinyInteger('visible_folder')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('answer', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('task_id')->index('task_id_3');
            $table->text('answer');
            $table->boolean('correct');
            $table->text('feedback')->nullable();
            $table->string('filename', 255)->nullable();
            $table->string('filepath', 255)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['id'], 'questions_id');
            $table->index(['id'], 'questions_id_2');
        });

        Schema::create('api_clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->nullable();
            $table->string('client_id')->unique();
            $table->string('client_secret');
            $table->json('scopes')->nullable();
            $table->timestamps();
        });

        Schema::create('assigned_training', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('platform_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('mygroup_id')->nullable();
            $table->integer('training_id')->nullable()->index('idx_at_training_id');
            $table->string('type', 255)->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('trainer_id')->nullable()->default(0);
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('cert_date')->nullable();
            $table->date('attest_date')->nullable();
            $table->date('refresh_date')->nullable();
            $table->text('comments');
            $table->integer('result')->default(0);
            $table->string('status', 30);
            $table->tinyInteger('training_passed');
            $table->integer('user_training_id')->nullable();
            $table->text('documents')->nullable();
            $table->integer('training_demand_id')->nullable();
            $table->integer('presentiel_id')->nullable();
            $table->integer('training_group_id')->nullable();
            $table->integer('job_training_group_id')->nullable();
            $table->boolean('practice')->nullable();
            $table->boolean('theory')->nullable();
            $table->integer('user_form_id')->default(0);
            $table->integer('company_id')->nullable()->index('company_id');
            $table->integer('survey_id')->default(0);
            $table->boolean('completed')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->index(['company_id', 'user_id'], 'idx_at_company_user');
        });

        Schema::create('assigned_training_backup_20260615', function (Blueprint $table) {
            $table->integer('id')->default(0);
            $table->integer('platform_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('mygroup_id')->nullable();
            $table->integer('training_id')->nullable();
            $table->string('type', 255)->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('trainer_id')->nullable()->default(0);
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('cert_date')->nullable();
            $table->date('attest_date')->nullable();
            $table->date('refresh_date')->nullable();
            $table->text('comments');
            $table->integer('result')->default(0);
            $table->string('status', 30);
            $table->tinyInteger('training_passed');
            $table->integer('user_training_id')->nullable();
            $table->text('documents')->nullable();
            $table->integer('training_demand_id')->nullable();
            $table->integer('presentiel_id')->nullable();
            $table->integer('training_group_id')->nullable();
            $table->integer('job_training_group_id')->nullable();
            $table->boolean('practice')->nullable();
            $table->boolean('theory')->nullable();
            $table->integer('user_form_id')->default(0);
            $table->integer('company_id')->nullable();
            $table->integer('survey_id')->default(0);
            $table->boolean('completed')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('azure_connections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('company_id')->unique();
            $table->string('client_id');
            $table->text('client_secret');
            $table->string('tenant_id');
            $table->string('redirect_uri');
            $table->boolean('enabled')->default(true)->index();
            $table->boolean('enforce_email_uniqueness')->default(false);
            $table->boolean('force_status_active')->default(false);
            $table->timestamps();
        });

        Schema::create('azure_email_domains', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('company_id')->index();
            $table->string('email_domain')->unique()->comment('e.g., paelo.ca, nsc-fd.com');
            $table->timestamps();
        });

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key', 255)->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key', 255)->primary();
            $table->string('owner', 255);
            $table->integer('expiration');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->integer('id', true)->index('categoryid');
            $table->string('cat_name', 60);
            $table->integer('cat_num');
            $table->string('new_name', 60);
            $table->string('image', 255)->nullable();
            $table->string('video_fr', 255)->nullable();
            $table->string('video_en', 255)->nullable();
            $table->string('video_es', 255)->nullable();
            $table->string('video_pt', 255)->nullable();
            $table->string('video_de', 255)->nullable();
            $table->string('code', 50)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->primary(['id']);
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->string('logo', 255)->nullable();
            $table->string('logo2', 255)->nullable()->default('');
            $table->integer('license_type')->default(0);
            $table->integer('max_users')->default(500);
            $table->boolean('interforce_api')->default(false);
            $table->boolean('isovision_api')->default(false);
            $table->boolean('api')->default(false);
            $table->integer('interforce_org_no')->default(0);
            $table->boolean('task_video_restrict_fstforward')->default(false);
            $table->integer('task_video_reminder')->default(0);
            $table->string('api_url', 255)->nullable();
            $table->boolean('display')->default(true);
            $table->string('stripe_customer_id', 64)->nullable();
            $table->boolean('demand_require_team')->default(false);
            $table->boolean('demand_require_division')->default(false);
            $table->integer('group_company_id')->nullable()->index('group_id');
            $table->integer('apsm_code')->default(0);
            $table->string('secret', 64)->nullable();
            $table->tinyInteger('temporary_profil')->nullable()->default(0);
            $table->tinyInteger('disabled')->nullable()->default(0);
            $table->tinyInteger('approbation_process')->nullable()->default(0);
            $table->boolean('meeting_tile_visible')->default(false);
            $table->integer('inspection_tile_visible')->default(0);
            $table->integer('auto_reassign_training')->default(0);
            $table->json('expiry_notify_user_ids')->nullable();
            $table->string('code', 20)->nullable();
            $table->string('login_code', 20)->nullable();
            $table->string('custom_theme_colors', 20)->nullable();
            $table->tinyInteger('is_admin_paid_training')->default(0);
            $table->tinyInteger('is_parent_company')->default(0);
            $table->string('pdf_attestation', 100)->default('pdf.user-training-attestation');
            $table->string('pdf_certification', 100)->default('pdf.user-training-attestation');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('competency', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->string('prefix', 100);
            $table->integer('company_id')->nullable()->index('competency_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'competency');
        });

        Schema::create('competency_backup', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->string('prefix', 100);
            $table->integer('company_id')->nullable()->index('competency_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'competency');
        });

        Schema::create('competency_cards', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('competency_name', 255);
            $table->string('training_service', 255);
            $table->string('curriculum', 255)->nullable();
            $table->tinyInteger('approved')->nullable();
            $table->integer('company_id')->index('competency_card_company_fk');
            $table->integer('approved_by')->nullable()->index('fk_users_user_id');
            $table->text('approvers')->nullable();
            $table->integer('created_by')->nullable()->index('fk_users_user_id_2');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('contents', function (Blueprint $table) {
            $table->bigIncrements('id');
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
            $table->string('qr_code_path')->nullable();
            $table->string('qr_code_url')->nullable();
            $table->string('background_image_path')->nullable();
            $table->string('access_token', 64)->nullable()->unique();
            $table->integer('company_id')->index('contents_company_id_is_active_index');
            $table->integer('created_by')->nullable()->index('fk_contents_created_by');
            $table->integer('updated_by')->nullable()->index('fk_contents_updated_by');
            $table->timestamps();

            $table->index(['company_id', 'content_type']);
            $table->index(['company_id'], 'fk_contents_companies');
        });

        Schema::create('control_ways', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('fk_control_ways_company');
            $table->string('name', 255);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 100);
            $table->integer('company_id')->nullable()->index('departments_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'departments');
        });

        Schema::create('device_icons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('icon')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('description_en')->nullable();
            $table->integer('company_id')->index('fk_device_icons_company');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('devices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('device_id');
            $table->integer('icon_id')->nullable()->index('fk_device_icons');
            $table->integer('energy_id')->nullable()->index('fk_energy');
            $table->integer('position_id')->nullable()->index('fk_positions');
            $table->text('description')->nullable();
            $table->string('emplacement');
            $table->integer('instruction_id')->nullable()->index('fk_instructions');
            $table->string('image')->nullable();
            $table->boolean('need_lockpad')->default(false);
            $table->integer('mechanism_id')->nullable()->index('fk_mechanisms');
            $table->integer('position_decad_id')->nullable()->index('fk_positions_decad');
            $table->integer('company_id')->index('fk_devices_company');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('divisions', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->nullable()->index('divisions_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'divisions');
        });

        Schema::create('employe_category', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 2552)->nullable();
            $table->integer('company_id')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('employer_document', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('doc_id')->index('employer_document_ibfk_3');
            $table->integer('employer_id')->index('employer_id');
            $table->date('date');
            $table->date('validity');
            $table->string('proof', 255);
            $table->integer('company_id')->index('company_id');
            $table->integer('etablissement_id')->index('etablissement_id');
            $table->tinyInteger('is_approuved')->default(0);
            $table->text('approved_by')->nullable();
            $table->text('approvers')->nullable();
            $table->string('creator_id', 64)->nullable();
            $table->integer('is_notified')->default(0);
            $table->date('updated_at')->useCurrent();
            $table->date('created_at')->useCurrent();
        });

        Schema::create('employers', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->nullable()->index('employers_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'employers');
        });

        Schema::create('energies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('label_fr');
            $table->string('label_en');
            $table->enum('type', ['ELECTRIQUE', 'MECANIQUE']);
            $table->integer('company_id')->index('fk_energies_company');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('equipements', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 50);
            $table->integer('company_id')->index('company_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('etablissement', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('doc_id')->index('docid');
            $table->integer('company_id')->index('companyid');
            $table->tinyInteger('is_valid');
            $table->date('updated_at')->useCurrent();
            $table->date('created_at')->useCurrent();
        });

        Schema::create('evaluations', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('job_id')->index('evaluations_jobs_fk');
            $table->string('trainee_id', 64)->index('evaluations_users_fk');
            $table->string('instructor_id', 64)->index('evaluations_users_inst_fk');
            $table->boolean('is_auto_evaluation')->default(false);
            $table->boolean('trainee_submitted')->default(false);
            $table->boolean('instructor_submitted')->default(false);
            $table->date('completion_date')->nullable();
        });

        Schema::create('external_training_folder', function (Blueprint $table) {
            $table->integer('id', true);
            $table->text('description')->nullable();
            $table->string('filename', 255);
            $table->string('filetype', 255);
            $table->integer('user_id')->index('user_id');
            $table->integer('company_id')->index('company_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('uuid', 255)->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        Schema::create('forbidden_routes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('route_name');
            $table->unsignedBigInteger('role_id');
            $table->timestamps();
        });

        Schema::create('form_field_types', function (Blueprint $table) {
            $table->integer('id')->default(0)->primary();
            $table->string('name', 50)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('form_fields', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('form_id')->index('forms_form_id_fk');
            $table->string('field', 255);
            $table->integer('type');
            $table->string('content', 2048)->nullable();
            $table->integer('order');
            $table->tinyInteger('required')->nullable()->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
            $table->integer('rows_number')->nullable();
            $table->string('image_position', 10)->nullable();
        });

        Schema::create('form_images', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('form_id')->index('form_images_form_id_foreign');
            $table->string('image_path');
            $table->unsignedInteger('order')->default(1);
            $table->integer('margin_top')->default(0);
            $table->integer('margin_right')->default(0);
            $table->integer('margin_bottom')->default(0);
            $table->integer('margin_left')->default(0);
            $table->timestamps();
        });

        Schema::create('forms', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('category_id')->index('category_id');
            $table->string('image', 255)->nullable();
            $table->integer('company_id')->nullable()->index('forms_employers_fk');
            $table->tinyInteger('presentiel')->default(0);
            $table->integer('training_id')->default(0)->index('training_id');
            $table->tinyInteger('is_archived')->default(0);
            $table->tinyInteger('contractor_assign')->default(0);
            $table->tinyInteger('is_supervisor')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
            $table->boolean('is_meeting')->default(false);
        });

        Schema::create('general_document', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id');
            $table->tinyInteger('is_valid')->default(0);
            $table->date('created_at')->useCurrent();
            $table->date('updated_at')->useCurrent();
        });

        Schema::create('group_company', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->nullable();
            $table->integer('parent_company_id')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('groups', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->integer('company_id')->nullable()->index('groups_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'groups');
        });

        Schema::create('guide', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('label', 255);
            $table->string('filename', 255)->nullable();
            $table->string('filepath', 255)->nullable();
            $table->string('description', 255);
            $table->string('videoname', 255)->nullable();
            $table->string('photoname', 255)->nullable();
            $table->string('url', 255);
            $table->integer('role_id');
            $table->string('authorized_role', 255);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('inspection_components', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('component_name');
            $table->unsignedBigInteger('location_id');
            $table->integer('position')->default(0);
            $table->timestamps();

            $table->index(['location_id', 'position']);
        });

        Schema::create('inspection_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('details_name');
            $table->unsignedBigInteger('component_id');
            $table->integer('position')->default(0);
            $table->timestamps();

            $table->index(['component_id', 'position']);
        });

        Schema::create('inspection_levels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('inspection_id')->nullable();
            $table->string('level_name');
            $table->integer('position')->default(0);
            $table->timestamps();

            $table->index(['inspection_id', 'position']);
        });

        Schema::create('inspection_locations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('location_name');
            $table->unsignedBigInteger('level_id');
            $table->integer('position')->default(0);
            $table->timestamps();

            $table->index(['level_id', 'position']);
        });

        Schema::create('inspection_non_conformities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('inspection_detail_id')->index('inspection_non_conformities_inspection_detail_id_foreign');
            $table->unsignedBigInteger('user_inspection_id')->nullable()->index('inspection_non_conformities_user_inspection_id_foreign');
            $table->text('description')->nullable();
            $table->date('observation_date')->nullable();
            $table->date('deadline_date')->nullable();
            $table->unsignedBigInteger('responsible_id')->nullable()->index('inspection_non_conformities_responsible_id_foreign');
            $table->string('level_name')->nullable();
            $table->string('location_name')->nullable();
            $table->string('component_name')->nullable();
            $table->string('detail_name')->nullable();
            $table->string('non_conform_image')->nullable();
            $table->string('resolved_image')->nullable();
            $table->unsignedBigInteger('resolved_by_id')->nullable()->index('inspection_non_conformities_resolved_by_id_foreign');
            $table->date('resolution_date')->nullable();
            $table->boolean('resolved')->default(false);
            $table->text('resolution_comments')->nullable();
            $table->timestamps();
        });

        Schema::create('inspections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('inspection_name');
            $table->unsignedBigInteger('company_id')->nullable()->index('inspections_company_id_foreign');
            $table->timestamps();
        });

        Schema::create('instructions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('label_fr');
            $table->string('label_en');
            $table->integer('company_id')->index('fk_instructions_company');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('instructors', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_training_id');
            $table->string('user_id', 64);
            $table->boolean('prime')->nullable()->default(false);
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->date('updated_at')->nullable();
            $table->date('created_at')->nullable();
        });

        Schema::create('itinerary_job_snapshot', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('company_id')->index('idx_snapshot_company');
            $table->unsignedBigInteger('user_id')->index('idx_snapshot_user');
            $table->unsignedBigInteger('job_training_group_id')->index('idx_snapshot_itinerary');
            $table->string('item_type', 20);
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('assigned_training_id')->nullable();
            $table->unsignedBigInteger('user_training_id')->nullable();
            $table->unsignedBigInteger('user_training_job_id')->nullable();
            $table->string('uid', 50)->nullable()->index('idx_snapshot_uid');
            $table->string('lname', 100)->nullable();
            $table->string('fname', 100)->nullable();
            $table->string('username', 100)->nullable();
            $table->string('person_id', 50)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('email2', 190)->nullable();
            $table->integer('user_status')->nullable();
            $table->string('user_status_label', 30)->nullable();
            $table->unsignedBigInteger('role_id')->nullable()->index('idx_snapshot_role');
            $table->string('role_name', 100)->nullable();
            $table->unsignedBigInteger('department_id')->nullable()->index('idx_snapshot_department');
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
            $table->unsignedBigInteger('work_id')->nullable()->index('idx_snapshot_work');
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
            $table->decimal('progress_percent', 5)->nullable();
            $table->string('progress_color', 20)->nullable();
            $table->tinyInteger('is_assigned')->default(0);
            $table->tinyInteger('is_valid')->nullable();
            $table->date('assigned_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->date('refresh_date')->nullable();
            $table->dateTime('snapshot_at')->index('idx_snapshot_at');
            $table->timestamps();

            $table->index(['item_type', 'item_id'], 'idx_snapshot_item');
            $table->unique(['company_id', 'user_id', 'job_training_group_id', 'item_type', 'item_id'], 'uq_snapshot_line');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id', 255)->primary();
            $table->string('name', 255);
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('job_training_group', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 64)->index('job_group_name');
            $table->text('description')->nullable();
            $table->integer('company_id')->nullable()->index('job_training_group_companies_fk');
            $table->string('prefix', 255)->nullable();
            $table->boolean('contractor_assign')->default(false);
            $table->tinyInteger('under_revision')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'job_training_group');
        });

        Schema::create('job_training_group_competency', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('job_training_group_id');
            $table->unsignedInteger('competency_id')->index('jtgc_competency_fk');
            $table->timestamps();

            $table->unique(['job_training_group_id', 'competency_id'], 'job_training_group_competency_unique');
        });

        Schema::create('job_training_selection', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('job_training_group_id')->index('job_training_group_id');
            $table->integer('training_id')->index('job_training_selection_training_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->index(['training_id', 'job_training_group_id'], 'idx_jts_training_jtg');
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('queue', 255)->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('jobs_family', function (Blueprint $table) {
            $table->comment('job family');
            $table->integer('id', true);
            $table->string('name', 100);
            $table->integer('company_id')->nullable()->index('job_family_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'functions');
        });

        Schema::create('langs', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('code', 2)->unique('code');
            $table->string('name', 20)->nullable();
        });

        Schema::create('library_video', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->index('library_companies_fk');
            $table->integer('department_id')->nullable()->index('library_departments_fk');
            $table->integer('work_id')->nullable()->index('library_works_fk');
            $table->date('date_creation')->nullable();
            $table->string('filename', 512)->nullable();
            $table->string('image', 255)->nullable();
            $table->string('filetype', 20)->nullable();
            $table->string('url', 512)->nullable();
            $table->integer('display_order');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('library_video_history', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('library_video_id')->index('library_video_id');
            $table->integer('user_id')->index('user_id');
            $table->integer('start_time')->nullable();
            $table->integer('stop_time')->nullable();
            $table->date('date');
            $table->integer('duration')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('live_readings', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id');
            $table->integer('training_id')->index('fk_training_training_id');
            $table->date('date');
            $table->mediumText('trainees')->default('a:0:{}');
            $table->integer('trainer_id')->nullable();
            $table->boolean('completed')->default(false);
            $table->integer('duration')->default(0);
            $table->integer('queue')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->nullable()->index('locations_companies_fk');
            $table->string('code', 32)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'locations');
        });

        Schema::create('lockout_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('action')->index();
            $table->string('object')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamp('date')->useCurrent()->index();
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['object', 'reference_id']);
            $table->index(['user_id', 'action']);
        });

        Schema::create('lockout_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lockout_id')->index('lockout_items_lockout_id_foreign');
            $table->string('itemable_type');
            $table->unsignedBigInteger('itemable_id');
            $table->integer('order')->default(1);
            $table->unsignedBigInteger('position_operation_id')->nullable()->index('lockout_items_position_operation_id_foreign');
            $table->unsignedBigInteger('position_cad_id')->nullable()->index('lockout_items_position_cad_id_foreign');
            $table->unsignedBigInteger('instruction_id')->nullable()->index('lockout_items_instruction_id_foreign');
            $table->unsignedBigInteger('mechanism_id')->nullable()->index('lockout_items_mechanism_id_foreign');
            $table->timestamps();

            $table->index(['itemable_type', 'itemable_id']);
        });

        Schema::create('lockout_note_verification', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lockout_id')->index();
            $table->text('note');
            $table->timestamp('date')->nullable()->index();
            $table->integer('state')->default(0)->index();
            $table->string('user', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('lockout_verifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('lockout_id');
            $table->string('user_id', 64)->index('lockout_verifications_user_id_foreign');
            $table->timestamp('date_verified')->nullable();
            $table->text('comment_delete')->nullable();
            $table->boolean('is_deleted')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['lockout_id', 'user_id']);
        });

        Schema::create('lockouts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('equipment_id');
            $table->string('equipment_description')->nullable();
            $table->string('equipment_image')->nullable();
            $table->string('code')->nullable();
            $table->string('version')->nullable();
            $table->string('equipment_location')->nullable();
            $table->string('title')->nullable();
            $table->enum('status', ['draft', 'writed', 'verified', 'approved', 'in_verification'])->default('draft');
            $table->integer('location_id')->nullable()->index('fk_lockouts_locations');
            $table->integer('department_id')->index('fk_lockouts_departments');
            $table->integer('sub_department_id')->index('fk_lockouts_sub_departments');
            $table->integer('created_by')->index('fk_lockouts_users_created_by');
            $table->integer('approved_by')->nullable()->index('fk_lockouts_users_approved_by');
            $table->dateTime('approved_at')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->dateTime('affected_at')->nullable();
            $table->integer('company_id')->index('fk_lockouts_companies');
            $table->unsignedBigInteger('linked_lockout_id')->nullable()->index('lockouts_linked_lockout_id_foreign');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lockouts_notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('order')->default(1);
            $table->integer('lockout_id')->index('fk_lockouts_notes_lockouts');
            $table->integer('note_id')->index('fk_lockouts_notes_notes');
            $table->enum('type', ['PREPA', 'DECAD'])->default('PREPA');
            $table->timestamps();
        });

        Schema::create('lockouts_trades', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('order')->default(1);
            $table->integer('lockout_id')->index('fk_lockouts_trades_lockouts');
            $table->integer('trade_id')->index('fk_lockouts_trades_trades');
            $table->timestamps();
        });

        Schema::create('logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id');
            $table->integer('user_id');
            $table->integer('activity_type')->index();
            $table->timestamp('time')->useCurrent();
            $table->text('comment')->nullable();
            $table->integer('object_id')->nullable()->index('object_id');

            $table->index(['company_id', 'time']);
            $table->index(['user_id', 'time']);
        });

        Schema::create('matricule', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id')->nullable();
            $table->integer('counter')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('mechanisms', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('type');
            $table->text('icon');
            $table->integer('company_id')->index('fk_mechanisms_companies');
            $table->timestamps();
        });

        Schema::create('meeting_activities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('meeting_activity_name');
            $table->timestamps();
        });

        Schema::create('meeting_report_theme', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('meeting_report_id');
            $table->unsignedBigInteger('meeting_theme_id')->index('meeting_report_theme_meeting_theme_id_foreign');
            $table->timestamps();

            $table->unique(['meeting_report_id', 'meeting_theme_id']);
        });

        Schema::create('meeting_report_user', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('meeting_report_id');
            $table->unsignedBigInteger('user_id')->index('meeting_report_user_user_id_foreign');
            $table->timestamps();

            $table->unique(['meeting_report_id', 'user_id']);
        });

        Schema::create('meeting_reports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('meeting_id')->index('meeting_reports_meeting_id_foreign');
            $table->unsignedBigInteger('meeting_activity_id')->index('meeting_reports_meeting_activity_id_foreign');
            $table->date('meeting_date');
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->string('attachment_path')->nullable();
            $table->unsignedBigInteger('created_by')->nullable()->index('meeting_reports_created_by_foreign');
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
        });

        Schema::create('meeting_themes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('theme');
            $table->timestamps();
        });

        Schema::create('meetings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('meeting_name');
            $table->timestamps();
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('menu_level1', 50)->nullable();
            $table->string('menu_level2', 50)->nullable();
            $table->string('menu_level3', 50)->nullable();
            $table->enum('position', ['LEFT', 'TOP'])->default('LEFT');
            $table->tinyInteger('number')->default(0);
            $table->string('icon', 50)->nullable();
            $table->string('link', 255)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('menus_20241024', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('menu_level1', 50)->nullable();
            $table->string('menu_level2', 50)->nullable();
            $table->string('menu_level3', 50)->nullable();
            $table->enum('position', ['LEFT', 'TOP'])->default('LEFT');
            $table->tinyInteger('number')->default(0);
            $table->string('icon', 50)->nullable();
            $table->string('link', 255)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('menus_access', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('super_trainer', 10)->nullable();
            $table->string('trainer', 10)->nullable();
            $table->string('supervisor', 10)->nullable();
            $table->string('contractor_responsible', 10)->nullable();
            $table->string('instructor', 10)->nullable();
            $table->string('trainee', 10)->nullable();
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->integer('id', true)->index('module_id');
            $table->string('name', 180);
            $table->string('type', 100)->nullable();
            $table->integer('category_id')->index('category_id');
            $table->string('prefix', 50)->nullable();
            $table->integer('rev')->nullable();
            $table->integer('company_id')->nullable()->index('modules_companies_fk');
            $table->tinyInteger('paid')->default(0);
            $table->boolean('is_immutable')->default(false);
            $table->boolean('scorm_quiz')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
            $table->boolean('is_archived')->default(false);

            $table->primary(['id']);
        });

        Schema::create('nomadis_staging', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('matricule_id', 255);
            $table->string('fname', 255);
            $table->string('lname', 255);
            $table->string('email', 255)->nullable();
            $table->string('email2', 255)->nullable();
            $table->date('birthdate')->nullable();
        });

        Schema::create('notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('label_fr');
            $table->text('label_en');
            $table->string('image')->nullable();
            $table->integer('company_id')->index('fk_notes_companies');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('user_id', 64);
            $table->integer('category_id')->nullable();
            $table->integer('employer_id')->default(0);
            $table->integer('department_id')->default(0);
            $table->integer('training_id');
            $table->integer('notify_on');
            $table->integer('attachments')->default(0);
            $table->timestamps();
        });

        Schema::create('parkings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('fk_parkings_company');
            $table->string('name', 255);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 255)->primary();
            $table->string('token', 255);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 50);
            $table->string('description', 100);
            $table->tinyInteger('status')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('permits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('fk_permits_company');
            $table->string('name', 255);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('tokenable_type');
            $table->unsignedBigInteger('tokenable_id');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();

            $table->index(['tokenable_type', 'tokenable_id']);
        });

        Schema::create('place_of_birth', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255)->nullable();
            $table->integer('company_id')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('platforms', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('type', 255);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('port_attach', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('port_name', 255);
            $table->integer('company_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('positions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('label_fr');
            $table->string('label_en');
            $table->integer('company_id')->index('fk_positions_company');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('presentiel', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id')->index('fk_presentiel_company_company_id');
            $table->integer('training_id')->index('fk_presentiel_trainings_training_id');
            $table->decimal('cost', 10)->default(0);
            $table->integer('duration')->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->mediumText('trainees');
            $table->integer('trainer_id')->default(0);
            $table->text('documents')->default('a:0:{}');
            $table->integer('training_demand_id')->default(0);
            $table->boolean('reccuring_calendar')->default(false);
            $table->integer('training_location_id')->nullable();
            $table->time('time_start')->nullable();
            $table->time('time_stop')->nullable();
            $table->tinyInteger('completed')->default(0);
            $table->boolean('followup')->default(true);
            $table->text('comments')->default('\'\'\'\'');
            $table->boolean('is_grantable')->default(false);
            $table->boolean('cost_redistribution')->default(false);
            $table->integer('training_category_id')->default(0);
            $table->integer('migration_id')->default(0);
            $table->tinyInteger('show_to_calendar')->nullable()->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('purchase_history', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id')->index('fk_purchasehistory_companies_company_id');
            $table->integer('user_id')->index('fk_purchasehistory_users_user_id');
            $table->integer('training_id')->index('fk_purchasehistory_trainings_training_id');
            $table->text('trainees');
            $table->date('date');
            $table->string('invoice_id', 64)->nullable();
            $table->tinyInteger('paid')->default(0);
            $table->string('invoice_url', 255)->nullable();
            $table->string('payment_url', 255)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('r_lists', function (Blueprint $table) {
            $table->string('id', 50)->nullable();
            $table->string('name', 50)->nullable();
            $table->string('type', 50)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['id', 'type'], 'id');
        });

        Schema::create('report_entries', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('module', 255);
            $table->string('module_note', 255)->nullable();
            $table->string('task', 255);
            $table->integer('order');
            $table->string('reference', 255)->nullable();
            $table->integer('report_id')->index('report_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('report_v2_configs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->string('mode')->default('instant');
            $table->string('recipient')->nullable();
            $table->string('frequency')->nullable();
            $table->string('delivery_day')->nullable();
            $table->string('format')->default('pdf_csv');
            $table->string('period_mode')->default('previous');
            $table->date('cumulative_start')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamp('next_run_at')->nullable();
            $table->timestamp('last_run_at')->nullable();
            $table->json('params');
            $table->timestamps();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->string('image', 255)->nullable();
            $table->integer('company_id')->nullable()->index('company_id');
            $table->tinyInteger('is_archived')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('risks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('fk_risks_company');
            $table->string('name', 255);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 50);
            $table->tinyInteger('status')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('roles_menus', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('role_id')->index('role_id');
            $table->integer('menu_id')->index('menu_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['role_id', 'menu_id'], 'role_id_2');
        });

        Schema::create('roles_permissions', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('role_id')->index('role_id');
            $table->integer('permission_id')->index('permission_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['role_id', 'permission_id'], 'role_id_2');
        });

        Schema::create('roles_routes', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('role_id')->nullable()->index('role_id');
            $table->integer('route_id')->nullable()->index('route_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('routes', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 150)->nullable()->unique('name');
            $table->string('method', 30)->nullable();
            $table->string('uri', 255)->nullable();
            $table->string('action', 255)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name'], 'name_2');
        });

        Schema::create('rules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('fk_rules_company');
            $table->string('name', 255);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 100);
            $table->integer('company_id')->nullable()->index('jobs_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'functions');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id', 255)->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 50)->nullable()->unique('name');
            $table->integer('paginate')->default(15);
            $table->string('table_div_class', 50)->nullable();
            $table->string('table_class', 50)->nullable();
            $table->string('table_thead_class', 50)->nullable();
            $table->string('table_tbody_class', 50);
            $table->tinyInteger('status')->default(0);
        });

        Schema::create('signers', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('attestation', 64)->nullable();
            $table->string('certification', 64)->nullable();
            $table->integer('company_id')->index('signers_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('strainer_operators', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email')->index();
            $table->string('code_hash')->nullable();
            $table->timestamp('code_expires_at')->nullable();
            $table->boolean('must_change_code')->default(true);
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_admin')->default(false)->index();
            $table->unsignedTinyInteger('failed_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->timestamp('last_authenticated_at')->nullable();
            $table->timestamps();

            $table->unique(['email']);
        });

        Schema::create('sub_jobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->unsignedBigInteger('company_id')->index('sub_jobs_company_id_foreign');
            $table->timestamps();
        });

        Schema::create('subdepartments', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->nullable()->index('subdepartments_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'subdepartments');
        });

        Schema::create('subjobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->unsignedBigInteger('company_id');
            $table->timestamps();
        });

        Schema::create('supervisors', function (Blueprint $table) {
            $table->integer('id', true)->index('id');
            $table->integer('user_training_id')->index('user_training_id');
            $table->string('user_id', 64)->index('user_id');
            $table->tinyInteger('prime')->nullable()->default(0);
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->date('updated_at')->nullable();
            $table->date('created_at')->nullable();

            $table->primary(['id']);
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('order');
            $table->string('title', 255);
            $table->text('data_path')->nullable();
            $table->string('data_type', 5);
            $table->integer('module_id')->index('module_id');
            $table->text('question')->nullable();
            $table->tinyInteger('answer_type');
            $table->string('prefix', 50)->nullable();
            $table->integer('rev')->nullable();
            $table->integer('duration')->default(0);
            $table->string('extra_link', 1024)->nullable();
            $table->integer('timer')->default(0);
            $table->text('documents')->default('a:0:{}');
            $table->longText('serial')->default('\'\'[]\'\'');
            $table->integer('scorm_version')->default(0);
            $table->json('scorm_data')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->index(['id'], 'task_id');
        });

        Schema::create('teams', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255)->nullable();
            $table->integer('company_id')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('time_banks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('time_banks_company_id_foreign');
            $table->unsignedBigInteger('time_bank_group_id')->nullable()->index('time_banks_time_bank_group_id_foreign');
            $table->string('name');
            $table->tinyInteger('state')->default(0);
            $table->integer('estimated')->default(0);
            $table->integer('spent')->default(0);
            $table->timestamps();
        });

        Schema::create('time_banks_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('time_banks_groups_company_id_foreign');
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('global');
            $table->timestamps();
        });

        Schema::create('tools', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('fk_tools_company');
            $table->string('name', 255);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('track_record', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_training_id')->index('user_training_id');
            $table->integer('module_id');
            $table->integer('module_order')->index('module_id');
            $table->string('module_name', 180);
            $table->integer('task_id');
            $table->integer('task_order')->index('task_id_2');
            $table->string('task_title', 255);
            $table->text('task_data_path');
            $table->string('data_type', 5);
            $table->boolean('trainee')->nullable();
            $table->boolean('instructor')->nullable();
            $table->integer('instructor_id')->nullable();
            $table->boolean('supervisor')->nullable();
            $table->integer('supervisor_id')->nullable();
            $table->text('question')->nullable();
            $table->string('answer', 255)->nullable();
            $table->tinyInteger('answer_type')->default(1);
            $table->integer('answer_points')->nullable();
            $table->integer('last_start')->default(0);
            $table->integer('last_stop')->default(0);
            $table->integer('duration')->default(0);
            $table->date('trainee_date')->nullable();
            $table->date('instructor_date')->nullable();
            $table->date('supervisor_date')->nullable();
            $table->integer('playback_position')->default(0);
            $table->integer('task_duration')->default(0);
            $table->string('comments', 1024)->nullable();
            $table->string('comments2', 1024)->nullable();
            $table->string('comments3', 1024)->nullable();
            $table->json('scorm_data')->nullable();
            $table->longText('xapi_statements')->nullable();
            $table->string('xapi_standard')->default('SCORM');
            $table->string('xapi_actor_id')->nullable();
            $table->timestamp('xapi_last_activity')->nullable();
            $table->dateTime('created_at')->nullable()->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();

            $table->index(['module_order'], 'task_id');
            $table->index(['id'], 'track_record_id');
            $table->unique(['id'], 'track_record_id_2');
            $table->index(['id'], 'track_record_id_3');
        });

        Schema::create('track_record_answer', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('track_record_id')->index('track_record_id');
            $table->text('answer');
            $table->boolean('correct');
            $table->text('feedback')->nullable();
            $table->string('filename', 255)->nullable();
            $table->string('filepath', 255)->nullable();
            $table->dateTime('created_at')->nullable()->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();

            $table->unique(['id'], 'track_record_questions_id');
            $table->index(['id'], 'track_record_questions_id_2');
        });

        Schema::create('trades', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name');
            $table->text('details');
            $table->timestamps();
            $table->softDeletes();
            $table->integer('company_id')->index('fk_trades_company');
        });

        Schema::create('trainers', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('trainers_users_fk');
            $table->string('name', 64)->default('');
            $table->string('lname', 255);
            $table->string('fname', 255)->nullable();
            $table->string('username', 255)->nullable();
            $table->integer('company_id')->index('trainers_companies_fk');
            $table->string('training_institution', 255)->default('');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 180);
            $table->integer('category_id')->index('caegory_id');
            $table->string('prefix', 50)->nullable();
            $table->string('rev', 16)->nullable();
            $table->integer('course_id')->nullable();
            $table->integer('department_id')->default(0)->index('department_id');
            $table->unsignedBigInteger('section_id')->nullable();
            $table->unsignedBigInteger('work_id')->nullable();
            $table->integer('subdepartment_id')->nullable()->index('subdepartment_id');
            $table->integer('location_id')->nullable()->index('location_id');
            $table->string('image', 255)->nullable();
            $table->text('details')->nullable();
            $table->text('documents')->default('a:0:{}');
            $table->integer('company_id')->nullable()->index('trainings_companies_fk');
            $table->boolean('requires_theory')->default(false);
            $table->boolean('requires_practice')->default(false);
            $table->integer('duration_th')->default(0);
            $table->integer('duration_pr')->default(0);
            $table->decimal('cost', 10)->default(0);
            $table->integer('refresh')->nullable()->default(0);
            $table->integer('training_type')->nullable();
            $table->integer('platform_id')->default(1)->index('trainings_platform_fk');
            $table->boolean('needs_exam_th')->default(false);
            $table->boolean('needs_exam_pr')->default(false);
            $table->integer('training_category_id')->default(0)->index('training_category_id');
            $table->integer('result')->default(1);
            $table->integer('threshold')->default(80);
            $table->boolean('randomize')->default(false);
            $table->boolean('disable')->default(false);
            $table->integer('interforce_training_id')->default(0);
            $table->string('interforce_procedure_id', 64)->nullable();
            $table->integer('max_attendancy')->default(0);
            $table->boolean('paid')->default(false);
            $table->boolean('self_assign')->default(false);
            $table->boolean('contractor_assign')->default(false);
            $table->string('stripe_prod_id', 64)->nullable();
            $table->string('stripe_price_id', 64)->nullable();
            $table->tinyInteger('under_revision')->default(0);
            $table->string('under_revision_by', 1536)->default('a:0:{}');
            $table->integer('form_id')->default(0)->index('form_id');
            $table->integer('training_level_id')->default(0)->index('training_level_id');
            $table->boolean('task_video_restrict_fstforward')->default(false);
            $table->boolean('is_immutable')->default(false);
            $table->integer('equipement_id')->default(0)->index('equipement_id');
            $table->boolean('is_grantable')->default(false);
            $table->boolean('cost_redistribution')->default(false);
            $table->integer('survey_id')->default(0);
            $table->integer('following_training_id')->default(0);
            $table->boolean('active')->default(true);
            $table->integer('signer_id')->default(0)->index('signer_id');
            $table->integer('creator_id')->index('creator_id');
            $table->boolean('major_update')->default(false);
            $table->tinyInteger('is_archived')->default(0);
            $table->tinyInteger('signature_required')->default(0);
            $table->tinyInteger('exam_locked')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id', 'platform_id'], 'training');
            $table->index(['id'], 'training_subject_id');
        });

        Schema::create('training_categories', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->index('training_categories_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_cost_types', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->index('company_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_costs', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('presentiel_id')->index('presentiel_id');
            $table->decimal('cost', 10)->default(0);
            $table->integer('type')->index('type');
            $table->date('date')->nullable();
            $table->text('notes')->default('');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_credit_exchange_rate', function (Blueprint $table) {
            $table->integer('id', true);
            $table->decimal('credit', 10)->default(0);
            $table->decimal('dollar', 10)->default(0);
            $table->string('email', 255)->nullable()->default('');
            $table->tinyInteger('active')->default(1)->index('active');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_credit_purchase', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id')->index('fk_credit_purchase_companies_company_id');
            $table->integer('user_id')->index('fk_credit_purchase_users_user_id');
            $table->decimal('credit', 10)->default(0);
            $table->decimal('amount', 10)->default(0);
            $table->date('date');
            $table->string('invoice_id', 64)->nullable();
            $table->string('invoice_number', 64)->nullable();
            $table->tinyInteger('paid')->default(0);
            $table->string('invoice_url', 255)->nullable();
            $table->string('payment_url', 255)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_credit_usage', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id')->index('fk_credit_usage_companies_company_id');
            $table->integer('user_id')->index('fk_credit_usage_users_user_id');
            $table->integer('training_id')->index('fk_credit_usage_trainings_training_id');
            $table->text('trainees');
            $table->date('date');
            $table->decimal('credit', 10)->default(0);
            $table->integer('queue')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_demand', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('applicant_id')->nullable()->comment('users');
            $table->date('demand_date')->useCurrent();
            $table->integer('user_id')->nullable()->index('user_id');
            $table->integer('training_id')->nullable()->index('training_id');
            $table->string('status', 255)->nullable()->default('pending');
            $table->date('decision_date')->nullable();
            $table->string('decision_made', 255)->nullable();
            $table->date('completed_date')->nullable();
            $table->date('not_completed_date')->nullable();
            $table->integer('company_id');
            $table->date('start_date')->nullable();
            $table->string('location', 255)->nullable();
            $table->string('level2', 512)->nullable();
            $table->string('level3', 512)->nullable();
            $table->text('refusal_raison_level2')->nullable();
            $table->text('refusal_raison_level3')->nullable();
            $table->tinyInteger('is_closed')->nullable();
            $table->integer('team_id')->nullable();
            $table->string('description', 2048)->nullable();
            $table->integer('presentiel_id')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
            $table->integer('training_location_id')->nullable();
        });

        Schema::create('training_demand_levels', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('training_demandlevels_users_fk');
            $table->integer('level');
            $table->integer('company_id')->index('training_demandlevels_company_fk');
            $table->text('linked_above')->nullable();
            $table->boolean('req_step1_notification')->default(true);
            $table->boolean('req_step2_notification')->default(true);
            $table->boolean('req_step3_notification')->default(true);
            $table->boolean('req_step4_notification')->default(true);
            $table->boolean('trdem_step1_notification')->default(true);
            $table->boolean('trdem_step2_notification')->default(true);
            $table->boolean('trdem_step3_notification')->default(true);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_demand_users', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('training_demand_id')->index('jobgroup_id');
            $table->integer('user_id')->index('job_training_selection_training_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_group', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255)->index('name');
            $table->text('description')->nullable();
            $table->integer('type')->default(0);
            $table->string('prefix', 64)->nullable();
            $table->boolean('contractor_assign')->default(false);
            $table->integer('company_id')->nullable()->index('training_group_companies_fk');
            $table->integer('interforce_profile_id')->default(0);
            $table->tinyInteger('under_revision')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'training_group');
        });

        Schema::create('training_group_types', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_levels', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->index('company_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_locations', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_logs', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('category_id');
            $table->integer('training_id')->index('training_id');
            $table->integer('user_id');
            $table->text('comment');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_modules', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('training_id')->index('training_id');
            $table->integer('module_id')->index('module_id');
            $table->integer('order');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->index(['id'], 'training_modules_id');
        });

        Schema::create('training_report_queues', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('training_report_id')->index('training_report_id');
            $table->integer('recipient_id')->nullable()->index('recipient_id');
            $table->dateTime('time_to_send')->useCurrent();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_reports', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('company_id')->index('fk_companies_company_id');
            $table->date('start_date')->nullable();
            $table->date('date')->nullable();
            $table->integer('date_interval');
            $table->text('description')->nullable();
            $table->boolean('scheduled')->default(false);
            $table->string('trainings', 1024)->default('a:0:{}');
            $table->string('results', 255)->default('a:0:{}');
            $table->string('recipients', 2048)->default('a:0:{}');
            $table->integer('filter_by');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_result', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 20)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_selection', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('training_group_id')->index('training_selection_ibfk_1');
            $table->integer('training_id')->index('training_selection_training_id');
            $table->integer('category_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->index(['id'], 'training_group_id');
        });

        Schema::create('training_services', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name', 255);
            $table->integer('competency_id');
            $table->integer('company_id')->index('services_companies_fk');
            $table->string('curriculum', 255)->nullable();
            $table->dateTime('created_at')->useCurrentOnUpdate()->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });

        Schema::create('training_signers', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->nullable()->index('user_id');
            $table->integer('company_id')->index('company_id');
            $table->string('name', 255)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('training_subreports', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id');
            $table->string('name', 255);
            $table->text('filters');
            $table->integer('training_report_id')->nullable()->index('fk_trainingreport_id');
            $table->text('description')->nullable();
            $table->integer('report_order')->default(0);
            $table->string('images', 2048)->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('filter_type')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('updates', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('number', 255)->unique('number');
            $table->text('description');
            $table->string('status', 20);
            $table->date('date')->nullable();
            $table->string('filename', 255)->nullable();
            $table->string('filepath', 255)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('updates_roles', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('update_id')->nullable()->index('update_id');
            $table->integer('role_id')->nullable()->index('role_id');
            $table->dateTime('created_at')->useCurrentOnUpdate()->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('user_activity', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('company_id');
            $table->date('date');
            $table->integer('active');
            $table->integer('inactive');
            $table->integer('temporary');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('user_competencies', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id');
            $table->integer('competency_id');
            $table->integer('service_id')->index('usercompetencies_services_fk');
            $table->date('date');
            $table->string('certification', 255)->nullable();
            $table->integer('company_id');
            $table->integer('validity')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['user_id', 'competency_id', 'service_id'], 'competency');
        });

        Schema::create('user_forms', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('user_id');
            $table->integer('form_id')->index('form_id');
            $table->integer('category_id');
            $table->tinyInteger('completed')->nullable()->default(0);
            $table->date('completed_date')->nullable();
            $table->tinyInteger('active')->default(1);
            $table->tinyInteger('notification')->nullable()->default(0);
            $table->mediumText('answers')->nullable();
            $table->tinyInteger('modified')->default(0);
            $table->mediumText('images')->nullable();
            $table->integer('assigned_training_id')->default(0);
            $table->text('signature')->nullable();
            $table->text('signature_i')->nullable();
            $table->text('signature_s')->nullable();
            $table->tinyInteger('is_submitted')->default(0);
            $table->boolean('trainee_can_view')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
            $table->tinyInteger('is_archived')->default(0);
        });

        Schema::create('user_groups', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('user_groups_users_user_idfk');
            $table->integer('group_id')->index('user_groups_groups_group_id_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('user_inspection_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_inspection_id');
            $table->unsignedBigInteger('inspection_detail_id')->index('user_inspection_details_inspection_detail_id_foreign');
            $table->tinyInteger('is_conform')->nullable()->default(1)->comment('1 = conforme, 0 = non conforme, null = non défini');
            $table->timestamps();

            $table->unique(['user_inspection_id', 'inspection_detail_id'], 'user_inspection_detail_unique');
        });

        Schema::create('user_inspections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('inspection_id')->index('user_inspections_inspection_id_foreign');
            $table->date('assigned_date')->nullable();
            $table->string('status')->default('Assigned');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('employee_name')->nullable();
            $table->date('inspection_date')->nullable();
            $table->unsignedInteger('periodicity')->nullable();
            $table->date('expiration_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'inspection_id']);
        });

        Schema::create('user_report_tasks', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('report_id');
            $table->integer('task_id');
            $table->string('name', 255);
            $table->string('reference', 255);
            $table->integer('order');
            $table->string('module', 255);
            $table->string('module_note', 255);
            $table->integer('user_report_id')->index('user_report_tasks_user_reports_id_fk');
            $table->boolean('conform')->default(true);
            $table->boolean('non_conform')->default(false);
            $table->boolean('na')->default(false);
            $table->integer('priority')->default(0);
            $table->text('reason')->nullable();
            $table->string('photo', 255)->nullable();
            $table->text('comments')->nullable();
            $table->text('riskcomments')->nullable();
            $table->integer('risk')->default(0);
            $table->integer('risktype')->default(0);
            $table->date('observation_date')->nullable();
            $table->date('deadline_date')->nullable();
            $table->string('preventionist', 64)->nullable();
            $table->string('foreman', 64)->nullable();
            $table->boolean('resolved')->default(false);
            $table->boolean('foreman_resolved')->default(false);
            $table->date('foreman_date')->nullable();
            $table->text('resolved_comments')->nullable();
            $table->tinyInteger('resolved_images')->default(0);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('user_reports', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('user_id');
            $table->integer('report_id')->index('form_id');
            $table->tinyInteger('completed')->nullable()->default(0);
            $table->date('completed_date')->nullable();
            $table->tinyInteger('active')->default(1);
            $table->tinyInteger('notification')->nullable()->default(0);
            $table->tinyInteger('modified')->default(0);
            $table->string('localisation', 255)->nullable();
            $table->string('responsible', 64);
            $table->date('date')->nullable();
            $table->time('hour')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('user_training', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('cat_name', 60)->nullable();
            $table->string('cat_num', 6)->nullable();
            $table->integer('category_id');
            $table->integer('training_id')->index('training_id_4');
            $table->integer('presentiel_id')->nullable();
            $table->string('name', 180);
            $table->integer('user_id')->index('user_id_2');
            $table->boolean('attestation')->default(false);
            $table->string('attest_assigner', 64)->nullable();
            $table->date('attest_date')->nullable();
            $table->tinyInteger('certification')->default(0);
            $table->string('cert_assigner', 64)->nullable();
            $table->date('cert_date')->nullable();
            $table->date('assigned_date')->nullable();
            $table->tinyInteger('progress')->default(0);
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->boolean('active')->default(true);
            $table->integer('counter')->default(1);
            $table->tinyInteger('notification')->default(0);
            $table->boolean('notification30')->default(false);
            $table->boolean('notification0')->default(false);
            $table->text('prev_attestations')->nullable();
            $table->text('documents')->nullable();
            $table->text('trainer_documents')->nullable();
            $table->unsignedBigInteger('booklet_attestor_trainer_id')->nullable();
            $table->date('refresh_date')->nullable();
            $table->integer('platform_id')->default(1)->index('training_platform_fk');
            $table->integer('training_group_id')->nullable();
            $table->integer('job_training_group_id')->nullable();
            $table->timestamp('last_update')->useCurrentOnUpdate()->useCurrent();
            $table->date('activate_on')->nullable();
            $table->date('due_date')->nullable();
            $table->integer('th_duration_taken')->default(0);
            $table->integer('pr_duration_taken')->default(0);
            $table->integer('company_id')->nullable();
            $table->integer('survey_id')->default(0);
            $table->integer('form_id')->default(0);
            $table->boolean('reassigned')->default(false);
            $table->tinyInteger('expired')->nullable();
            $table->tinyInteger('trainer_expiry_notify_30')->default(0);
            $table->tinyInteger('trainer_expiry_notify_1')->default(0);
            $table->text('signature')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->index(['user_id', 'training_id'], 'idx_ut_user_training');
        });

        Schema::create('user_training_backup_20260615', function (Blueprint $table) {
            $table->integer('id')->default(0);
            $table->string('cat_name', 60)->nullable();
            $table->string('cat_num', 6)->nullable();
            $table->integer('category_id');
            $table->integer('training_id');
            $table->integer('presentiel_id')->nullable();
            $table->string('name', 180);
            $table->integer('user_id');
            $table->boolean('attestation')->default(false);
            $table->string('attest_assigner', 64)->nullable();
            $table->date('attest_date')->nullable();
            $table->tinyInteger('certification')->default(0);
            $table->string('cert_assigner', 64)->nullable();
            $table->date('cert_date')->nullable();
            $table->date('assigned_date')->nullable();
            $table->tinyInteger('progress')->default(0);
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->boolean('active')->default(true);
            $table->integer('counter')->default(1);
            $table->tinyInteger('notification')->default(0);
            $table->boolean('notification30')->default(false);
            $table->boolean('notification0')->default(false);
            $table->string('prev_attestations', 512)->nullable();
            $table->text('documents')->nullable();
            $table->text('trainer_documents')->nullable();
            $table->date('refresh_date')->nullable();
            $table->integer('platform_id')->default(1);
            $table->integer('training_group_id')->nullable();
            $table->integer('job_training_group_id')->nullable();
            $table->timestamp('last_update')->useCurrentOnUpdate()->useCurrent();
            $table->date('activate_on')->nullable();
            $table->date('due_date')->nullable();
            $table->integer('th_duration_taken')->default(0);
            $table->integer('pr_duration_taken')->default(0);
            $table->integer('company_id')->nullable();
            $table->integer('survey_id')->default(0);
            $table->integer('form_id')->default(0);
            $table->boolean('reassigned')->default(false);
            $table->tinyInteger('expired')->nullable();
            $table->text('signature')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('user_training_group', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('user_id');
            $table->integer('training_group_id')->index('training_group_id');
            $table->date('date');
            $table->boolean('completed')->default(false);
            $table->integer('company_id')->index('company_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('user_training_job', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('user_id');
            $table->integer('job_training_group_id')->index('job_training_group_id');
            $table->date('date');
            $table->boolean('completed')->default(false);
            $table->integer('company_id')->index('idx_company_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->index(['user_id', 'job_training_group_id'], 'idx_utj_user_jtg');
        });

        Schema::create('user_training_modules', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_training_id')->index('user_training_id');
            $table->integer('module_id')->index('user_training_modules_modules_module_id_fk_1');
            $table->string('type', 100)->nullable();
            $table->date('completion_date')->nullable();
            $table->integer('score')->nullable();
            $table->integer('training')->nullable();
            $table->dateTime('created_at')->nullable()->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });

        Schema::create('user_training_queue', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id');
            $table->integer('category_id');
            $table->integer('training_id');
            $table->date('date_start');
            $table->date('date_due')->nullable();
            $table->integer('training_group_id')->default(0);
            $table->integer('job_training_group_id')->default(0);
            $table->integer('company_id')->default(0);
            $table->integer('training_demand_id')->default(0);
            $table->integer('presentiel_id')->default(0);
            $table->integer('priority')->default(1);
            $table->integer('completed')->default(0);
            $table->integer('source')->default(0);
            $table->boolean('reassign')->default(false);
            $table->boolean('training_update')->default(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('microsoft_id')->nullable()->unique();
            $table->string('azure_id', 255)->nullable()->unique();
            $table->string('uid', 64)->default('');
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->string('username', 64)->default('');
            $table->char('password', 64)->default('');
            $table->string('password_ref', 64)->nullable();
            $table->string('name', 255)->default('');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken()->nullable(false)->default('');
            $table->text('microsoft_token')->nullable();
            $table->text('microsoft_refresh_token')->nullable();
            $table->timestamp('microsoft_token_expires_at')->nullable();
            $table->char('authkey', 50)->nullable()->unique('authkey');
            $table->integer('authkey_expiry')->default(0);
            $table->string('password_reset_token', 255)->nullable();
            $table->smallInteger('status')->default(0);
            $table->string('email', 255)->nullable();
            $table->string('email2', 255)->nullable();
            $table->string('ref', 255);
            $table->string('lang', 2)->default('fr');
            $table->integer('company_id')->nullable()->index('users_companies_fk');
            $table->string('lockout_role')->nullable();
            $table->integer('department_id')->nullable()->index('users_ibfk_1');
            $table->integer('work_id')->nullable()->index('users_jobs_fk');
            $table->boolean('sex')->nullable();
            $table->tinyText('datestart')->nullable();
            $table->tinyText('datestop')->nullable();
            $table->integer('division')->nullable();
            $table->integer('subdepartment_id')->nullable()->index('users_subdepts_fk');
            $table->integer('employer_id')->nullable()->index('users_employers_fk');
            $table->integer('location_id')->nullable()->index('users_locations_fk');
            $table->integer('section_id')->nullable()->index('users_sections_fk');
            $table->boolean('minority')->nullable();
            $table->integer('job_status')->nullable();
            $table->string('avatar', 255)->nullable();
            $table->tinyText('dateofbirth')->nullable();
            $table->string('person_id', 64)->nullable();
            $table->string('password_plain', 64)->nullable();
            $table->integer('logins')->default(0);
            $table->integer('cat1')->default(0);
            $table->integer('cat2')->default(0);
            $table->integer('cat3')->default(0);
            $table->integer('cat4')->default(0);
            $table->integer('cat5')->default(0);
            $table->integer('cat6')->default(0);
            $table->integer('cat7')->default(0);
            $table->integer('cat8')->default(0);
            $table->integer('cat9')->default(0);
            $table->boolean('iscontractor')->default(false);
            $table->integer('nas')->nullable();
            $table->integer('cross_id')->default(0);
            $table->tinyInteger('use_automatic_matricule')->nullable();
            $table->string('stripe_session_id', 128)->nullable();
            $table->text('stripe_session_users')->nullable();
            $table->integer('team_id')->nullable();
            $table->boolean('is_procedure_resp')->default(false);
            $table->boolean('is_lockout_resp')->default(false);
            $table->string('access_demande_courriel', 64)->nullable();
            $table->string('access_contact_courriel', 64)->nullable();
            $table->integer('access_traininggroup')->nullable();
            $table->boolean('access_traininggroup_done')->default(false);
            $table->date('access_traininggroup_date')->nullable();
            $table->string('stripe_customer_id', 64)->nullable();
            $table->integer('employe_category_id')->nullable()->index('employe_category_id');
            $table->integer('place_of_birth_id')->nullable()->index('place_of_birth_id');
            $table->tinyInteger('is_deleted')->default(0);
            $table->integer('failed_logins')->default(0);
            $table->enum('goal_resp_level', ['PRINCIPALE', 'CHEF', ''])->nullable();
            $table->tinyInteger('capterra_review')->default(0);
            $table->date('capterra_review_date')->nullable();
            $table->integer('security_question_id')->default(0);
            $table->string('security_answer', 255)->nullable();
            $table->date('last_login')->nullable();
            $table->boolean('is_adminreq')->default(false);
            $table->integer('port_attach_id')->nullable();
            $table->string('adress', 255)->nullable();
            $table->string('phone_number', 50)->nullable();
            $table->string('position', 255)->nullable();
            $table->string('emergency_contact', 255)->nullable();
            $table->string('emergency_phone_number', 50)->nullable();
            $table->string('supervisor', 255)->nullable();
            $table->integer('subjob_id')->nullable();
            $table->dateTime('last_login_at')->nullable();
            $table->string('last_login_ip', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
            $table->date('seniority_date')->nullable();
            $table->integer('job_family_id')->nullable();
            $table->integer('unblock_code')->default(0);
            $table->timestamp('unblock_code_time')->nullable();
            $table->tinyInteger('temporary_log')->nullable();
            $table->string('creator_id', 64)->nullable();
            $table->string('validator_id', 64)->nullable();
            $table->tinyText('validate_date')->nullable();
            $table->string('authorizer', 64)->nullable();
            $table->json('approval_responsible')->nullable();
            $table->tinyText('authorize_date')->nullable();
            $table->string('userID', 64)->nullable();
            $table->boolean('first_login')->default(true);

            $table->index(['location_id', 'company_id', 'is_deleted', 'status'], 'idx_users_location_company');
            $table->unique(['ref', 'company_id', 'is_deleted'], 'ref');
            $table->index(['uid', 'company_id', 'is_deleted'], 'user_id_2');
        });

        Schema::create('users_backup_20260721', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('microsoft_id')->nullable()->unique('users_microsoft_id_unique');
            $table->string('azure_id', 255)->nullable()->unique('users_azure_id_unique');
            $table->string('uid', 64)->default('');
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->string('username', 64)->default('');
            $table->char('password', 64)->default('');
            $table->string('password_ref', 64)->nullable();
            $table->string('name', 255)->default('');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken()->nullable(false)->default('');
            $table->text('microsoft_token')->nullable();
            $table->text('microsoft_refresh_token')->nullable();
            $table->timestamp('microsoft_token_expires_at')->nullable();
            $table->char('authkey', 50)->nullable()->unique('authkey');
            $table->integer('authkey_expiry')->default(0);
            $table->string('password_reset_token', 255)->nullable();
            $table->smallInteger('status')->default(0);
            $table->string('email', 255)->nullable();
            $table->string('email2', 255)->nullable();
            $table->string('ref', 255);
            $table->string('lang', 2)->default('fr');
            $table->integer('company_id')->nullable()->index('users_companies_fk');
            $table->string('lockout_role')->nullable();
            $table->integer('department_id')->nullable()->index('users_ibfk_1');
            $table->integer('work_id')->nullable()->index('users_jobs_fk');
            $table->boolean('sex')->nullable();
            $table->tinyText('datestart')->nullable();
            $table->tinyText('datestop')->nullable();
            $table->integer('division')->nullable();
            $table->integer('subdepartment_id')->nullable()->index('users_subdepts_fk');
            $table->integer('employer_id')->nullable()->index('users_employers_fk');
            $table->integer('location_id')->nullable()->index('users_locations_fk');
            $table->integer('section_id')->nullable()->index('users_sections_fk');
            $table->boolean('minority')->nullable();
            $table->integer('job_status')->nullable();
            $table->string('avatar', 255)->nullable();
            $table->tinyText('dateofbirth')->nullable();
            $table->string('person_id', 64)->nullable();
            $table->string('password_plain', 64)->nullable();
            $table->integer('logins')->default(0);
            $table->integer('cat1')->default(0);
            $table->integer('cat2')->default(0);
            $table->integer('cat3')->default(0);
            $table->integer('cat4')->default(0);
            $table->integer('cat5')->default(0);
            $table->integer('cat6')->default(0);
            $table->integer('cat7')->default(0);
            $table->integer('cat8')->default(0);
            $table->integer('cat9')->default(0);
            $table->boolean('iscontractor')->default(false);
            $table->integer('nas')->nullable();
            $table->integer('cross_id')->default(0);
            $table->tinyInteger('use_automatic_matricule')->nullable();
            $table->string('stripe_session_id', 128)->nullable();
            $table->text('stripe_session_users')->nullable();
            $table->integer('team_id')->nullable();
            $table->boolean('is_procedure_resp')->default(false);
            $table->boolean('is_lockout_resp')->default(false);
            $table->string('access_demande_courriel', 64)->nullable();
            $table->string('access_contact_courriel', 64)->nullable();
            $table->integer('access_traininggroup')->nullable();
            $table->boolean('access_traininggroup_done')->default(false);
            $table->date('access_traininggroup_date')->nullable();
            $table->string('stripe_customer_id', 64)->nullable();
            $table->integer('employe_category_id')->nullable()->index('employe_category_id');
            $table->integer('place_of_birth_id')->nullable()->index('place_of_birth_id');
            $table->tinyInteger('is_deleted')->default(0);
            $table->integer('failed_logins')->default(0);
            $table->enum('goal_resp_level', ['PRINCIPALE', 'CHEF', ''])->nullable();
            $table->tinyInteger('capterra_review')->default(0);
            $table->date('capterra_review_date')->nullable();
            $table->integer('security_question_id')->default(0);
            $table->string('security_answer', 255)->nullable();
            $table->date('last_login')->nullable();
            $table->boolean('is_adminreq')->default(false);
            $table->integer('port_attach_id')->nullable();
            $table->string('adress', 255)->nullable();
            $table->string('phone_number', 50)->nullable();
            $table->string('position', 255)->nullable();
            $table->string('emergency_contact', 255)->nullable();
            $table->string('emergency_phone_number', 50)->nullable();
            $table->string('supervisor', 255)->nullable();
            $table->integer('subjob_id')->nullable();
            $table->dateTime('last_login_at')->nullable();
            $table->string('last_login_ip', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
            $table->date('seniority_date')->nullable();
            $table->integer('job_family_id')->nullable();
            $table->integer('unblock_code')->default(0);
            $table->timestamp('unblock_code_time')->nullable();
            $table->tinyInteger('temporary_log')->nullable();
            $table->string('creator_id', 64)->nullable();
            $table->string('validator_id', 64)->nullable();
            $table->tinyText('validate_date')->nullable();
            $table->string('authorizer', 64)->nullable();
            $table->json('approval_responsible')->nullable();
            $table->tinyText('authorize_date')->nullable();
            $table->string('userID', 64)->nullable();
            $table->boolean('first_login')->default(true);

            $table->index(['location_id', 'company_id', 'is_deleted', 'status'], 'idx_users_location_company');
            $table->unique(['ref', 'company_id', 'is_deleted'], 'ref');
            $table->index(['uid', 'company_id', 'is_deleted'], 'user_id_2');
        });

        Schema::create('users_backup_20260730', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('microsoft_id')->nullable()->unique('users_microsoft_id_unique');
            $table->string('azure_id', 255)->nullable()->unique('users_azure_id_unique');
            $table->string('uid', 64)->default('');
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->string('username', 64)->default('');
            $table->char('password', 64)->default('');
            $table->string('password_ref', 64)->nullable();
            $table->string('name', 255)->default('');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken()->nullable(false)->default('');
            $table->text('microsoft_token')->nullable();
            $table->text('microsoft_refresh_token')->nullable();
            $table->timestamp('microsoft_token_expires_at')->nullable();
            $table->char('authkey', 50)->nullable()->unique('authkey');
            $table->integer('authkey_expiry')->default(0);
            $table->string('password_reset_token', 255)->nullable();
            $table->smallInteger('status')->default(0);
            $table->string('email', 255)->nullable();
            $table->string('email2', 255)->nullable();
            $table->string('ref', 255);
            $table->string('lang', 2)->default('fr');
            $table->integer('company_id')->nullable()->index('users_companies_fk');
            $table->string('lockout_role')->nullable();
            $table->integer('department_id')->nullable()->index('users_ibfk_1');
            $table->integer('work_id')->nullable()->index('users_jobs_fk');
            $table->boolean('sex')->nullable();
            $table->tinyText('datestart')->nullable();
            $table->tinyText('datestop')->nullable();
            $table->integer('division')->nullable();
            $table->integer('subdepartment_id')->nullable()->index('users_subdepts_fk');
            $table->integer('employer_id')->nullable()->index('users_employers_fk');
            $table->integer('location_id')->nullable()->index('users_locations_fk');
            $table->integer('section_id')->nullable()->index('users_sections_fk');
            $table->boolean('minority')->nullable();
            $table->integer('job_status')->nullable();
            $table->string('avatar', 255)->nullable();
            $table->tinyText('dateofbirth')->nullable();
            $table->string('person_id', 64)->nullable();
            $table->string('password_plain', 64)->nullable();
            $table->integer('logins')->default(0);
            $table->integer('cat1')->default(0);
            $table->integer('cat2')->default(0);
            $table->integer('cat3')->default(0);
            $table->integer('cat4')->default(0);
            $table->integer('cat5')->default(0);
            $table->integer('cat6')->default(0);
            $table->integer('cat7')->default(0);
            $table->integer('cat8')->default(0);
            $table->integer('cat9')->default(0);
            $table->boolean('iscontractor')->default(false);
            $table->integer('nas')->nullable();
            $table->integer('cross_id')->default(0);
            $table->tinyInteger('use_automatic_matricule')->nullable();
            $table->string('stripe_session_id', 128)->nullable();
            $table->text('stripe_session_users')->nullable();
            $table->integer('team_id')->nullable();
            $table->boolean('is_procedure_resp')->default(false);
            $table->boolean('is_lockout_resp')->default(false);
            $table->string('access_demande_courriel', 64)->nullable();
            $table->string('access_contact_courriel', 64)->nullable();
            $table->integer('access_traininggroup')->nullable();
            $table->boolean('access_traininggroup_done')->default(false);
            $table->date('access_traininggroup_date')->nullable();
            $table->string('stripe_customer_id', 64)->nullable();
            $table->integer('employe_category_id')->nullable()->index('employe_category_id');
            $table->integer('place_of_birth_id')->nullable()->index('place_of_birth_id');
            $table->tinyInteger('is_deleted')->default(0);
            $table->integer('failed_logins')->default(0);
            $table->enum('goal_resp_level', ['PRINCIPALE', 'CHEF', ''])->nullable();
            $table->tinyInteger('capterra_review')->default(0);
            $table->date('capterra_review_date')->nullable();
            $table->integer('security_question_id')->default(0);
            $table->string('security_answer', 255)->nullable();
            $table->date('last_login')->nullable();
            $table->boolean('is_adminreq')->default(false);
            $table->integer('port_attach_id')->nullable();
            $table->string('adress', 255)->nullable();
            $table->string('phone_number', 50)->nullable();
            $table->string('position', 255)->nullable();
            $table->string('emergency_contact', 255)->nullable();
            $table->string('emergency_phone_number', 50)->nullable();
            $table->string('supervisor', 255)->nullable();
            $table->integer('subjob_id')->nullable();
            $table->dateTime('last_login_at')->nullable();
            $table->string('last_login_ip', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
            $table->date('seniority_date')->nullable();
            $table->integer('job_family_id')->nullable();
            $table->integer('unblock_code')->default(0);
            $table->timestamp('unblock_code_time')->nullable();
            $table->tinyInteger('temporary_log')->nullable();
            $table->string('creator_id', 64)->nullable();
            $table->string('validator_id', 64)->nullable();
            $table->tinyText('validate_date')->nullable();
            $table->string('authorizer', 64)->nullable();
            $table->json('approval_responsible')->nullable();
            $table->tinyText('authorize_date')->nullable();
            $table->string('userID', 64)->nullable();
            $table->boolean('first_login')->default(true);

            $table->index(['location_id', 'company_id', 'is_deleted', 'status'], 'idx_users_location_company');
            $table->unique(['ref', 'company_id', 'is_deleted'], 'ref');
            $table->index(['uid', 'company_id', 'is_deleted'], 'user_id_2');
        });

        Schema::create('users_backup_20260929', function (Blueprint $table) {
            $table->integer('id')->default(0);
            $table->string('microsoft_id')->nullable();
            $table->string('azure_id', 255)->nullable();
            $table->string('uid', 64)->default('');
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->string('username', 64)->default('');
            $table->char('password', 64)->default('');
            $table->string('password_ref', 64)->nullable();
            $table->string('name', 255)->default('');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken()->nullable(false)->default('');
            $table->text('microsoft_token')->nullable();
            $table->text('microsoft_refresh_token')->nullable();
            $table->timestamp('microsoft_token_expires_at')->nullable();
            $table->char('authkey', 50)->nullable();
            $table->integer('authkey_expiry')->default(0);
            $table->string('password_reset_token', 255)->nullable();
            $table->smallInteger('status')->default(0);
            $table->string('email', 255)->nullable();
            $table->string('email2', 255)->nullable();
            $table->string('ref', 255);
            $table->string('lang', 2)->default('fr');
            $table->integer('company_id')->nullable();
            $table->string('lockout_role')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('work_id')->nullable();
            $table->boolean('sex')->nullable();
            $table->tinyText('datestart')->nullable();
            $table->tinyText('datestop')->nullable();
            $table->integer('division')->nullable();
            $table->integer('subdepartment_id')->nullable();
            $table->integer('employer_id')->nullable();
            $table->integer('location_id')->nullable();
            $table->integer('section_id')->nullable();
            $table->boolean('minority')->nullable();
            $table->integer('job_status')->nullable();
            $table->string('avatar', 255)->nullable();
            $table->tinyText('dateofbirth')->nullable();
            $table->string('person_id', 64)->nullable();
            $table->string('password_plain', 64)->nullable();
            $table->integer('logins')->default(0);
            $table->integer('cat1')->default(0);
            $table->integer('cat2')->default(0);
            $table->integer('cat3')->default(0);
            $table->integer('cat4')->default(0);
            $table->integer('cat5')->default(0);
            $table->integer('cat6')->default(0);
            $table->integer('cat7')->default(0);
            $table->integer('cat8')->default(0);
            $table->integer('cat9')->default(0);
            $table->boolean('iscontractor')->default(false);
            $table->integer('nas')->nullable();
            $table->integer('cross_id')->default(0);
            $table->tinyInteger('use_automatic_matricule')->nullable();
            $table->string('stripe_session_id', 128)->nullable();
            $table->text('stripe_session_users')->nullable();
            $table->integer('team_id')->nullable();
            $table->boolean('is_procedure_resp')->default(false);
            $table->boolean('is_lockout_resp')->default(false);
            $table->string('access_demande_courriel', 64)->nullable();
            $table->string('access_contact_courriel', 64)->nullable();
            $table->integer('access_traininggroup')->nullable();
            $table->boolean('access_traininggroup_done')->default(false);
            $table->date('access_traininggroup_date')->nullable();
            $table->string('stripe_customer_id', 64)->nullable();
            $table->integer('employe_category_id')->nullable();
            $table->integer('place_of_birth_id')->nullable();
            $table->tinyInteger('is_deleted')->default(0);
            $table->integer('failed_logins')->default(0);
            $table->enum('goal_resp_level', ['PRINCIPALE', 'CHEF', ''])->nullable();
            $table->tinyInteger('capterra_review')->default(0);
            $table->date('capterra_review_date')->nullable();
            $table->integer('security_question_id')->default(0);
            $table->string('security_answer', 255)->nullable();
            $table->date('last_login')->nullable();
            $table->boolean('is_adminreq')->default(false);
            $table->integer('port_attach_id')->nullable();
            $table->string('adress', 255)->nullable();
            $table->string('phone_number', 50)->nullable();
            $table->string('position', 255)->nullable();
            $table->string('emergency_contact', 255)->nullable();
            $table->string('emergency_phone_number', 50)->nullable();
            $table->string('supervisor', 255)->nullable();
            $table->integer('subjob_id')->nullable();
            $table->dateTime('last_login_at')->nullable();
            $table->string('last_login_ip', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
            $table->date('seniority_date')->nullable();
            $table->integer('job_family_id')->nullable();
            $table->integer('unblock_code')->default(0);
            $table->timestamp('unblock_code_time')->nullable();
            $table->tinyInteger('temporary_log')->nullable();
            $table->string('creator_id', 64)->nullable();
            $table->string('validator_id', 64)->nullable();
            $table->tinyText('validate_date')->nullable();
            $table->string('authorizer', 64)->nullable();
            $table->json('approval_responsible')->nullable();
            $table->tinyText('authorize_date')->nullable();
            $table->string('userID', 64)->nullable();
            $table->boolean('first_login')->default(true);
        });

        Schema::create('users_backup_20261119', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('microsoft_id')->nullable()->unique('users_microsoft_id_unique');
            $table->string('azure_id', 255)->nullable()->unique('users_azure_id_unique');
            $table->string('uid', 64)->default('');
            $table->string('fname', 60);
            $table->string('lname', 60);
            $table->string('username', 64)->default('');
            $table->char('password', 64)->default('');
            $table->string('password_ref', 64)->nullable();
            $table->string('name', 255)->default('');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken()->nullable(false)->default('');
            $table->text('microsoft_token')->nullable();
            $table->text('microsoft_refresh_token')->nullable();
            $table->timestamp('microsoft_token_expires_at')->nullable();
            $table->char('authkey', 50)->nullable()->unique('authkey');
            $table->integer('authkey_expiry')->default(0);
            $table->string('password_reset_token', 255)->nullable();
            $table->smallInteger('status')->default(0);
            $table->string('email', 255)->nullable();
            $table->string('email2', 255)->nullable();
            $table->string('ref', 255);
            $table->string('lang', 2)->default('fr');
            $table->integer('company_id')->nullable()->index('users_companies_fk');
            $table->string('lockout_role')->nullable();
            $table->integer('department_id')->nullable()->index('users_ibfk_1');
            $table->integer('work_id')->nullable()->index('users_jobs_fk');
            $table->boolean('sex')->nullable();
            $table->tinyText('datestart')->nullable();
            $table->tinyText('datestop')->nullable();
            $table->integer('division')->nullable();
            $table->integer('subdepartment_id')->nullable()->index('users_subdepts_fk');
            $table->integer('employer_id')->nullable()->index('users_employers_fk');
            $table->integer('location_id')->nullable()->index('users_locations_fk');
            $table->integer('section_id')->nullable()->index('users_sections_fk');
            $table->boolean('minority')->nullable();
            $table->integer('job_status')->nullable();
            $table->string('avatar', 255)->nullable();
            $table->tinyText('dateofbirth')->nullable();
            $table->string('person_id', 64)->nullable();
            $table->string('password_plain', 64)->nullable();
            $table->integer('logins')->default(0);
            $table->integer('cat1')->default(0);
            $table->integer('cat2')->default(0);
            $table->integer('cat3')->default(0);
            $table->integer('cat4')->default(0);
            $table->integer('cat5')->default(0);
            $table->integer('cat6')->default(0);
            $table->integer('cat7')->default(0);
            $table->integer('cat8')->default(0);
            $table->integer('cat9')->default(0);
            $table->boolean('iscontractor')->default(false);
            $table->integer('nas')->nullable();
            $table->integer('cross_id')->default(0);
            $table->tinyInteger('use_automatic_matricule')->nullable();
            $table->string('stripe_session_id', 128)->nullable();
            $table->text('stripe_session_users')->nullable();
            $table->integer('team_id')->nullable();
            $table->boolean('is_procedure_resp')->default(false);
            $table->boolean('is_lockout_resp')->default(false);
            $table->string('access_demande_courriel', 64)->nullable();
            $table->string('access_contact_courriel', 64)->nullable();
            $table->integer('access_traininggroup')->nullable();
            $table->boolean('access_traininggroup_done')->default(false);
            $table->date('access_traininggroup_date')->nullable();
            $table->string('stripe_customer_id', 64)->nullable();
            $table->integer('employe_category_id')->nullable()->index('employe_category_id');
            $table->integer('place_of_birth_id')->nullable()->index('place_of_birth_id');
            $table->tinyInteger('is_deleted')->default(0);
            $table->integer('failed_logins')->default(0);
            $table->enum('goal_resp_level', ['PRINCIPALE', 'CHEF', ''])->nullable();
            $table->tinyInteger('capterra_review')->default(0);
            $table->date('capterra_review_date')->nullable();
            $table->integer('security_question_id')->default(0);
            $table->string('security_answer', 255)->nullable();
            $table->date('last_login')->nullable();
            $table->boolean('is_adminreq')->default(false);
            $table->integer('port_attach_id')->nullable();
            $table->string('adress', 255)->nullable();
            $table->string('phone_number', 50)->nullable();
            $table->string('position', 255)->nullable();
            $table->string('emergency_contact', 255)->nullable();
            $table->string('emergency_phone_number', 50)->nullable();
            $table->string('supervisor', 255)->nullable();
            $table->integer('subjob_id')->nullable();
            $table->dateTime('last_login_at')->nullable();
            $table->string('last_login_ip', 20)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
            $table->date('seniority_date')->nullable();
            $table->integer('job_family_id')->nullable();
            $table->integer('unblock_code')->default(0);
            $table->timestamp('unblock_code_time')->nullable();
            $table->tinyInteger('temporary_log')->nullable();
            $table->string('creator_id', 64)->nullable();
            $table->string('validator_id', 64)->nullable();
            $table->tinyText('validate_date')->nullable();
            $table->string('authorizer', 64)->nullable();
            $table->json('approval_responsible')->nullable();
            $table->tinyText('authorize_date')->nullable();
            $table->string('userID', 64)->nullable();
            $table->boolean('first_login')->default(true);

            $table->index(['location_id', 'company_id', 'is_deleted', 'status'], 'idx_users_location_company');
            $table->unique(['ref', 'company_id', 'is_deleted'], 'ref');
            $table->index(['uid', 'company_id', 'is_deleted'], 'user_id_2');
        });

        Schema::create('users_roles', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('user_id');
            $table->integer('role_id')->index('role_id');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('users_settings', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->nullable()->unique('user_id');
            $table->enum('theme', ['light', 'dark'])->default('light');
            $table->enum('direction', ['ltr', 'rtl'])->default('ltr');
            $table->enum('color_theme', ['Blue_Theme', 'Aqua_Theme', 'Purple_Theme', 'Green_Theme', 'Cyan_Theme', 'Orange_Theme', 'Custom_Theme'])->default('Blue_Theme');
            $table->enum('layout', ['vertical', 'horizontal'])->default('vertical');
            $table->enum('boxed_layout', ['false', 'true'])->default('true');
            $table->enum('sidebar_type', ['full', 'mini-sidebar'])->default('full');
            $table->enum('card_border', ['false', 'true'])->default('false');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('company_id')->index('fk_vehicles_company');
            $table->string('name', 255);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('visitor_registrations', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id')->index('user_id');
            $table->dateTime('checked_in');
            $table->dateTime('checked_out')->nullable();
            $table->string('contact_id', 64);
            $table->integer('company_id');
            $table->integer('employer_id');
            $table->boolean('checkout_notification_sent')->default(false);
            $table->boolean('checked_out_sms')->default(false);
            $table->boolean('checked_out_app')->default(false);
        });

        Schema::create('work_cards', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('created_by')->nullable()->index('work_cards_created_by_foreign');
            $table->boolean('quart')->default(false);
            $table->integer('affected_to')->nullable()->index('work_cards_affected_to_foreign');
            $table->string('status')->default('draft');
            $table->integer('company_id')->nullable()->index('work_cards_company_id_foreign');
            $table->integer('department_id')->nullable()->index('work_cards_department_id_foreign');
            $table->integer('subdepartment_id')->nullable()->index('work_cards_subdepartment_id_foreign');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('work_statuses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->unsignedBigInteger('company_id');
            $table->timestamps();
        });

        Schema::create('works', function (Blueprint $table) {
            $table->comment('jobs');
            $table->integer('id', true);
            $table->string('name', 100);
            $table->boolean('is_auto_evaluation')->default(false);
            $table->integer('company_id')->nullable()->index('jobs_companies_fk');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['name', 'company_id'], 'functions');
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->foreign(['assigned_training_id'], 'activities_ibfk_1')->references(['id'])->on('assigned_training')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('activities_presentiel', function (Blueprint $table) {
            $table->foreign(['presentiel_id'], 'fk_activities_assigned_trainings')->references(['id'])->on('presentiel')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('admin_view', function (Blueprint $table) {
            $table->foreign(['company_id'], 'admin_view_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('admin_view_training', function (Blueprint $table) {
            $table->foreign(['company_id'], 'admin_view_training_ibfk_1')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('answer', function (Blueprint $table) {
            $table->foreign(['task_id'], 'answer_ibfk_1')->references(['id'])->on('tasks')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('assigned_training', function (Blueprint $table) {
            $table->foreign(['company_id'], 'assigned_training_ibfk_1')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->foreign(['group_company_id'], 'companies_ibfk_1')->references(['id'])->on('group_company')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('competency', function (Blueprint $table) {
            $table->foreign(['company_id'], 'competency_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('competency_cards', function (Blueprint $table) {
            $table->foreign(['company_id'], 'competency_card_company_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['approved_by'], 'fk_users_user_id')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['created_by'], 'fk_users_user_id_2')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->foreign(['company_id'], 'departments_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('employer_document', function (Blueprint $table) {
            $table->foreign(['company_id'], 'employer_document_ibfk_1')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['employer_id'], 'employer_document_ibfk_2')->references(['id'])->on('employers')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['doc_id'], 'employer_document_ibfk_3')->references(['id'])->on('general_document')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['etablissement_id'], 'employer_document_ibfk_4')->references(['id'])->on('etablissement')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('employers', function (Blueprint $table) {
            $table->foreign(['company_id'], 'employers_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('equipements', function (Blueprint $table) {
            $table->foreign(['company_id'], 'equipements_ibfk_1')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('etablissement', function (Blueprint $table) {
            $table->foreign(['doc_id'], 'etablissement_ibfk_1')->references(['id'])->on('general_document')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['company_id'], 'etablissement_ibfk_2')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('external_training_folder', function (Blueprint $table) {
            $table->foreign(['user_id'], 'external_training_folder_ibfk_1')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('form_fields', function (Blueprint $table) {
            $table->foreign(['form_id'], 'form_fields_ibfk_1')->references(['id'])->on('forms')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('forms', function (Blueprint $table) {
            $table->foreign(['company_id'], 'forms_employers_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['category_id'], 'forms_ibfk_1')->references(['id'])->on('categories')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->foreign(['company_id'], 'groups_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('job_training_group', function (Blueprint $table) {
            $table->foreign(['company_id'], 'job_training_group_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('job_training_selection', function (Blueprint $table) {
            $table->foreign(['job_training_group_id'], 'job_training_selection_ibfk_1')->references(['id'])->on('job_training_group')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['training_id'], 'job_training_selection_training_id')->references(['id'])->on('training')->onUpdate('restrict')->onDelete('cascade');
        });

        Schema::table('library_video', function (Blueprint $table) {
            $table->foreign(['company_id'], 'library_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['department_id'], 'library_departments_fk')->references(['id'])->on('departments')->onUpdate('set null')->onDelete('set null');
            $table->foreign(['work_id'], 'library_works_fk')->references(['id'])->on('works')->onUpdate('set null')->onDelete('set null');
        });

        Schema::table('library_video_history', function (Blueprint $table) {
            $table->foreign(['user_id'], 'library_video_history_ibfk_1')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['library_video_id'], 'library_video_history_ibfk_2')->references(['id'])->on('library_video')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('live_readings', function (Blueprint $table) {
            $table->foreign(['training_id'], 'fk_training_training_id')->references(['id'])->on('training')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->foreign(['company_id'], 'locations_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('modules', function (Blueprint $table) {
            $table->foreign(['company_id'], 'modules_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('presentiel', function (Blueprint $table) {
            $table->foreign(['company_id'], 'fk_presentiel_company_company_id')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['training_id'], 'fk_presentiel_trainings_training_id')->references(['id'])->on('training')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('purchase_history', function (Blueprint $table) {
            $table->foreign(['company_id'], 'fk_purchasehistory_companies_company_id')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['training_id'], 'fk_purchasehistory_trainings_training_id')->references(['id'])->on('training')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['user_id'], 'fk_purchasehistory_users_user_id')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('report_entries', function (Blueprint $table) {
            $table->foreign(['report_id'], 'report_entries_ibfk_1')->references(['id'])->on('reports')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->foreign(['company_id'], 'reports_ibfk_1')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('roles_menus', function (Blueprint $table) {
            $table->foreign(['menu_id'], 'roles_menus_ibfk_1')->references(['id'])->on('menus')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['role_id'], 'roles_menus_ibfk_2')->references(['id'])->on('roles')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('roles_permissions', function (Blueprint $table) {
            $table->foreign(['permission_id'], 'roles_permissions_ibfk_1')->references(['id'])->on('permissions')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['role_id'], 'roles_permissions_ibfk_2')->references(['id'])->on('roles')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('roles_routes', function (Blueprint $table) {
            $table->foreign(['role_id'], 'roles_routes_ibfk_1')->references(['id'])->on('roles')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['route_id'], 'roles_routes_ibfk_2')->references(['id'])->on('routes')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->foreign(['company_id'], 'fk_sections_company_company_id')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('signers', function (Blueprint $table) {
            $table->foreign(['company_id'], 'signers_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('subdepartments', function (Blueprint $table) {
            $table->foreign(['company_id'], 'subdepartments_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreign(['module_id'], 'tasks_ibfk_1')->references(['id'])->on('modules')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('track_record', function (Blueprint $table) {
            $table->foreign(['user_training_id'], 'track_record_ibfk_1')->references(['id'])->on('user_training')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('track_record_answer', function (Blueprint $table) {
            $table->foreign(['track_record_id'], 'track_recordanswer_ibfk_1')->references(['id'])->on('track_record')->onUpdate('restrict')->onDelete('cascade');
        });

        Schema::table('trainers', function (Blueprint $table) {
            $table->foreign(['company_id'], 'trainers_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training', function (Blueprint $table) {
            $table->foreign(['company_id'], 'trainings_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['category_id'], 'training_ibfk_1')->references(['id'])->on('categories')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('training_categories', function (Blueprint $table) {
            $table->foreign(['company_id'], 'training_categories_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_cost_types', function (Blueprint $table) {
            $table->foreign(['company_id'], 'training_cost_types_ibfk_1')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_costs', function (Blueprint $table) {
            $table->foreign(['presentiel_id'], 'training_costs_ibfk_1')->references(['id'])->on('presentiel')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['type'], 'training_costs_ibfk_2')->references(['id'])->on('training_cost_types')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_credit_purchase', function (Blueprint $table) {
            $table->foreign(['company_id'], 'fk_credit_purchase_companies_company_id')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['user_id'], 'fk_credit_purchase_users_user_id')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::table('training_credit_usage', function (Blueprint $table) {
            $table->foreign(['company_id'], 'fk_credit_usage_companies_company_id')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['training_id'], 'fk_credit_usage_trainings_training_id')->references(['id'])->on('training')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign(['user_id'], 'fk_credit_usage_users_user_id')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::table('training_demand', function (Blueprint $table) {
            $table->foreign(['training_id'], 'training_demand_ibfk_1')->references(['id'])->on('training')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['user_id'], 'training_demand_ibfk_2')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_demand_levels', function (Blueprint $table) {
            $table->foreign(['company_id'], 'training_demandlevels_company_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['user_id'], 'training_demandlevels_users_fk')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_demand_users', function (Blueprint $table) {
            $table->foreign(['training_demand_id'], 'training_demandusers_demand_fk')->references(['id'])->on('training_demand')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['user_id'], 'training_demandusers_users_fk')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_group', function (Blueprint $table) {
            $table->foreign(['company_id'], 'training_group_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_levels', function (Blueprint $table) {
            $table->foreign(['company_id'], 'training_levels_ibfk_1')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_logs', function (Blueprint $table) {
            $table->foreign(['training_id'], 'training_logs_ibfk_1')->references(['id'])->on('training')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_modules', function (Blueprint $table) {
            $table->foreign(['training_id'], 'training_modules_ibfk_1')->references(['id'])->on('training')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['module_id'], 'training_modules_ibfk_2')->references(['id'])->on('modules')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_reports', function (Blueprint $table) {
            $table->foreign(['company_id'], 'fk_companies_company_id')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_selection', function (Blueprint $table) {
            $table->foreign(['training_group_id'], 'training_selection_ibfk_1')->references(['id'])->on('training_group')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['training_id'], 'training_selection_training_id')->references(['id'])->on('training')->onUpdate('restrict')->onDelete('cascade');
        });

        Schema::table('training_services', function (Blueprint $table) {
            $table->foreign(['company_id'], 'services_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('training_subreports', function (Blueprint $table) {
            $table->foreign(['training_report_id'], 'fk_trainingreport_id')->references(['id'])->on('training_reports')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('updates_roles', function (Blueprint $table) {
            $table->foreign(['role_id'], 'updates_roles_ibfk_1')->references(['id'])->on('roles')->onUpdate('set null')->onDelete('set null');
            $table->foreign(['update_id'], 'updates_roles_ibfk_2')->references(['id'])->on('updates')->onUpdate('restrict')->onDelete('set null');
        });

        Schema::table('user_competencies', function (Blueprint $table) {
            $table->foreign(['service_id'], 'usercompetencies_services_fk')->references(['id'])->on('training_services')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['user_id'], 'usercompetencies_users_user_id_fk')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('user_forms', function (Blueprint $table) {
            $table->foreign(['form_id'], 'form_id_forms_fk')->references(['id'])->on('forms')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['user_id'], 'user_id_users_fk')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('user_groups', function (Blueprint $table) {
            $table->foreign(['group_id'], 'user_groups_groups_group_id_FK')->references(['id'])->on('groups')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['user_id'], 'user_groups_users_user_idFK')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('user_report_tasks', function (Blueprint $table) {
            $table->foreign(['user_report_id'], 'user_report_tasks_user_reports_id_fk')->references(['id'])->on('user_reports')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('user_training', function (Blueprint $table) {
            $table->foreign(['user_id'], 'user_training_users_user_id_fk_1')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('user_training_group', function (Blueprint $table) {
            $table->foreign(['user_id'], 'user_training_group_ibfk_1')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['training_group_id'], 'user_training_group_ibfk_2')->references(['id'])->on('training_group')->onUpdate('restrict')->onDelete('restrict');
        });

        Schema::table('user_training_job', function (Blueprint $table) {
            $table->foreign(['user_id'], 'user_training_job_ibfk_1')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['job_training_group_id'], 'user_training_job_ibfk_2')->references(['id'])->on('job_training_group')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('user_training_modules', function (Blueprint $table) {
            $table->foreign(['user_training_id'], 'user_training_modules_ibfk_1')->references(['id'])->on('user_training')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['module_id'], 'user_training_modules_modules_module_id_fk_1')->references(['id'])->on('modules')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign(['company_id'], 'users_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['employer_id'], 'users_employers_fk')->references(['id'])->on('employers')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['department_id'], 'users_ibfk_1')->references(['id'])->on('departments')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['employe_category_id'], 'users_ibfk_2')->references(['id'])->on('employe_category')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['place_of_birth_id'], 'users_ibfk_3')->references(['id'])->on('place_of_birth')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['work_id'], 'users_jobs_fk')->references(['id'])->on('works')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['location_id'], 'users_locations_fk')->references(['id'])->on('locations')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['section_id'], 'users_sections_fk')->references(['id'])->on('sections')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['subdepartment_id'], 'users_subdepts_fk')->references(['id'])->on('subdepartments')->onUpdate('cascade')->onDelete('set null');
        });

        Schema::table('users_roles', function (Blueprint $table) {
            $table->foreign(['role_id'], 'users_roles_ibfk_1')->references(['id'])->on('roles')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['user_id'], 'users_roles_ibfk_2')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('visitor_registrations', function (Blueprint $table) {
            $table->foreign(['user_id'], 'visitor_registrations_ibfk_1')->references(['id'])->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('works', function (Blueprint $table) {
            $table->foreign(['company_id'], 'jobs_companies_fk')->references(['id'])->on('companies')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('works', function (Blueprint $table) {
            $table->dropForeign('jobs_companies_fk');
        });

        Schema::table('visitor_registrations', function (Blueprint $table) {
            $table->dropForeign('visitor_registrations_ibfk_1');
        });

        Schema::table('users_roles', function (Blueprint $table) {
            $table->dropForeign('users_roles_ibfk_1');
            $table->dropForeign('users_roles_ibfk_2');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_companies_fk');
            $table->dropForeign('users_employers_fk');
            $table->dropForeign('users_ibfk_1');
            $table->dropForeign('users_ibfk_2');
            $table->dropForeign('users_ibfk_3');
            $table->dropForeign('users_jobs_fk');
            $table->dropForeign('users_locations_fk');
            $table->dropForeign('users_sections_fk');
            $table->dropForeign('users_subdepts_fk');
        });

        Schema::table('user_training_modules', function (Blueprint $table) {
            $table->dropForeign('user_training_modules_ibfk_1');
            $table->dropForeign('user_training_modules_modules_module_id_fk_1');
        });

        Schema::table('user_training_job', function (Blueprint $table) {
            $table->dropForeign('user_training_job_ibfk_1');
            $table->dropForeign('user_training_job_ibfk_2');
        });

        Schema::table('user_training_group', function (Blueprint $table) {
            $table->dropForeign('user_training_group_ibfk_1');
            $table->dropForeign('user_training_group_ibfk_2');
        });

        Schema::table('user_training', function (Blueprint $table) {
            $table->dropForeign('user_training_users_user_id_fk_1');
        });

        Schema::table('user_report_tasks', function (Blueprint $table) {
            $table->dropForeign('user_report_tasks_user_reports_id_fk');
        });

        Schema::table('user_groups', function (Blueprint $table) {
            $table->dropForeign('user_groups_groups_group_id_FK');
            $table->dropForeign('user_groups_users_user_idFK');
        });

        Schema::table('user_forms', function (Blueprint $table) {
            $table->dropForeign('form_id_forms_fk');
            $table->dropForeign('user_id_users_fk');
        });

        Schema::table('user_competencies', function (Blueprint $table) {
            $table->dropForeign('usercompetencies_services_fk');
            $table->dropForeign('usercompetencies_users_user_id_fk');
        });

        Schema::table('updates_roles', function (Blueprint $table) {
            $table->dropForeign('updates_roles_ibfk_1');
            $table->dropForeign('updates_roles_ibfk_2');
        });

        Schema::table('training_subreports', function (Blueprint $table) {
            $table->dropForeign('fk_trainingreport_id');
        });

        Schema::table('training_services', function (Blueprint $table) {
            $table->dropForeign('services_companies_fk');
        });

        Schema::table('training_selection', function (Blueprint $table) {
            $table->dropForeign('training_selection_ibfk_1');
            $table->dropForeign('training_selection_training_id');
        });

        Schema::table('training_reports', function (Blueprint $table) {
            $table->dropForeign('fk_companies_company_id');
        });

        Schema::table('training_modules', function (Blueprint $table) {
            $table->dropForeign('training_modules_ibfk_1');
            $table->dropForeign('training_modules_ibfk_2');
        });

        Schema::table('training_logs', function (Blueprint $table) {
            $table->dropForeign('training_logs_ibfk_1');
        });

        Schema::table('training_levels', function (Blueprint $table) {
            $table->dropForeign('training_levels_ibfk_1');
        });

        Schema::table('training_group', function (Blueprint $table) {
            $table->dropForeign('training_group_companies_fk');
        });

        Schema::table('training_demand_users', function (Blueprint $table) {
            $table->dropForeign('training_demandusers_demand_fk');
            $table->dropForeign('training_demandusers_users_fk');
        });

        Schema::table('training_demand_levels', function (Blueprint $table) {
            $table->dropForeign('training_demandlevels_company_fk');
            $table->dropForeign('training_demandlevels_users_fk');
        });

        Schema::table('training_demand', function (Blueprint $table) {
            $table->dropForeign('training_demand_ibfk_1');
            $table->dropForeign('training_demand_ibfk_2');
        });

        Schema::table('training_credit_usage', function (Blueprint $table) {
            $table->dropForeign('fk_credit_usage_companies_company_id');
            $table->dropForeign('fk_credit_usage_trainings_training_id');
            $table->dropForeign('fk_credit_usage_users_user_id');
        });

        Schema::table('training_credit_purchase', function (Blueprint $table) {
            $table->dropForeign('fk_credit_purchase_companies_company_id');
            $table->dropForeign('fk_credit_purchase_users_user_id');
        });

        Schema::table('training_costs', function (Blueprint $table) {
            $table->dropForeign('training_costs_ibfk_1');
            $table->dropForeign('training_costs_ibfk_2');
        });

        Schema::table('training_cost_types', function (Blueprint $table) {
            $table->dropForeign('training_cost_types_ibfk_1');
        });

        Schema::table('training_categories', function (Blueprint $table) {
            $table->dropForeign('training_categories_companies_fk');
        });

        Schema::table('training', function (Blueprint $table) {
            $table->dropForeign('trainings_companies_fk');
            $table->dropForeign('training_ibfk_1');
        });

        Schema::table('trainers', function (Blueprint $table) {
            $table->dropForeign('trainers_companies_fk');
        });

        Schema::table('track_record_answer', function (Blueprint $table) {
            $table->dropForeign('track_recordanswer_ibfk_1');
        });

        Schema::table('track_record', function (Blueprint $table) {
            $table->dropForeign('track_record_ibfk_1');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign('tasks_ibfk_1');
        });

        Schema::table('subdepartments', function (Blueprint $table) {
            $table->dropForeign('subdepartments_companies_fk');
        });

        Schema::table('signers', function (Blueprint $table) {
            $table->dropForeign('signers_companies_fk');
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->dropForeign('fk_sections_company_company_id');
        });

        Schema::table('roles_routes', function (Blueprint $table) {
            $table->dropForeign('roles_routes_ibfk_1');
            $table->dropForeign('roles_routes_ibfk_2');
        });

        Schema::table('roles_permissions', function (Blueprint $table) {
            $table->dropForeign('roles_permissions_ibfk_1');
            $table->dropForeign('roles_permissions_ibfk_2');
        });

        Schema::table('roles_menus', function (Blueprint $table) {
            $table->dropForeign('roles_menus_ibfk_1');
            $table->dropForeign('roles_menus_ibfk_2');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign('reports_ibfk_1');
        });

        Schema::table('report_entries', function (Blueprint $table) {
            $table->dropForeign('report_entries_ibfk_1');
        });

        Schema::table('purchase_history', function (Blueprint $table) {
            $table->dropForeign('fk_purchasehistory_companies_company_id');
            $table->dropForeign('fk_purchasehistory_trainings_training_id');
            $table->dropForeign('fk_purchasehistory_users_user_id');
        });

        Schema::table('presentiel', function (Blueprint $table) {
            $table->dropForeign('fk_presentiel_company_company_id');
            $table->dropForeign('fk_presentiel_trainings_training_id');
        });

        Schema::table('modules', function (Blueprint $table) {
            $table->dropForeign('modules_companies_fk');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropForeign('locations_companies_fk');
        });

        Schema::table('live_readings', function (Blueprint $table) {
            $table->dropForeign('fk_training_training_id');
        });

        Schema::table('library_video_history', function (Blueprint $table) {
            $table->dropForeign('library_video_history_ibfk_1');
            $table->dropForeign('library_video_history_ibfk_2');
        });

        Schema::table('library_video', function (Blueprint $table) {
            $table->dropForeign('library_companies_fk');
            $table->dropForeign('library_departments_fk');
            $table->dropForeign('library_works_fk');
        });

        Schema::table('job_training_selection', function (Blueprint $table) {
            $table->dropForeign('job_training_selection_ibfk_1');
            $table->dropForeign('job_training_selection_training_id');
        });

        Schema::table('job_training_group', function (Blueprint $table) {
            $table->dropForeign('job_training_group_companies_fk');
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->dropForeign('groups_companies_fk');
        });

        Schema::table('forms', function (Blueprint $table) {
            $table->dropForeign('forms_employers_fk');
            $table->dropForeign('forms_ibfk_1');
        });

        Schema::table('form_fields', function (Blueprint $table) {
            $table->dropForeign('form_fields_ibfk_1');
        });

        Schema::table('external_training_folder', function (Blueprint $table) {
            $table->dropForeign('external_training_folder_ibfk_1');
        });

        Schema::table('etablissement', function (Blueprint $table) {
            $table->dropForeign('etablissement_ibfk_1');
            $table->dropForeign('etablissement_ibfk_2');
        });

        Schema::table('equipements', function (Blueprint $table) {
            $table->dropForeign('equipements_ibfk_1');
        });

        Schema::table('employers', function (Blueprint $table) {
            $table->dropForeign('employers_companies_fk');
        });

        Schema::table('employer_document', function (Blueprint $table) {
            $table->dropForeign('employer_document_ibfk_1');
            $table->dropForeign('employer_document_ibfk_2');
            $table->dropForeign('employer_document_ibfk_3');
            $table->dropForeign('employer_document_ibfk_4');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign('departments_companies_fk');
        });

        Schema::table('competency_cards', function (Blueprint $table) {
            $table->dropForeign('competency_card_company_fk');
            $table->dropForeign('fk_users_user_id');
            $table->dropForeign('fk_users_user_id_2');
        });

        Schema::table('competency', function (Blueprint $table) {
            $table->dropForeign('competency_companies_fk');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign('companies_ibfk_1');
        });

        Schema::table('assigned_training', function (Blueprint $table) {
            $table->dropForeign('assigned_training_ibfk_1');
        });

        Schema::table('answer', function (Blueprint $table) {
            $table->dropForeign('answer_ibfk_1');
        });

        Schema::table('admin_view_training', function (Blueprint $table) {
            $table->dropForeign('admin_view_training_ibfk_1');
        });

        Schema::table('admin_view', function (Blueprint $table) {
            $table->dropForeign('admin_view_companies_fk');
        });

        Schema::table('activities_presentiel', function (Blueprint $table) {
            $table->dropForeign('fk_activities_assigned_trainings');
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropForeign('activities_ibfk_1');
        });

        Schema::dropIfExists('works');

        Schema::dropIfExists('work_statuses');

        Schema::dropIfExists('work_cards');

        Schema::dropIfExists('visitor_registrations');

        Schema::dropIfExists('vehicles');

        Schema::dropIfExists('users_settings');

        Schema::dropIfExists('users_roles');

        Schema::dropIfExists('users_backup_20261119');

        Schema::dropIfExists('users_backup_20260929');

        Schema::dropIfExists('users_backup_20260730');

        Schema::dropIfExists('users_backup_20260721');

        Schema::dropIfExists('users');

        Schema::dropIfExists('user_training_queue');

        Schema::dropIfExists('user_training_modules');

        Schema::dropIfExists('user_training_job');

        Schema::dropIfExists('user_training_group');

        Schema::dropIfExists('user_training_backup_20260615');

        Schema::dropIfExists('user_training');

        Schema::dropIfExists('user_reports');

        Schema::dropIfExists('user_report_tasks');

        Schema::dropIfExists('user_inspections');

        Schema::dropIfExists('user_inspection_details');

        Schema::dropIfExists('user_groups');

        Schema::dropIfExists('user_forms');

        Schema::dropIfExists('user_competencies');

        Schema::dropIfExists('user_activity');

        Schema::dropIfExists('updates_roles');

        Schema::dropIfExists('updates');

        Schema::dropIfExists('training_subreports');

        Schema::dropIfExists('training_signers');

        Schema::dropIfExists('training_services');

        Schema::dropIfExists('training_selection');

        Schema::dropIfExists('training_result');

        Schema::dropIfExists('training_reports');

        Schema::dropIfExists('training_report_queues');

        Schema::dropIfExists('training_modules');

        Schema::dropIfExists('training_logs');

        Schema::dropIfExists('training_locations');

        Schema::dropIfExists('training_levels');

        Schema::dropIfExists('training_group_types');

        Schema::dropIfExists('training_group');

        Schema::dropIfExists('training_demand_users');

        Schema::dropIfExists('training_demand_levels');

        Schema::dropIfExists('training_demand');

        Schema::dropIfExists('training_credit_usage');

        Schema::dropIfExists('training_credit_purchase');

        Schema::dropIfExists('training_credit_exchange_rate');

        Schema::dropIfExists('training_costs');

        Schema::dropIfExists('training_cost_types');

        Schema::dropIfExists('training_categories');

        Schema::dropIfExists('training');

        Schema::dropIfExists('trainers');

        Schema::dropIfExists('trades');

        Schema::dropIfExists('track_record_answer');

        Schema::dropIfExists('track_record');

        Schema::dropIfExists('tools');

        Schema::dropIfExists('time_banks_groups');

        Schema::dropIfExists('time_banks');

        Schema::dropIfExists('teams');

        Schema::dropIfExists('tasks');

        Schema::dropIfExists('supervisors');

        Schema::dropIfExists('subjobs');

        Schema::dropIfExists('subdepartments');

        Schema::dropIfExists('sub_jobs');

        Schema::dropIfExists('strainer_operators');

        Schema::dropIfExists('signers');

        Schema::dropIfExists('settings');

        Schema::dropIfExists('sessions');

        Schema::dropIfExists('sections');

        Schema::dropIfExists('rules');

        Schema::dropIfExists('routes');

        Schema::dropIfExists('roles_routes');

        Schema::dropIfExists('roles_permissions');

        Schema::dropIfExists('roles_menus');

        Schema::dropIfExists('roles');

        Schema::dropIfExists('risks');

        Schema::dropIfExists('reports');

        Schema::dropIfExists('report_v2_configs');

        Schema::dropIfExists('report_entries');

        Schema::dropIfExists('r_lists');

        Schema::dropIfExists('purchase_history');

        Schema::dropIfExists('presentiel');

        Schema::dropIfExists('positions');

        Schema::dropIfExists('port_attach');

        Schema::dropIfExists('platforms');

        Schema::dropIfExists('place_of_birth');

        Schema::dropIfExists('personal_access_tokens');

        Schema::dropIfExists('permits');

        Schema::dropIfExists('permissions');

        Schema::dropIfExists('password_reset_tokens');

        Schema::dropIfExists('parkings');

        Schema::dropIfExists('notifications');

        Schema::dropIfExists('notes');

        Schema::dropIfExists('nomadis_staging');

        Schema::dropIfExists('modules');

        Schema::dropIfExists('menus_access');

        Schema::dropIfExists('menus_20241024');

        Schema::dropIfExists('menus');

        Schema::dropIfExists('meetings');

        Schema::dropIfExists('meeting_themes');

        Schema::dropIfExists('meeting_reports');

        Schema::dropIfExists('meeting_report_user');

        Schema::dropIfExists('meeting_report_theme');

        Schema::dropIfExists('meeting_activities');

        Schema::dropIfExists('mechanisms');

        Schema::dropIfExists('matricule');

        Schema::dropIfExists('logs');

        Schema::dropIfExists('lockouts_trades');

        Schema::dropIfExists('lockouts_notes');

        Schema::dropIfExists('lockouts');

        Schema::dropIfExists('lockout_verifications');

        Schema::dropIfExists('lockout_note_verification');

        Schema::dropIfExists('lockout_items');

        Schema::dropIfExists('lockout_history');

        Schema::dropIfExists('locations');

        Schema::dropIfExists('live_readings');

        Schema::dropIfExists('library_video_history');

        Schema::dropIfExists('library_video');

        Schema::dropIfExists('langs');

        Schema::dropIfExists('jobs_family');

        Schema::dropIfExists('jobs');

        Schema::dropIfExists('job_training_selection');

        Schema::dropIfExists('job_training_group_competency');

        Schema::dropIfExists('job_training_group');

        Schema::dropIfExists('job_batches');

        Schema::dropIfExists('itinerary_job_snapshot');

        Schema::dropIfExists('instructors');

        Schema::dropIfExists('instructions');

        Schema::dropIfExists('inspections');

        Schema::dropIfExists('inspection_non_conformities');

        Schema::dropIfExists('inspection_locations');

        Schema::dropIfExists('inspection_levels');

        Schema::dropIfExists('inspection_details');

        Schema::dropIfExists('inspection_components');

        Schema::dropIfExists('guide');

        Schema::dropIfExists('groups');

        Schema::dropIfExists('group_company');

        Schema::dropIfExists('general_document');

        Schema::dropIfExists('forms');

        Schema::dropIfExists('form_images');

        Schema::dropIfExists('form_fields');

        Schema::dropIfExists('form_field_types');

        Schema::dropIfExists('forbidden_routes');

        Schema::dropIfExists('failed_jobs');

        Schema::dropIfExists('external_training_folder');

        Schema::dropIfExists('evaluations');

        Schema::dropIfExists('etablissement');

        Schema::dropIfExists('equipements');

        Schema::dropIfExists('energies');

        Schema::dropIfExists('employers');

        Schema::dropIfExists('employer_document');

        Schema::dropIfExists('employe_category');

        Schema::dropIfExists('divisions');

        Schema::dropIfExists('devices');

        Schema::dropIfExists('device_icons');

        Schema::dropIfExists('departments');

        Schema::dropIfExists('control_ways');

        Schema::dropIfExists('contents');

        Schema::dropIfExists('competency_cards');

        Schema::dropIfExists('competency_backup');

        Schema::dropIfExists('competency');

        Schema::dropIfExists('companies');

        Schema::dropIfExists('categories');

        Schema::dropIfExists('cache_locks');

        Schema::dropIfExists('cache');

        Schema::dropIfExists('azure_email_domains');

        Schema::dropIfExists('azure_connections');

        Schema::dropIfExists('assigned_training_backup_20260615');

        Schema::dropIfExists('assigned_training');

        Schema::dropIfExists('api_clients');

        Schema::dropIfExists('answer');

        Schema::dropIfExists('admin_view_training');

        Schema::dropIfExists('admin_view');

        Schema::dropIfExists('activities_presentiel');

        Schema::dropIfExists('activities_backup_20260922_1800');

        Schema::dropIfExists('activities');
    }
};

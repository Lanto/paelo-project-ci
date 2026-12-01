<?php

use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\Training\ActivityController;
use App\Http\Controllers\Training\ActivityPresentielController;
use App\Http\Controllers\Training\AnswerController;
use App\Http\Controllers\Training\UserAssignController;
use App\Http\Controllers\Training\AssignedTrainingController;
use App\Http\Controllers\Training\FormController;
use App\Http\Controllers\Training\FormFieldController;
use App\Http\Controllers\Training\FormImageController;
use App\Http\Controllers\Training\JobTrainingController;
use App\Http\Controllers\Training\JobTrainingSelectionController;
use App\Http\Controllers\Training\ModuleController;
use App\Http\Controllers\Training\PresentielController;
use App\Http\Controllers\Training\ReportController;
use App\Http\Controllers\Training\TaskController;
use App\Http\Controllers\Training\TrainerController;
use App\Http\Controllers\Training\LiveReadingController;
use App\Http\Controllers\Training\ReportEntryController;
use App\Http\Controllers\Training\StatisticController;
use App\Http\Controllers\Training\TrainingCategoryController;
use App\Http\Controllers\Training\TrainingController;
use App\Http\Controllers\Training\TrainingCostController;
use App\Http\Controllers\Training\TrainingCostTypeController;
use App\Http\Controllers\Training\TrainingLevelController;
use App\Http\Controllers\Training\TrainingSignerController;
use App\Http\Controllers\Training\TrainingDemandController;
use App\Http\Controllers\Training\TrainingDemandLevelController;
use App\Http\Controllers\Training\TrainingGroupController;
use App\Http\Controllers\Training\TrainingPurchaseController;
use App\Http\Controllers\Training\TrainingReportController;
use App\Http\Controllers\Training\TrainingStatisticController;
use App\Http\Controllers\Training\TrainingSubReportController;
use App\Http\Controllers\Training\UserFormController;
use App\Http\Controllers\Training\UserGroupController;
use App\Http\Controllers\Training\UserReportController;
use App\Http\Controllers\Training\UserTrainingController;
use App\Http\Controllers\Training\UserTrainingQueueController;
use App\Http\Controllers\Training\UserTrainingJobController;
use App\Models\TrainingDemandLevel;
use Illuminate\Support\Facades\Route;

Route::middleware('auth', 'access')->prefix('{locale}')->group(function () {
    Route::prefix('presentiel')->group(function () {
        Route::get('/', [PresentielController::class, 'index'])
            ->name('presentiel.list');
        Route::get('/list/{is_archive}', [PresentielController::class, 'index'])
            ->name('presentiel.list.archive');
        Route::get('/to-schedule', [PresentielController::class, 'to_schedule'])
            ->name('presentiel.to-schedule');
        Route::get('/create', [PresentielController::class, 'create'])
            ->name('presentiel.create');
        Route::get('/view/{id}', [PresentielController::class, 'view'])
            ->name('presentiel.view');
        Route::match(['get', 'post'], '/complete/{id}', [PresentielController::class, 'complete'])
            ->name('presentiel.complete');
        Route::post('/', [PresentielController::class, 'store'])
            ->name('presentiel.store');
        Route::post('/trainee', [PresentielController::class, 'store_trainee'])
            ->name('presentiel.store-trainee');
        Route::post('/document', [PresentielController::class, 'store_document'])
            ->name('presentiel.store-document');
        Route::delete('/', [PresentielController::class, 'destroy'])
            ->name('presentiel.destroy');
        Route::delete('/trainee/{presentiel_id}', [PresentielController::class, 'destroy_trainee'])
            ->name('presentiel.destroy-trainee');
        Route::delete('/user-form/{presentiel_id}', [PresentielController::class, 'destroy_user_form'])
            ->name('presentiel.destroy-user-form');
        Route::delete('/delete_file/{filename}', [PresentielController::class, 'delete_file'])
            ->name('presentiel.file.delete');
        Route::post('/export-costs', [PresentielController::class, 'export_costs'])
            ->name('presentiel.export-costs');
        Route::post('/export-trainings', [PresentielController::class, 'export_trainings'])
            ->name('presentiel.export-trainings');
    });

    Route::prefix('training-cost')->group(function () {
        Route::get('/', [TrainingCostController::class, 'index'])
            ->name('training-cost.list');
        Route::get('/add', [TrainingCostController::class, 'add'])
            ->name('training-cost.add');
        Route::post('/', [TrainingCostController::class, 'store'])
            ->name('training-cost.store');
        Route::delete('/', [TrainingCostController::class, 'destroy'])
            ->name('training-cost.destroy');
    });

    Route::prefix('assign-groups')->group(function () {
        Route::get('/', [UserAssignController::class, 'groups'])
            ->name('assign-groups.list');
        Route::get('/maintenance', [UserAssignController::class, 'maintenance'])
            ->name('assign-groups.maintenance');
    });

    Route::prefix('activity-presentiel')->group(function () {
        Route::get('/', [ActivityPresentielController::class, 'index'])
            ->name('activity-presentiel.list');
        Route::get('/create', [ActivityPresentielController::class, 'create'])
            ->name('activity-presentiel.create');
        Route::get('/view/{id}', [ActivityPresentielController::class, 'view'])
            ->name('activity-presentiel.view');
        Route::post('/', [ActivityPresentielController::class, 'store'])
            ->name('activity-presentiel.store');
        Route::delete('/{presentiel_id}', [ActivityPresentielController::class, 'destroy'])
            ->name('activity-presentiel.destroy');
        Route::get('/done/{id}', [ActivityPresentielController::class, 'done'])
            ->name('activity-presentiel.done');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('activity-presentiel.get');
    });

    Route::prefix('activity')->group(function () {
        Route::get('/list/{assigned_training_id}', [ActivityController::class, 'index'])
            ->name('activity.list');
        Route::get('/create/{assigned_training_id}', [ActivityController::class, 'create'])
            ->name('activity.create');
        Route::get('/complete/{id}', [ActivityController::class, 'complete'])
            ->name('activity.complete');
        Route::post('/', [ActivityController::class, 'store'])
            ->name('activity.store');
        Route::delete('/{presentiel_id}', [ActivityController::class, 'destroy'])
            ->name('activity.destroy');
        Route::get('/upload/{id}', [ActivityController::class, 'upload'])
            ->name('activity.upload');
        Route::post('/store-upload', [ActivityController::class, 'store_upload'])
            ->name('activity.upload.store');
        Route::get('/get-full', [ActivityController::class, 'get'])
            ->name('activity.get-full');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('activity.get');
    });

    Route::prefix('assigned-training')->group(function () {
        Route::get('/attestation/{presentiel_id}/{assigned_training_id}', [AssignedTrainingController::class, 'attestation_remove'])
            ->name('assigned-training.attestation-remove');
        Route::post('/attestation', [AssignedTrainingController::class, 'attestation_update'])
            ->name('assigned-training.attestation-update');
        Route::get('/filter', [AssignedTrainingController::class, 'filter'])
            ->name('assigned-training.filter');
        Route::get('/result', [AssignedTrainingController::class, 'result'])
            ->name('assigned-training.result');
        Route::delete('/', [AssignedTrainingController::class, 'destroy'])
            ->name('assigned-training.destroy');
        Route::post('/', [AssignedTrainingController::class, 'store'])
            ->name('assigned-training.store');
        Route::get('/upload/{id}', [AssignedTrainingController::class, 'upload'])
            ->name('assigned-training.upload');
        Route::post('/store-upload', [AssignedTrainingController::class, 'store_upload'])
            ->name('assigned-training.upload.store');
        Route::get('/get-full', [AssignedTrainingController::class, 'get'])
            ->name('assigned-training.get-full');
        Route::get('/export-csv', [AssignedTrainingController::class, 'export_csv'])
            ->name('assigned-training.export-csv');
        Route::post('/export', [AssignedTrainingController::class, 'export_activity'])
            ->name('assigned-training.export-activity');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('assigned-training.get');
        Route::get('/documents', [AssignedTrainingController::class, 'documents'])
            ->name('assigned-training.documents');
        Route::post('/documents/delete', [AssignedTrainingController::class, 'delete_document'])
            ->name('assigned-training.document.delete');
    });

    Route::prefix('assign-users')->group(function () {
        Route::get('/', [UserAssignController::class, 'users'])
            ->name('assign-users.list');
        Route::get('/groups', [UserAssignController::class, 'groups'])
            ->name('training.user-assign.groups');
        Route::post('/groups', [UserAssignController::class, 'store'])
            ->name('training.user-assign.store');
        Route::get('/trainings', [UserAssignController::class, 'getTrainings'])
            ->name('training.user-assign.trainings');
        Route::get('/user-count', [UserAssignController::class, 'getUserCount'])
            ->name('training.user-assign.user-count');
        Route::get('/view/{id}', [UserAssignController::class, 'view'])
            ->name('assign-users.view');
    });

    Route::prefix('user-training')->group(function () {
        Route::get('/create/{user_id}/{category_id}', [UserTrainingController::class, 'create'])
            ->name('user-training.create');
        Route::post('/create', [UserTrainingController::class, 'store'])
            ->name('user-training.store');
        Route::get('/create-group/{user_id}/{category_id}', [UserTrainingController::class, 'create_group'])
            ->name('user-training.create-group');
        Route::get('/create-job-itinerary/{user_id}/{category_id}', [UserTrainingController::class, 'create_job_itinerary'])
            ->name('user-training.create-job-itinerary');
        Route::get('/create-department/{user_id}/{category_id}', [UserTrainingController::class, 'create_department'])
            ->name('user-training.create-department');
        Route::get('/create-department-group/{department_id}/{category_id}', [UserTrainingController::class, 'create_department_group'])
            ->name('user-training.create-department-group');
        Route::post('/create-other', [UserTrainingController::class, 'store_other'])
            ->name('user-training.store-other');
        Route::post('/store-department-group', [UserTrainingController::class, 'store_department_group'])
            ->name('user-training.store-department-group');
        Route::get('/view/{id}', [UserTrainingController::class, 'view'])
            ->name('user-training.view');
        Route::delete('/', [UserTrainingController::class, 'destroy'])
            ->name('user-training.destroy');
        Route::get('/view-attestation/{id}', [PDFController::class, 'user_training_attestation'])
            ->name('user-training.view-attestation');
        Route::get('/view-certification/{id}', [PDFController::class, 'user_training_certification'])
            ->name('user-training.view-certification');
        Route::get('/view-exam-sheet/{id}', [PDFController::class, 'user_training_exam_sheet'])
            ->name('user-training.view-exam-sheet');
        Route::get('/trainee/{id}', [UserTrainingController::class, 'trainee'])
            ->name('user-training.trainee');
        Route::get('/manage-trainee/{id}', [UserTrainingController::class, 'manageTrainee'])
            ->name('user-training.manage-trainee');
        Route::delete('/supervisor', [UserTrainingController::class, 'destroy_supervisor'])
            ->name('user-training.destroy-supervisor');
        Route::delete('/instructor', [UserTrainingController::class, 'destroy_instructor'])
            ->name('user-training.destroy-instructor');
        Route::post('/supervisor', [UserTrainingController::class, 'store_supervisor'])
            ->name('user-training.store-supervisor');
        Route::post('/instructor', [UserTrainingController::class, 'store_instructor'])
            ->name('user-training.store-instructor');

        Route::post('/assign', [UserTrainingController::class, 'assign'])
            ->name('user-training.assign');
        Route::post('/reassign', [UserTrainingController::class, 'reassign'])
            ->name('user-training.reassign');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('user-training.get');
        Route::get('/get-full', [UserTrainingController::class, 'get'])
            ->name('user-training.get-full');
        Route::get('/enable/{user_training_id}', [UserTrainingController::class, 'enable'])
            ->name('user-training.enable');
        Route::get('/disable/{user_training_id}', [UserTrainingController::class, 'disable'])
            ->name('user-training.disable');
        Route::post('/add-result', [UserTrainingController::class, 'add_result'])
            ->name('user-training.add-result');
        Route::post('/remove-result', [UserTrainingController::class, 'remove_result'])
            ->name('user-training.remove-result');
        Route::get('/add-result-module/{id}', [UserTrainingController::class, 'add_result_module'])
            ->name('user-training.add-result-module');
        Route::get('/create-user-group/{group_id}/{category_id}', [UserTrainingController::class, 'create_user_group'])
            ->name('user-training.create-user-group');
        Route::post('/store-user-group', [UserTrainingController::class, 'store_user_group'])
            ->name('user-training.store-user-group');
        Route::get('/select-training-group/{user_group_id}', [UserTrainingController::class, 'select_training_group'])
            ->name('user-training.select-training-group');
        Route::get('/create-user-training-group/{user_group_id}/{training_group_id}', [UserTrainingController::class, 'create_user_training_group'])
            ->name('user-training.create-user-training-group');
        Route::post('/store-user-training-group', [UserTrainingController::class, 'store_user_training_group'])
            ->name('user-training.store-user-training-group');
        Route::post('/store-user-training-group-direct', [UserTrainingController::class, 'storeUserTrainingGroup'])
            ->name('user-training.store-user-training-group-direct');
        Route::get('/create-employer-group/{employer_id}/{category_id}', [UserTrainingController::class, 'create_employer_group'])
            ->name('user-training.create-employer-group');
        Route::post('/store-employer-group', [UserTrainingController::class, 'store_employer_group'])
            ->name('user-training.store-employer-group');
        Route::get('/create-filters-group/{category_id}', [UserTrainingController::class, 'create_filters_group'])
            ->name('user-training.create-filters-group');
        Route::get('/test-filters-group/{category_id}', [UserTrainingController::class, 'test_filters_group'])
            ->name('user-training.test-filters-group');
        Route::post('/store-filters-group', [UserTrainingController::class, 'store_filters_group'])
            ->name('user-training.store-filters-group');
        Route::get('/select-training-group-filters', [UserTrainingController::class, 'select_training_group_filters'])
            ->name('user-training.select-training-group-filters');
        Route::post('/store-training-group-filters', [UserTrainingController::class, 'store_training_group_filters'])
            ->name('user-training.store-training-group-filters');
        Route::get('/create-job-itinerary-group/{group_id}/{category_id}', [UserTrainingController::class, 'create_job_itinerary_group'])
            ->name('user-training.create-job-itinerary-group');
        Route::post('/store-job-itinerary-group', [UserTrainingController::class, 'store_job_itinerary_group'])
            ->name('user-training.store-job-itinerary-group');
        Route::get('/create-job-itinerary-filters/{category_id}', [UserTrainingController::class, 'create_job_itinerary_filters'])
            ->name('user-training.create-job-itinerary-filters');
        Route::post('/store-job-itinerary-filters', [UserTrainingController::class, 'store_job_itinerary_filters'])
            ->name('user-training.store-job-itinerary-filters');
        Route::get('/select-job-itinerary/{user_group_id}', [UserTrainingController::class, 'select_job_itinerary'])
            ->name('user-training.select-job-itinerary');
        Route::get('/select-job-itinerary-filters', [UserTrainingController::class, 'select_job_itinerary_filters'])
            ->name('user-training.select-job-itinerary-filters');
        Route::post('/store-user-job-itinerary-direct', [UserTrainingController::class, 'store_user_job_itinerary_direct'])
            ->name('user-training.store-user-job-itinerary-direct');
        Route::post('/store-user-job-itinerary-filters-direct', [UserTrainingController::class, 'store_user_job_itinerary_filters_direct'])
            ->name('user-training.store-user-job-itinerary-filters-direct');
        Route::get('/retake-exam/{id}', [UserTrainingController::class, 'retake_exam'])
            ->name('user-training.retake-exam');
        Route::post('/attestation-module', [UserTrainingController::class, 'atestation_module'])
            ->name('user-training.attestation-module');
        Route::post('/save-signature', [UserTrainingController::class, 'save_signature'])
            ->name('user-training.save-signature');

        Route::get('/upload/{id}', [UserTrainingController::class, 'upload'])
            ->name('user-training.upload');
        Route::post('/store-upload', [UserTrainingController::class, 'store_upload'])
            ->name('user-training.upload.store');
        Route::post('/bulk-action', [UserTrainingController::class, 'bulk_action'])
            ->name('user-training.bulk-action');

        Route::get('/expired/{type?}', [UserTrainingController::class, 'expired'])
            ->name('user-training.expired');
    });

    Route::prefix('user-training-queue')->group(function () {
        Route::get('/', [UserTrainingQueueController::class, 'index'])
            ->name('user-training-queue.index');
        Route::post('/cancel', [UserTrainingQueueController::class, 'cancel'])
            ->name('user-training-queue.cancel');
        Route::post('/cancel-all', [UserTrainingQueueController::class, 'cancelAll'])
            ->name('user-training-queue.cancel-all');
        Route::post('/update-dates', [UserTrainingQueueController::class, 'updateDates'])
            ->name('user-training-queue.update-dates');
    });

    Route::prefix('user-form')->group(function () {
        Route::get('/create/presentiel/{assigned_training_id}', [UserFormController::class, 'create_presentiel'])
            ->name('user-form.create-presentiel');
        Route::get('/create/{user_id}/{category_id}', [UserFormController::class, 'create'])
            ->name('user-form.create');
        Route::get('/fill/{form_id}', [UserFormController::class, 'fill'])
            ->name('user-form.fill');
        Route::get('/view/assigned-training/{assigned_training_id}', [UserFormController::class, 'view'])
            ->name('user-form.view-form');
        Route::get('/view/{user_form_id}', [UserFormController::class, 'view'])
            ->name('user-form.view-form-id');
        Route::get('/edit/assigned-training/{assigned_training_id}', [UserFormController::class, 'edit'])
            ->name('user-form.edit-form');
        Route::get('/edit/{user_form_id}', [UserFormController::class, 'edit'])
            ->name('user-form.edit-form-id');
        Route::get('/edit/presentiel/{presentiel_id}/{user_id}', [UserFormController::class, 'edit'])
            ->name('user-form.edit-form-presentiel');
        Route::post('/presentiel', [UserFormController::class, 'store_presentiel'])
            ->name('user-form.store-presentiel');
        Route::post('/fill', [UserFormController::class, 'store_fill'])
            ->name('user-form.store-fill');
        Route::post('/', [UserFormController::class, 'store'])
            ->name('user-form.store');
        Route::delete('/', [UserFormController::class, 'destroy'])
            ->name('user-form.destroy');
        Route::delete('/{id}', [UserFormController::class, 'destroy'])
            ->name('user-form.destroy-id');
        Route::get('/archive/{id}', [UserFormController::class, 'archive'])
            ->name('user-form.archive');
        Route::get('/unarchive/{id}', [UserFormController::class, 'unarchive'])
            ->name('user-form.unarchive');
        Route::get('/presentiel/{presentiel_id}/{user_id}', [UserFormController::class, 'edit'])
            ->name('user-form.presentiel');
        Route::get('/list/{user_id}/{presentiel_id}', [UserFormController::class, 'list'])
            ->name('user-form.list');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('user-form.get');
        Route::get('/enable/{id}', [UserFormController::class, 'enable'])
            ->name('user-form.enable');
        Route::get('/disable/{id}', [UserFormController::class, 'disable'])
            ->name('user-form.disable');
        Route::get('/print/{user_form_id}', [PDFController::class, 'user_form_print'])
            ->name('user-form.print');
    });

    Route::prefix('user-report')->group(function () {
        Route::get('/create/{user_id}/{category_id}', [UserReportController::class, 'create'])
            ->name('user-report.create');
        Route::get('/view/{id}', [UserReportController::class, 'view'])
            ->name('user-report.view');
        Route::post('/', [UserReportController::class, 'store'])
            ->name('user-report.store');
        Route::delete('/', [UserReportController::class, 'destroy'])
            ->name('user-report.destroy');
        Route::get('/enable/{id}', [UserReportController::class, 'enable'])
            ->name('user-report.enable');
        Route::get('/disable/{id}', [UserReportController::class, 'disable'])
            ->name('user-report.disable');
    });

    Route::prefix('training')->group(function () {
        Route::get('/', [TrainingController::class, 'index'])
            ->name('training.index');
        Route::get('/archive/{is_archived}', [TrainingController::class, 'index'])
            ->name('training.index.full');
        Route::get('/group/{group_company_id?}', [TrainingController::class, 'index'])
            ->name('training.index.group.company');
        Route::get('/create/{category_id}', [TrainingController::class, 'create'])
            ->name('training.create');
        Route::get('/create/{category_id}/{procedure}', [TrainingController::class, 'create'])
            ->name('training.create.procedure');
        Route::post('/', [TrainingController::class, 'store'])
            ->name('training.store');
        Route::get('/{training}/edit', [TrainingController::class, 'edit'])
            ->name('training.edit');
        Route::get('/{training}/view', [TrainingController::class, 'view'])
            ->name('training.view');
        Route::delete('/', [TrainingController::class, 'destroy'])
            ->name('training.destroy');
        Route::post('/select', [TrainingController::class, 'module_select'])
            ->name('training.module.select');
        Route::post('/duplicate-module', [TrainingController::class, 'module_duplicate'])
            ->name('training.module.duplicate');
        Route::delete('/delete_file/{training_id}/{filename}', [TrainingController::class, 'delete_file'])
            ->where('filename', '[^/]+')
            ->name('training.file.delete');
        Route::post('/disable', [TrainingController::class, 'disable'])
            ->name('training.disable');
        Route::post('/enable', [TrainingController::class, 'enable'])
            ->name('training.enable');
        Route::get('/enable/{training}', [TrainingController::class, 'enable_get'])
            ->name('training.enable.get');
        Route::post('/archive', [TrainingController::class, 'archive'])
            ->name('training.archive');
        Route::post('/unarchive', [TrainingController::class, 'unarchive'])
            ->name('training.unarchive');
        Route::get('/log', [TrainingController::class, 'log'])
            ->name('training.log-list');
        Route::get('/preview/{training}/{module?}/{task?}', [TrainingController::class, 'preview'])
            ->name('training.preview');
        Route::get('/import', [TrainingController::class, 'import'])
            ->name('training.import');
        Route::get('/import-online-users', [TrainingController::class, 'importOnlineUsers'])
            ->name('training.import-online-users');
        Route::get('/import-presentiel-trainings', [TrainingController::class, 'importPresentielTrainings'])
            ->name('training.import-presentiel-trainings');
        Route::get('/copy', [TrainingController::class, 'copy'])
            ->name('training.copy');
        Route::get('/get-trainings', [TrainingController::class, 'getTrainings'])
            ->name('training.get-trainings');
        Route::post('/import-handle', [TrainingController::class, 'importHandle'])
            ->name('training.import-handle');
        Route::post('/import-online-users-handle', [TrainingController::class, 'importOnlineUsersHandle'])
            ->name('training.import-online-users-handle');
        Route::post('/import-presentiel-trainings-handle', [TrainingController::class, 'importPresentielTrainingsHandle'])
            ->name('training.import-presentiel-trainings-handle');
        Route::post('/copy-handle', [TrainingController::class, 'copyHandle'])
            ->name('training.copy-handle');
        Route::put('/{id}', [TrainingController::class, 'update'])
            ->name('training.update');
        Route::post('/duplicate', [TrainingController::class, 'duplicate'])
            ->name('training.duplicate');
    });

    Route::prefix('form')->group(function () {
        Route::get('/create/{category_id}', [FormController::class, 'create'])
            ->name('form.create');
        Route::post('/', [FormController::class, 'store'])
            ->name('form.store');
        Route::get('/{id}/edit', [FormController::class, 'edit'])
            ->name('form.edit');
        Route::put('/{id}', [FormController::class, 'update'])
            ->name('form.update');
        Route::delete('/', [FormController::class, 'destroy'])
            ->name('form.destroy');
        Route::get('/view/{id}', [FormController::class, 'view'])
            ->name('form.view');
        Route::post('/archive', [FormController::class, 'archive'])
            ->name('form.archive');
        Route::post('/unarchive', [FormController::class, 'unarchive'])
            ->name('form.unarchive');
    });

    Route::prefix('form-field')->group(function () {
        Route::get('/create/{form_id}', [FormFieldController::class, 'create'])
            ->name('form-field.create');
        Route::get('/edit/{form_id}/{id}', [FormFieldController::class, 'edit'])
            ->name('form-field.edit');
        Route::post('/', [FormFieldController::class, 'store'])
            ->name('form-field.store');
        Route::delete('/{form_id}', [FormFieldController::class, 'destroy'])
            ->name('form-field.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('form-field.get');
        Route::post('/order', [FormFieldController::class, 'update_order'])
            ->name('form-field.update.order');
    });

    Route::prefix('form-image')->group(function () {
        Route::get('/{form_id}', [FormImageController::class, 'index'])
            ->name('form-image.index');
        Route::post('/', [FormImageController::class, 'store'])
            ->name('form-image.store');
        Route::delete('/{form_id}', [FormImageController::class, 'destroy'])
            ->name('form-image.destroy');
    });

    Route::prefix('report')->group(function () {
        Route::get('/create', [ReportController::class, 'create'])
            ->name('report.create');
        Route::post('/', [ReportController::class, 'store'])
            ->name('report.store');
        Route::get('/{id}/edit', [ReportController::class, 'edit'])
            ->name('report.edit');
        Route::put('/{id}', [ReportController::class, 'update'])
            ->name('report.update');
        Route::get('/view/{id}', [ReportController::class, 'view'])
            ->name('report.view');
        Route::delete('/', [ReportController::class, 'destroy'])
            ->name('report.destroy');
        Route::post('/archive', [ReportController::class, 'archive'])
            ->name('report.archive');
        Route::post('/unarchive', [ReportController::class, 'unarchive'])
            ->name('report.unarchive');
    });

    Route::prefix('report-entry')->group(function () {
        Route::get('/create/{report_id}', [ReportEntryController::class, 'create'])
            ->name('report-entry.create');
        Route::get('/edit/{report_id}/{id}', [ReportEntryController::class, 'edit'])
            ->name('report-entry.edit');
        Route::post('/', [ReportEntryController::class, 'store'])
            ->name('report-entry.store');
        Route::delete('/{report_id}', [ReportEntryController::class, 'destroy'])
            ->name('report-entry.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('report-entry.get');
        Route::post('/order', [ReportEntryController::class, 'update_order'])
            ->name('report-entry.update.order');
        Route::get('/move/{type}/{id}', [ReportEntryController::class, 'move'])
            ->name('report-entry.move');
    });

    Route::prefix('module')->group(function () {
        Route::get('/create', [ModuleController::class, 'create'])
            ->name('module.create');
        Route::post('/', [ModuleController::class, 'store'])
            ->name('module.store');
        Route::get('/{id}/edit', [ModuleController::class, 'edit'])
            ->name('module.edit');
        Route::put('/{id}', [ModuleController::class, 'update'])
            ->name('module.update');
        Route::delete('/{training_id}', [ModuleController::class, 'destroy'])
            ->name('module.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('module.get');
        Route::post('/order', [ModuleController::class, 'update_order'])
            ->name('module.update.order');
        Route::get('/{module}/view/{training}', [ModuleController::class, 'view'])
            ->name('module.view');
    });

    Route::prefix('task')->group(function () {
        Route::get('/{training}/{module}/create', [TaskController::class, 'create'])
            ->name('task.create');
        Route::post('/', [TaskController::class, 'store'])
            ->name('task.store');
        Route::get('/edit/{training}/{module}/{task}', [TaskController::class, 'edit'])
            ->name('task.edit');
        Route::put('/{id}', [TaskController::class, 'update'])
            ->name('task.update');
        Route::delete('/{module_id}/{training_id}', [TaskController::class, 'destroy'])
            ->name('task.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('task.get');
        Route::post('/order', [TaskController::class, 'update_order'])
            ->name('task.update.order');
        Route::get('/view/{training}/{module}/{task}', [TaskController::class, 'view'])
            ->name('task.view');
        Route::get('/question/{training}/{module}/{task}', [TaskController::class, 'question'])
            ->name('task.question.create');
        Route::post('/question', [TaskController::class, 'question_store'])
            ->name('task.question.store');
    });

    Route::prefix('answer')->group(function () {
        Route::get('/{training}/{module}/{task}', [AnswerController::class, 'index'])
            ->name('answer.index');
        Route::delete('/{training_id}/{module_id}/{task_id}', [AnswerController::class, 'destroy'])
            ->name('answer.destroy');
        Route::post('/complete', [AnswerController::class, 'complete'])
            ->name('answer.complete');
        Route::get('/create/{training}/{module}/{task}', [AnswerController::class, 'create'])
            ->name('answer.create');
        Route::get('/edit/{training}/{module}/{task}/{answer}', [AnswerController::class, 'edit'])
            ->name('answer.edit');
        Route::post('/', [AnswerController::class, 'store'])
            ->name('answer.store');
    });

    Route::prefix('trainer')->group(function () {
        Route::get('/', [TrainerController::class, 'index'])
            ->name('trainer.list');
        Route::post('/', [TrainerController::class, 'store'])
            ->name('trainer.store');
        Route::delete('/', [TrainerController::class, 'destroy'])
            ->name('trainer.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('trainer.get');
    });

    Route::prefix('training-category')->group(function () {
        Route::get('/', [TrainingCategoryController::class, 'index'])
            ->name('training-category.list');
        Route::post('/', [TrainingCategoryController::class, 'store'])
            ->name('training-category.store');
        Route::delete('/', [TrainingCategoryController::class, 'destroy'])
            ->name('training-category.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('training-category.get');
    });

    /*
    Route::prefix('training_catalogue')->group(function ()
    {
        Route::get('/', [TrainingCatalogueController::class, 'index'])
            ->name('training_catalogue.list');
        Route::post('/', [TrainingCatalogueController::class, 'store'])
            ->name('training_catalogue.store');
        Route::delete('/', [TrainingCatalogueController::class, 'destroy'])
            ->name('training_catalogue.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('training_catalogue.get');

    });
    */

    Route::prefix('api/trainings')->group(function () {
        Route::get('/by-category/{category_id}', [TrainingController::class, 'get_by_category'])
            ->name('trainings.get-by-category');
    });

    Route::prefix('training-cost-type')->group(function () {
        Route::get('/', [TrainingCostTypeController::class, 'index'])
            ->name('training-cost-type.list');
        Route::post('/', [TrainingCostTypeController::class, 'store'])
            ->name('training-cost-type.store');
        Route::delete('/', [TrainingCostTypeController::class, 'destroy'])
            ->name('training-cost-type.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('training-cost-type.get');
    });

    Route::prefix('training-level')->group(function () {
        Route::get('/', [TrainingLevelController::class, 'index'])
            ->name('training-level.list');
        Route::post('/', [TrainingLevelController::class, 'store'])
            ->name('training-level.store');
        Route::delete('/', [TrainingLevelController::class, 'destroy'])
            ->name('training-level.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('training-level.get');
    });

    Route::prefix('training-signer')->group(function () {
        Route::get('/', [TrainingSignerController::class, 'index'])
            ->name('training-signer.list');
        Route::get('/create', [TrainingSignerController::class, 'create'])
            ->name('training-signer.create');
        Route::post('/', [TrainingSignerController::class, 'store'])
            ->name('training-signer.store');
        Route::post('/company-signer', [TrainingSignerController::class, 'updateCompanySigner'])
            ->name('training-signer.company-signer.store');
        Route::delete('/', [TrainingSignerController::class, 'destroy'])
            ->name('training-signer.destroy');
    });

    Route::prefix('job-training')->group(function () {
        Route::get('/', [JobTrainingController::class, 'index'])
            ->name('job-training.list');
        Route::post('/', [JobTrainingController::class, 'store'])
            ->name('job-training.store');
        Route::delete('/', [JobTrainingController::class, 'destroy'])
            ->name('job-training.destroy');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('job-training.get');
        Route::get('/{id}/view', [JobTrainingController::class, 'view'])
            ->name('job-training.view');
        Route::post('/select', [JobTrainingController::class, 'training_select'])
            ->name('job-training.training.select');
        Route::delete('{id}/detach', [JobTrainingController::class, 'training_detach'])
            ->name('job-training.training.detach');
        Route::post('/competency-select', [JobTrainingController::class, 'competency_select'])
            ->name('job-training.competency.select');
        Route::delete('{id}/competency-detach', [JobTrainingController::class, 'competency_detach'])
            ->name('job-training.competency.detach');
    });

    Route::prefix('user-training-job')->group(function () {
        Route::delete('/{user_id}', [UserTrainingJobController::class, 'destroy'])
            ->name('user-training-job.destroy');
    });

    Route::prefix('training-demand')->group(function () {
        Route::get('/', [TrainingDemandController::class, 'index'])
            ->name('training-demand.list');
        Route::get('/all-closed/{is_closed}', [TrainingDemandController::class, 'index'])
            ->name('training-demand.list-closed');
        Route::get('/create', [TrainingDemandController::class, 'create'])
            ->name('training-demand.create');
        Route::get('/create/{training_id}/{presentiel_id}', [TrainingDemandController::class, 'create'])
            ->name('training-demand.create-calendar');
        Route::get('/view', [TrainingDemandController::class, 'view'])
            ->name('training-demand.view');
        Route::get('/edit', [TrainingDemandController::class, 'edit'])
            ->name('training-demand.edit');
        Route::post('/close', [TrainingDemandController::class, 'close'])
            ->name('training-demand.close');
        Route::post('/', [TrainingDemandController::class, 'store'])
            ->name('training-demand.store');
        Route::delete('/', [TrainingDemandController::class, 'destroy'])
            ->name('training-demand.destroy');
        Route::get('/training-list', [TrainingDemandController::class, 'training_list'])
            ->name('training-demand.training-list');
        Route::get('/export/{type}', [TrainingDemandController::class, 'export'])
            ->name('training-demand.export');
    });

    Route::prefix('training-demand-level')->group(function () {
        Route::get('/', [TrainingDemandLevelController::class, 'index'])
            ->name('training-demand-level.list');
        Route::get('/create/{level}', [TrainingDemandLevelController::class, 'create'])
            ->name('training-demand-level.create');
        Route::post('/', [TrainingDemandLevelController::class, 'store'])
            ->name('training-demand-level.store');
        Route::delete('/', [TrainingDemandLevelController::class, 'destroy'])
            ->name('training-demand-level.destroy');
        Route::post('/step_notification', [TrainingDemandLevelController::class, 'store_step_notification'])
            ->name('training-demand-level.store-step-notification');
    });

    Route::prefix('training-group')->group(function () {
        Route::get('/', [TrainingGroupController::class, 'index'])
            ->name('training-group.list');
        Route::get('/create', [TrainingGroupController::class, 'create'])
            ->name('training-group.create');
        Route::get('/copy', [TrainingGroupController::class, 'copy'])
            ->name('training-group.copy');
        Route::post('/', [TrainingGroupController::class, 'store'])
            ->name('training-group.store');
        Route::delete('/', [TrainingGroupController::class, 'destroy'])
            ->name('training-group.destroy');
        Route::get('/view/{id}', [TrainingGroupController::class, 'view'])
            ->name('training-group.view');
        Route::post('/select', [TrainingGroupController::class, 'training_select'])
            ->name('training-group.training.select');
        Route::delete('/detach/{id}', [TrainingGroupController::class, 'training_detach'])
            ->name('training-group.training.detach');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('training-group.get');
    });

    Route::prefix('user-group')->group(function () {
        Route::get('/', [UserGroupController::class, 'index'])
            ->name('user-group.list');
        Route::post('/', [UserGroupController::class, 'store'])
            ->name('user-group.store');
        Route::delete('/', [UserGroupController::class, 'destroy'])
            ->name('user-group.destroy');
        Route::get('/view/{id}', [UserGroupController::class, 'view'])
            ->name('user-group.view');
        Route::post('/users', [UserGroupController::class, 'store_users'])
            ->name('user-group.store-users');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('user-group.get');
    });

    Route::prefix('training-report')->group(function () {
        Route::get('/', [TrainingReportController::class, 'index'])
            ->name('training-report.list');
        Route::get('/view/{id}', [TrainingReportController::class, 'view'])
            ->name('training-report.view');
        Route::get('/create', [TrainingReportController::class, 'create'])
            ->name('training-report.create');
        Route::get('/edit/{id}', [TrainingReportController::class, 'edit'])
            ->name('training-report.edit');
        Route::post('/', [TrainingReportController::class, 'store'])
            ->name('training-report.store');
        Route::delete('/', [TrainingReportController::class, 'destroy'])
            ->name('training-report.destroy');
        Route::get('/generate/{id}', [TrainingReportController::class, 'generate'])
            ->name('training-report.generate');
    });

    Route::prefix('training-subreport')->group(function () {
        Route::get('/create/{training_report_id}', [TrainingSubReportController::class, 'create'])
            ->name('training-subreport.create');
        Route::get('/edit/{id}', [TrainingSubReportController::class, 'edit'])
            ->name('training-subreport.edit');
        Route::post('/', [TrainingSubReportController::class, 'store'])
            ->name('training-subreport.store');
        Route::delete('/', [TrainingSubReportController::class, 'destroy'])
            ->name('training-subreport.destroy');
        Route::post('/order', [TrainingSubReportController::class, 'update_order'])
            ->name('training-subreport.update.order');
    });

    Route::get('/users/counter', [StatisticController::class, 'counter'])
        ->name('statistic.users.counter');
    Route::get('/users/counter/result', [StatisticController::class, 'counter_result'])
        ->name('statistic.users.counter.result');
    Route::get('/users/counter/export', [StatisticController::class, 'counter_export'])
        ->name('statistic.users.counter.export');
    Route::get('/users/stats', [StatisticController::class, 'stats'])
        ->name('statistic.users.stats');
    Route::get('/user-training/result', [StatisticController::class, 'user_training_result'])
        ->name('statistic.user-training.result');
    Route::get('/user-training/export', [StatisticController::class, 'user_training_export'])
        ->name('statistic.user-training.export');
    Route::get('/user-form/result', [StatisticController::class, 'user_form_result'])
        ->name('statistic.user-form.result');
    Route::get('/user-form/export', [StatisticController::class, 'user_form_export'])
        ->name('statistic.user-form.export');
    Route::get('training-group/export', [StatisticController::class, 'training_group_export'])
        ->name('statistic.training-group.export');
    Route::get('/job-training/export', [StatisticController::class, 'job_training_export'])
        ->name('statistic.job-training.export');

    /*
    Route::prefix('trainings')->group(function () {
        Route::match(['get', 'post'], '/live_reading', [TrainingController::class, 'live_reading'])
            ->name('trainings.live_reading');

        Route::get('/get-by-category/{category_id}', [TrainingController::class, 'get_by_category'])
            ->name('trainings.get-by-category');

        Route::match(['get', 'post'], '/select-trainee/{category_id}/{training_id}', [TrainingController::class, 'select_trainee'])
            ->name('trainings.select-trainee');

        Route::get('/live-reading/{training_id}/{members}', [UserTrainingController::class, 'liveReading'])
            ->name('trainings.live-reading');
    });
    */

    Route::prefix('/trainings/live-reading')->group(function () {
        Route::match(['get', 'post'], '/', [LiveReadingController::class, 'index'])
            ->name('training.live-reading.index');
        Route::get('/export/{format}', [LiveReadingController::class, 'export'])
            ->whereIn('format', ['csv', 'xlsx'])
            ->name('training.live-reading.export');
        Route::get('/select-trainees/{training_id}', [LiveReadingController::class, 'select_trainees'])
            ->name('training.live-reading.select-trainees');
        Route::post('/select-trainees', [LiveReadingController::class, 'store_temporary'])
            ->name('training.live-reading.select-trainees.store-temporary');
        Route::get('/attestation/{id}', [LiveReadingController::class, 'attestation'])
            ->name('training.live-reading.attestation');
        Route::delete('/', [LiveReadingController::class, 'destroy'])
            ->name('training.live-reading.destroy');
        Route::get('/upload/{id}', [LiveReadingController::class, 'upload'])
            ->name('training.live-reading.upload');
        Route::post('/store-upload', [LiveReadingController::class, 'store_upload'])
            ->name('training.live-reading.upload.store');
        Route::get('/resume/{id}', [LiveReadingController::class, 'resume'])
            ->name('training.live-reading.resume');
        Route::post('/scan-qrcode', [LiveReadingController::class, 'scan_qrcode'])
            ->name('training.live-reading.scan-qrcode');
        /*
        Route::post('/', [LiveReadingController::class, 'store'])
            ->name('training-live-reading.store');
        Route::get('/get', [AppController::class, 'get_object'])
            ->name('training-live-reading.get');
        */
    });

    Route::prefix('trainings/reminder')->group(function () {
        Route::get('/create', [UserTrainingController::class, 'create_reminder'])
            ->name('training-reminder.create');
        Route::post('/store', [UserTrainingController::class, 'store_reminder'])
            ->name('training-reminder.store');
        Route::get('/get-filtered-users', [UserTrainingController::class, 'getFilteredUsers'])
            ->name('training-reminder.get-filtered-users');
    });

    Route::prefix('training-purchase')->group(function () {
        Route::get('/', [TrainingPurchaseController::class, 'index'])
            ->name('training-purchase.index');
        Route::delete('/', [TrainingPurchaseController::class, 'destroy'])
            ->name('training-purchase.destroy');
        Route::get('/history-adding-credit', [TrainingPurchaseController::class, 'history_adding_credits'])
            ->name('training-purchase.history-adding-credit');
        Route::post('/request-quote-credits', [TrainingPurchaseController::class, 'request_quote_credits'])
            ->name('training-purchase.request-quote-credits');
        Route::post('/credi-purchase', [TrainingPurchaseController::class, 'store_credit_purchase'])
            ->name('training-purchase.store');
        Route::post('/add-credits', [TrainingPurchaseController::class, 'add_credits'])
            ->name('training-purchase.add-credits');
        Route::post('/confirm-payment', [TrainingPurchaseController::class, 'confirm_payment'])
            ->name('training-purchase.confirm-payment');
        Route::delete('/destroy-payment', [TrainingPurchaseController::class, 'destroy_payment'])
            ->name('training-purchase.destroy-payment');
        Route::get('/select-trainees', [TrainingPurchaseController::class, 'select_trainees'])
            ->name('training-purchase.select-trainees');
        Route::post('/select-trainees', [TrainingPurchaseController::class, 'store_trainees'])
            ->name('training-purchase.select-trainees.store');
    });

    Route::prefix('statistics')->group(function () {
        Route::get('/trainings', [TrainingStatisticController::class, 'index'])
            ->name('statistic-training.index');
    });

    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])
            ->name('notifications.index');
        Route::get('/create', [NotificationController::class, 'create'])
            ->name('notifications.create');
        Route::post('/', [NotificationController::class, 'store'])
            ->name('notifications.store');
        Route::delete('/selected', [NotificationController::class, 'destroySelected'])
            ->name('notifications.destroy-selected');
        Route::get('/{notification}/edit', [NotificationController::class, 'edit'])
            ->name('notifications.edit');
        Route::put('/{notification}', [NotificationController::class, 'update'])
            ->name('notifications.update');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])
            ->name('notifications.destroy');
    });
});

// ─── Rapport de formation V2 ─────────────────────────────────────────────────
use App\Http\Controllers\Training\TrainingReportV2Controller;

Route::middleware(['auth', 'access'])->prefix('{locale}')->group(function () {
    Route::prefix('rapport-v2')->group(function () {
        Route::get('/choix', [TrainingReportV2Controller::class, 'choice'])
            ->name('reporting-v2.choice');
        Route::get('/builder', [TrainingReportV2Controller::class, 'builder'])
            ->name('reporting-v2.builder');
        Route::post('/generer', [TrainingReportV2Controller::class, 'generate'])
            ->name('reporting-v2.generate');
        Route::get('/generer', function ($locale) {
            return redirect()->route('reporting-v2.builder', ['locale' => $locale]);
        });
        Route::post('/exporter', [TrainingReportV2Controller::class, 'export'])
            ->name('reporting-v2.export');
        Route::post('/exporter-csv', [TrainingReportV2Controller::class, 'exportCsv'])
            ->name('reporting-v2.export-csv');
        Route::post('/exporter-excel', [TrainingReportV2Controller::class, 'exportExcel'])
            ->name('reporting-v2.export-excel');
        Route::post('/sauvegarder', [TrainingReportV2Controller::class, 'save'])
            ->name('reporting-v2.save');
        Route::get('/charger/{id}', [TrainingReportV2Controller::class, 'load'])
            ->name('reporting-v2.load');
        Route::get('/modifier/{id}', [TrainingReportV2Controller::class, 'edit'])
            ->name('reporting-v2.edit');
        Route::delete('/supprimer/{id}', [TrainingReportV2Controller::class, 'destroy'])
            ->name('reporting-v2.destroy');
        Route::get('/assignations/{trainingId}', [TrainingReportV2Controller::class, 'assignmentDetails'])
            ->name('reporting-v2.assignment-details');
        Route::get('/assignations/{trainingId}/export', [TrainingReportV2Controller::class, 'exportAssignmentDetails'])
            ->name('reporting-v2.export-assignment-details');
    });
});

<?php

use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Clasify_Organise\EmployerController;
use App\Http\Controllers\Clasify_Organise\LocationController;
use App\Http\Controllers\Clasify_Organise\TraininglocationController;
use App\Http\Controllers\Clasify_Organise\DepartmentController;
use App\Http\Controllers\Clasify_Organise\SubdepartmentController;
use App\Http\Controllers\Clasify_Organise\WorkController;
use App\Http\Controllers\Clasify_Organise\SectionController;
use App\Http\Controllers\Clasify_Organise\TeamController;
use App\Http\Controllers\Clasify_Organise\EmployeCategoryController;
use App\Http\Controllers\Clasify_Organise\PlaceOfBirthController;
use App\Http\Controllers\Clasify_Organise\PortOfRegistryController;
use App\Http\Controllers\Clasify_Organise\WorkStatusController;
use App\Http\Controllers\CompetencyCards\CompetencyCardsController;
use App\Http\Controllers\CompetencyCards\CompetencyUserController;
use App\Http\Controllers\CompetencyCards\CompetencyServiceController;
use App\Http\Controllers\CompetencyCards\CompetencyCardsRequestController;
use App\Http\Controllers\CompetencyCards\CompetencyUserViewController;
use App\Http\Controllers\Clasify_Organise\SubjobController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MeetingActivityController;
use App\Http\Controllers\Clasify_Organise\EquipmentController;
use App\Http\Controllers\Clasify_Organise\JobFamilyController;
use App\Http\Controllers\MeetingThemeController;
use App\Http\Controllers\Training\TrainingSignerController;

use Illuminate\Support\Facades\Route;


// users
Route::middleware('auth', 'access')->group(function () {
    // user
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/users/list/{is_temporary}', [UserController::class, 'index'])->name('users.index');
        Route::get('/management/users/list/{id}', [UserController::class, 'list'])->name('users.list');
        Route::get('/management/users/employee-list', [UserController::class, 'employeeList'])->name('users.employee-list');
        Route::get('/management/users/deactivate-employee/{id}', [UserController::class, 'deactivateEmployee'])->name('users.deactivate-employee');
        Route::get('/management/users/contractorcreate', [UserController::class, 'contractorcreate'])->name('users.contractorcreate');
        Route::post('/management/users/contractorcreate', [UserController::class, 'contractorcreate'])->name('users.contractorcreate');
        Route::post('/management/users/search', [UserController::class, 'search'])->name('users.search');
        Route::get('/management/users/view/{id}', [UserController::class, 'view'])->name('users.view');
        Route::get('/management/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
        Route::get('/management/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/management/users/save', [UserController::class, 'store'])->name('users.store');
        Route::put('/management/users/update/{id}', [UserController::class, 'update'])->name('users.update');
        Route::get('/management/users/destroy/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/management/users/select/{role}/{userID}/{userTrainingID}', [UserController::class, 'select'])->name('users.select');
        Route::post('/management/users/save-select/{role}/{userID}/{userTrainingID}', [UserController::class, 'saveSelect'])->name('users.saveSelect');
        Route::delete('/management/users/delete-supervisor-instructor/{role}/{user_id}/{user_training_id}', [UserController::class, 'deleteSupervisorInstructor'])->name('users.delete-supervisor-instructor');
        Route::post('/management/users/set-prime/{role}/{user_id}/{user_training_id}', [UserController::class, 'setPrime'])->name('users.set-prime');
        Route::get('/management/users/login-as/{user_id}', [UserController::class, 'loginAs'])->name('users.loginAs');
        Route::get('/management/users/send-notification/{user}', [UserController::class, 'sendNotification'])->name('users.sendNotification');
        Route::post('/management/users/notify/{user}', [UserController::class, 'notify'])->name('users.notify');
        Route::post('/management/users/documents/{user}', [UserController::class, 'ExternalTrainingFolder'])->name('users.ExternalTrainingFolder');
        Route::get('/management/users/documents/{document}/download', [UserController::class, 'downloadExternalTrainingDocument'])->name('users.externalTrainingDocumentDownload');
        Route::get('/management/users/documents/{document}/destroy', [UserController::class, 'destroyExternalTrainingDocument'])->name('users.externalTrainingDocumentDestroy');
        Route::get('/management/users/view-qr/{id}', [UserController::class, 'viewQr'])->name('users.viewQr');
        Route::get('/management/users/download-qr/{id}', [UserController::class, 'downloadQrCode'])->name('users.downloadQrCode');
        Route::get('/management/users/change-security-question/{id}', [UserController::class, 'showChangeSecurityQuestion'])->name('users.showChangeSecurityQuestion');
        Route::post('/management/users/update-security-question/{id}', [UserController::class, 'updateSecurityQuestion'])->name('users.updateSecurityQuestion');
        Route::get('/management/users/unlock-account/{user_id}', [UserController::class, 'unlockAccount'])->name('users.unlockAccount');
        Route::get('/management/users/reinitialize-password/{id}', [UserController::class, 'reinitializePassword'])->name('users.reinitializePassword');
        Route::get('/management/users/unblock-account/{user_id}', [UserController::class, 'unblockAccount'])->name('users.unblockAccount');
        Route::get('/management/users/unblock-account/request', [UserController::class, 'requestUnblockCode'])->name('users.requestUnblockCode');
        Route::get('/management/users/show-unblock-form', [UserController::class, 'showUnblockForm'])->name('users.showUnblockForm');
        Route::get('/management/users/blocked-users', [UserController::class, 'showBlockedUsers'])->name('users.showBlockedUsers');
        Route::get('/management/users/export-qrcodes', [UserController::class, 'exportQrCodeUsers'])->name('users.exportQrCodeUsers');
        Route::get('/management/users/enable-all', [UserController::class, 'enableAllUsers'])->name('users.enableAllUsers');
        Route::get('/management/users/disable-all', [UserController::class, 'disableAllUsers'])->name('users.disableAllUsers');
        Route::get('/management/users/bulk-edit-select', [UserController::class, 'bulkEditSelect'])->name('users.bulkEditSelect');
        Route::get('/management/users/bulk-edit', [UserController::class, 'bulkEdit'])->name('users.bulkEdit');
        Route::post('/management/users/bulk-edit', [UserController::class, 'bulkEdit'])->name('users.bulkEdit');
        Route::post('/management/users/bulk-edit-store', [UserController::class, 'bulkEditStore'])->name('users.bulkEditStore');
        Route::get('/management/users/bulk-edit-status', [UserController::class, 'showBulkEditStatus'])->name('users.bulk-edit-status');
        Route::post('/management/users/bulk-edit-status/store', [UserController::class, 'bulkEditStatus'])->name('users.bulk-edit-status.store');
        Route::get('/management/users/download-trainings/{id}', [UserController::class, 'downloadTrainings'])->name('users.download-trainings');
        Route::get('/management/users/import', [UserController::class, 'import'])->name('users.import');
        Route::post('/management/users/import-handle', [UserController::class, 'importHandle'])->name('users.import-handle');
        Route::get('/management/users/list-temporary', [UserController::class, 'index_temporary'])->name('users.index_temporary');
        Route::get('/management/users/approve/{id}', [UserController::class, 'approve'])->name('users.approve');
        Route::post('/management/users/contractor-update/{id}', [UserController::class, 'contractorUpdate'])->name('users.contractor-update');
        Route::put('/management/users/contractor-update/{id}', [UserController::class, 'contractorUpdate'])->name('users.contractor-update.store');
        Route::get('/management/users/contractor-edit/{id}', [UserController::class, 'contractorEdit'])->name('users.contractor-edit');
        Route::get('/management/users/approved/{id}', [UserController::class, 'approved'])->name('users.approved');
        Route::get('/management/users/refuse/{id}', [UserController::class, 'refuse'])->name('users.refuse');
        Route::get('/management/users/authorize/{id}', [UserController::class, 'authorize'])->name('users.authorize');
        Route::post('/management/users/bulk-deactivate', [UserController::class, 'bulkDeactivate'])->name('users.bulk-deactivate');
        Route::get('/management/users/temporary-log', [UserController::class, 'temporary_log'])->name('users.temporary-log');
        Route::get('/management/users/contractor-inventory', [UserController::class, 'contractor_inventory'])->name('users.contractor-inventory');
        Route::get('/management/users/blocked/export', [UserController::class, 'exportBlockedUsers'])->name('users.exportBlocked');
        Route::get('/management/users/duplicate-find/{id}', [UserController::class, 'duplicate_find'])->name('users.duplicate-find');
        Route::get('/management/users/duplicate-find-export/{id}', [UserController::class, 'duplicate_find_export'])->name('users.duplicate-find.export');
        Route::get('/management/users/duplicate-handle/{id1}/{id2}', [UserController::class, 'duplicate_handle'])->name('users.duplicate-handle');
        Route::post('/management/users/duplicate-handle', [UserController::class, 'duplicate_handle_store'])->name('users.duplicate-handle.store');
        Route::delete('/management/users/destroy/{id}', [UserController::class, 'destroy'])->name('users.destroy.delete');
        Route::get('/management/users/import-api-nomadis',  [UserController::class, 'importApiNomadis'])->name('management.users.import-api-nomadis');
        Route::post('/management/users/import-api-nomadis', [UserController::class, 'importApiNomadis'])->name('management.users.import-api-nomadis');
        Route::get('/management/users/cancel-api-nomadis',  [UserController::class, 'cancelApiNomadis'])->name('management.users.cancel-api-nomadis');
   
    });


    // EMPLOYER
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/employers', [EmployerController::class, 'index'])->name('employer.index');
        Route::get('/management/clasify_and_organise/employers/create', [EmployerController::class, 'create'])->name('employer.create');
        Route::post('/management/clasify_and_organise/employers', [EmployerController::class, 'store'])->name('employer.store');
        Route::get('/management/clasify_and_organise/employers/{id}/edit', [EmployerController::class, 'edit'])->name('employer.edit');
        Route::put('/management/clasify_and_organise/employers/{id}', [EmployerController::class, 'update'])->name('employer.update');
        Route::delete('/management/clasify_and_organise/employers/{id}', [EmployerController::class, 'destroy'])->name('employer.destroy');
    });
    // Location_division
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/location_division', [LocationController::class, 'index'])->name('location.index');
        Route::get('/management/clasify_and_organise/location_division/create', [LocationController::class, 'create'])->name('location.create');
        Route::post('/management/clasify_and_organise/location_division', [LocationController::class, 'store'])->name('location.store');
        Route::get('/management/clasify_and_organise/location_division/{id}/edit', [LocationController::class, 'edit'])->name('location.edit');
        Route::put('/management/clasify_and_organise/location_division/{id}', [LocationController::class, 'update'])->name('location.update');
        Route::delete('/management/clasify_and_organise/location_division/{id}', [LocationController::class, 'destroy'])->name('location.destroy');
    });

    // Training Location
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/training_locations', [TraininglocationController::class, 'index'])->name('training_location.index');
        Route::get('/management/clasify_and_organise/training_locations/create', [TraininglocationController::class, 'create'])->name('training_location.create');
        Route::post('/management/clasify_and_organise/training_locations', [TraininglocationController::class, 'store'])->name('training_location.store');
        Route::get('/management/clasify_and_organise/training_locations/{id}/edit', [TraininglocationController::class, 'edit'])->name('training_location.edit');
        Route::put('/management/clasify_and_organise/training_locations/{id}', [TraininglocationController::class, 'update'])->name('training_location.update');
        Route::delete('/management/clasify_and_organise/training_locations/{id}', [TraininglocationController::class, 'destroy'])->name('training_location.destroy');
    });

    // Departement
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/departments', [DepartmentController::class, 'index'])->name('department.index');
        Route::get('/management/clasify_and_organise/departments/create', [DepartmentController::class, 'create'])->name('department.create');
        Route::post('/management/clasify_and_organise/departments', [DepartmentController::class, 'store'])->name('department.store');
        Route::get('/management/clasify_and_organise/departments/{id}/edit', [DepartmentController::class, 'edit'])->name('department.edit');
        Route::put('/management/clasify_and_organise/departments/{id}', [DepartmentController::class, 'update'])->name('department.update');
        Route::delete('/management/clasify_and_organise/departments/{id}', [DepartmentController::class, 'destroy'])->name('department.destroy');
    });
    // Subdepartement
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/sub_departments', [SubdepartmentController::class, 'index'])->name('subdepartment.index');
        Route::get('/management/clasify_and_organise/sub_departments/create', [SubdepartmentController::class, 'create'])->name('subdepartment.create');
        Route::post('/management/clasify_and_organise/sub_departments', [SubdepartmentController::class, 'store'])->name('subdepartment.store');
        Route::get('/management/clasify_and_organise/sub_departments/{id}/edit', [SubdepartmentController::class, 'edit'])->name('subdepartment.edit');
        Route::put('/management/clasify_and_organise/sub_departments/{id}', [SubdepartmentController::class, 'update'])->name('subdepartment.update');
        Route::delete('/management/clasify_and_organise/sub_departments/{id}', [SubdepartmentController::class, 'destroy'])->name('subdepartment.destroy');
    });
    // Jobs/works
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/jobs', [WorkController::class, 'index'])->name('work.index');
        Route::get('/management/clasify_and_organise/jobs/create', [WorkController::class, 'create'])->name('work.create');
        Route::post('/management/clasify_and_organise/jobs', [WorkController::class, 'store'])->name('work.store');
        Route::get('/management/clasify_and_organise/jobs/{id}/edit', [WorkController::class, 'edit'])->name('work.edit');
        Route::put('/management/clasify_and_organise/jobs/{id}', [WorkController::class, 'update'])->name('work.update');
        Route::delete('/management/clasify_and_organise/jobs/{id}', [WorkController::class, 'destroy'])->name('work.destroy');
    });

        //Jobs/Subjobs
    // Subjobs
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/subjobs', [SubjobController::class, 'index'])->name('subjobs.index');
        Route::post('/management/clasify_and_organise/subjobs', [SubjobController::class, 'store'])->name('subjobs.store');
        Route::put('/management/clasify_and_organise/subjobs/{id}', [SubjobController::class, 'update'])->name('subjobs.update');
        Route::delete('/management/clasify_and_organise/subjobs/{id}', [SubjobController::class, 'destroy'])->name('subjobs.destroy');
    });
    // Sections
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/sections', [SectionController::class, 'index'])->name('section.index');
        Route::get('/management/clasify_and_organise/sections/create', [SectionController::class, 'create'])->name('section.create');
        Route::post('/management/clasify_and_organise/sections', [SectionController::class, 'store'])->name('section.store');
        Route::get('/management/clasify_and_organise/sections/{id}/edit', [SectionController::class, 'edit'])->name('section.edit');
        Route::put('/management/clasify_and_organise/sections/{id}', [SectionController::class, 'update'])->name('section.update');
        Route::delete('/management/clasify_and_organise/sections/{id}', [SectionController::class, 'destroy'])->name('section.destroy');
    });

    // Teams
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/teams', [TeamController::class, 'index'])->name('team.index');
        Route::get('/management/clasify_and_organise/teams/create', [TeamController::class, 'create'])->name('team.create');
        Route::post('/management/clasify_and_organise/teams', [TeamController::class, 'store'])->name('team.store');
        Route::get('/management/clasify_and_organise/teams/{id}/edit', [TeamController::class, 'edit'])->name('team.edit');
        Route::put('/management/clasify_and_organise/teams/{id}', [TeamController::class, 'update'])->name('team.update');
        Route::delete('/management/clasify_and_organise/teams/{id}', [TeamController::class, 'destroy'])->name('team.destroy');
    });

    // Equipments
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/equipments', [EquipmentController::class, 'index'])->name('equipment.index');
        Route::get('/management/clasify_and_organise/equipments/create', [EquipmentController::class, 'create'])->name('equipment.create');
        Route::post('/management/clasify_and_organise/equipments', [EquipmentController::class, 'store'])->name('equipment.store');
        Route::get('/management/clasify_and_organise/equipments/{id}/edit', [EquipmentController::class, 'edit'])->name('equipment.edit');
        Route::put('/management/clasify_and_organise/equipments/{id}', [EquipmentController::class, 'update'])->name('equipment.update');
        Route::delete('/management/clasify_and_organise/equipments/{id}', [EquipmentController::class, 'destroy'])->name('equipment.destroy');
    });
    // Employe Category
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/employee_categories', [EmployeCategoryController::class, 'index'])->name('employecategory.index');
        Route::get('/management/clasify_and_organise/employee_categories/create', [EmployeCategoryController::class, 'create'])->name('employecategory.create');
        Route::post('/management/clasify_and_organise/employee_categories', [EmployeCategoryController::class, 'store'])->name('employecategory.store');
        Route::get('/management/clasify_and_organise/employee_categories/{id}/edit', [EmployeCategoryController::class, 'edit'])->name('employecategory.edit');
        Route::put('/management/clasify_and_organise/employee_categories/{id}', [EmployeCategoryController::class, 'update'])->name('employecategory.update');
        Route::delete('/management/clasify_and_organise/employee_categories/{id}', [EmployeCategoryController::class, 'destroy'])->name('employecategory.destroy');
    });

    // Place Of Birth
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/place_of_birth', [PlaceOfBirthController::class, 'index'])->name('placeofbirth.index');
        Route::get('/management/clasify_and_organise/place_of_birth/create', [PlaceOfBirthController::class, 'create'])->name('placeofbirth.create');
        Route::post('/management/clasify_and_organise/place_of_birth', [PlaceOfBirthController::class, 'store'])->name('placeofbirth.store');
        Route::get('/management/clasify_and_organise/place_of_birth/{id}/edit', [PlaceOfBirthController::class, 'edit'])->name('placeofbirth.edit');
        Route::put('/management/clasify_and_organise/place_of_birth/{id}', [PlaceOfBirthController::class, 'update'])->name('placeofbirth.update');
        Route::delete('/management/clasify_and_organise/place_of_birth/{id}', [PlaceOfBirthController::class, 'destroy'])->name('placeofbirth.destroy');
    });

    // Port of Registry
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/port_of_registry', [PortOfRegistryController::class, 'index'])->name('portofregistry.index');
        Route::get('/management/clasify_and_organise/port_of_registry/create', [PortOfRegistryController::class, 'create'])->name('portofregistry.create');
        Route::post('/management/clasify_and_organise/port_of_registry', [PortOfRegistryController::class, 'store'])->name('portofregistry.store');
        Route::get('/management/clasify_and_organise/port_of_registry/{id}/edit', [PortOfRegistryController::class, 'edit'])->name('portofregistry.edit');
        Route::put('/management/clasify_and_organise/port_of_registry/{id}', [PortOfRegistryController::class, 'update'])->name('portofregistry.update');
        Route::delete('/management/clasify_and_organise/port_of_registry/{id}', [PortOfRegistryController::class, 'destroy'])->name('portofregistry.destroy');
    });

    // competency_cards
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/competency_cards/competency_cards', [CompetencyCardsController::class, 'list'])->name('competency.list');
        Route::get('/management/competency_cards/competency', [CompetencyCardsController::class, 'index'])->name('competency.index');
        Route::get('/management/competency_cards/competency/create', [CompetencyCardsController::class, 'create'])->name('competency.create');
        Route::post('/management/competency_cards/competency', [CompetencyCardsController::class, 'store'])->name('competency.store');
        Route::get('/management/competency_cards/competency/{id}/edit', [CompetencyCardsController::class, 'edit'])->name('competency.edit');
        Route::put('/management/competency_cards/competency/{id}', [CompetencyCardsController::class, 'update'])->name('competency.update');
        Route::delete('/management/competency_cards/competency/{id}', [CompetencyCardsController::class, 'destroy'])->name('competency.destroy');
        Route::get('/management/competency_cards/competencyuser', [CompetencyCardsController::class, 'createusercompetency'])->name('competency.createusercompetency');
    });

    // competency_user
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/competency_cards/competency_user/list', [CompetencyUserController::class, 'list'])->name('competencyuser.list');
        Route::get('/management/competency_cards/competency_user', [CompetencyUserController::class, 'index'])->name('competencyuser.index');
        Route::get('/management/competency_cards/competency_user/create', [CompetencyUserController::class, 'create'])->name('competencyuser.create');
        Route::post('/management/competency_cards/competency_user', [CompetencyUserController::class, 'store'])->name('competencyuser.store');
        Route::get('/management/competency_cards/competency_user/{id}/edit', [CompetencyUserController::class, 'edit'])->name('competencyuser.edit');
        Route::put('/management/competency_cards/competency_user/{id}', [CompetencyUserController::class, 'update'])->name('competencyuser.update');
        Route::delete('/management/competency_cards/competency_user/{id}', [CompetencyUserController::class, 'destroy'])->name('competencyuser.destroy');
        Route::get('/management/competency_cards/competency_user/export', [CompetencyUserController::class, 'export'])->name('competencyuser.export');
        Route::get('/management/competency_cards/competency_user/{id}/view', [CompetencyUserController::class, 'view'])->name('competencyuser.view');
    });

    // competency_service(Training_service)
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/competency_cards/services/list', [CompetencyServiceController::class, 'list'])->name('competencyservice.list');
        Route::get('/management/competency_cards/services', [CompetencyServiceController::class, 'index'])->name('competencyservice.index');
        Route::get('/management/competency_cards/services/create', [CompetencyServiceController::class, 'create'])->name('competencyservice.create');
        Route::post('/management/competency_cards/services', [CompetencyServiceController::class, 'store'])->name('competencyservice.store');
        Route::get('/management/competency_cards/services/{id}/edit', [CompetencyServiceController::class, 'edit'])->name('competencyservice.edit');
        Route::put('/management/competency_cards/services/{id}', [CompetencyServiceController::class, 'update'])->name('competencyservice.update');
        Route::delete('/management/competency_cards/services/{id}', [CompetencyServiceController::class, 'destroy'])->name('competencyservice.destroy');
        Route::get('/management/competency_cards/services/{id}/download', [CompetencyServiceController::class, 'download'])->name('competencyservice.download');
    });

    // competency_cards_Request
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/competency_cards/competency_card_requests', [CompetencyCardsRequestController::class, 'list'])->name('competencycardrequests.list');
        Route::get('/management/competency_cards/competency_card_requests', [CompetencyCardsRequestController::class, 'index'])->name('competencycardrequests.index');
        Route::get('/management/competency_cards/competency_card_requests/create', [CompetencyCardsRequestController::class, 'create'])->name('competencycardrequests.create');
        Route::post('/management/competency_cards/competency_card_requests', [CompetencyCardsRequestController::class, 'store'])->name('competencycardrequests.store');
        Route::get('/management/competency_cards/competency_card_requests/{id}/show', [CompetencyCardsRequestController::class, 'show'])->name('competencycardrequests.show');
        Route::get('/management/competency_cards/competency_card_requests/{id}/edit', [CompetencyCardsRequestController::class, 'edit'])->name('competencycardrequests.edit');
        Route::put('/management/competency_cards/competency_card_requests/{id}', [CompetencyCardsRequestController::class, 'update'])->name('competencycardrequests.update');
        Route::delete('/management/competency_cards/competency_card_requests/{id}', [CompetencyCardsRequestController::class, 'destroy'])->name('competencycardrequests.destroy');
        Route::get('/management/competency_cards/competency_card_requests/{id}/download', [CompetencyCardsRequestController::class, 'downloadCompetencyCard'])->name('competencycardrequests.download');
        Route::get('/management/competency_cards/competency_card_requests/{id}/curriculum', [CompetencyCardsRequestController::class, 'viewCurriculum'])->name('competencycardrequests.curriculum');
        Route::get('/management/competency_cards/competency_card_requests/{id}/view', [CompetencyCardsRequestController::class, 'viewCurriculum'])->name('competencycardrequests.view');
        Route::post('/management/competency_cards/competency_card_requests/{id}/approve', [CompetencyCardsRequestController::class, 'approve'])->name('competencycardrequests.approve');
        Route::post('/management/competency_cards/competency_card_requests/{id}/refuse', [CompetencyCardsRequestController::class, 'refuse'])->name('competencycardrequests.refuse');
    });

    // competency_cards_Request
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/competency_cards/competency_view', [CompetencyUserViewController::class, 'list'])->name('competencyview.list');
        Route::get('/management/competency_cards/competency_view', [CompetencyUserViewController::class, 'index'])->name('competencyview.index');
        Route::get('/management/competency_cards/competency_view/create', [CompetencyUserViewController::class, 'create'])->name('competencyview.create');
        Route::post('/management/competency_cards/competency_view', [CompetencyUserViewController::class, 'store'])->name('competencyview.store');
        Route::get('/management/competency_cards/competency_view/{id}/edit', [CompetencyUserViewController::class, 'edit'])->name('competencyview.edit');
        Route::put('/management/competency_cards/competency_view/{id}', [CompetencyUserViewController::class, 'update'])->name('competencyview.update');
        Route::delete('/management/competency_cards/competency_view/{id}', [CompetencyUserViewController::class, 'destroy'])->name('competencyview.destroy');
    });

    Route::prefix('{locale}')->group(function () {
        Route::get('/management/my_trainees', [UserController::class, 'myTrainees'])->name('users.mytrainees');
        Route::get('/management/my_trainees/{trainee_id}', [UserController::class, 'traineeDetails'])->name('users.traineedetails');

        // Routes pour le changement de mot de passe
        Route::get('/users/change-password/{id}', [UserController::class, 'changePassword'])->name('users.changePassword');
        Route::post('/users/update-password/{id}', [UserController::class, 'updatePassword'])->name('users.updatePassword');
    });

    // Work Status
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/work-status', [WorkStatusController::class, 'index'])->name('work-status.index');
        Route::get('/management/clasify_and_organise/work-status/create', [WorkStatusController::class, 'create'])->name('work-status.create');
        Route::post('/management/clasify_and_organise/work-status', [WorkStatusController::class, 'store'])->name('work-status.store');
        Route::get('/management/clasify_and_organise/work-status/{id}/edit', [WorkStatusController::class, 'edit'])->name('work-status.edit');
        Route::put('/management/clasify_and_organise/work-status/{id}', [WorkStatusController::class, 'update'])->name('work-status.update');
        Route::delete('/management/clasify_and_organise/work-status/{id}', [WorkStatusController::class, 'destroy'])->name('work-status.destroy');
    });

    // Meetings simple CRUD
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/meetings', [MeetingController::class, 'index'])->name('meetings.index');
        Route::get('/management/meetings/create', [MeetingController::class, 'create'])->name('meetings.create');
        Route::post('/management/meetings', [MeetingController::class, 'store'])->name('meetings.store');
        Route::get('/management/meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
        Route::put('/management/meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
        Route::delete('/management/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    });

    Route::prefix('{locale}')->group(function () {
        Route::get('/management/meeting-activities', [MeetingActivityController::class, 'index'])->name('meeting-activities.index');
        Route::get('/management/meeting-activities/create', [MeetingActivityController::class, 'create'])->name('meeting-activities.create');
        Route::post('/management/meeting-activities', [MeetingActivityController::class, 'store'])->name('meeting-activities.store');
        Route::get('/management/meeting-activities/{meeting_activity}/edit', [MeetingActivityController::class, 'edit'])->name('meeting-activities.edit');
        Route::put('/management/meeting-activities/{meeting_activity}', [MeetingActivityController::class, 'update'])->name('meeting-activities.update');
        Route::delete('/management/meeting-activities/{meeting_activity}', [MeetingActivityController::class, 'destroy'])->name('meeting-activities.destroy');
    });

    // Meeting Themes simple CRUD
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/meeting-themes', [MeetingThemeController::class, 'index'])->name('meeting-themes.index');
        Route::get('/management/meeting-themes/create', [MeetingThemeController::class, 'create'])->name('meeting-themes.create');
        Route::post('/management/meeting-themes', [MeetingThemeController::class, 'store'])->name('meeting-themes.store');
        Route::get('/management/meeting-themes/{meeting_theme}/edit', [MeetingThemeController::class, 'edit'])->name('meeting-themes.edit');
        Route::put('/management/meeting-themes/{meeting_theme}', [MeetingThemeController::class, 'update'])->name('meeting-themes.update');
        Route::delete('/management/meeting-themes/{meeting_theme}', [MeetingThemeController::class, 'destroy'])->name('meeting-themes.destroy');
    });

    // Job Family
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/clasify_and_organise/job_family', [JobFamilyController::class, 'index'])->name('job-family.index');
        Route::get('/management/clasify_and_organise/job_family/create', [JobFamilyController::class, 'create'])->name('job-family.create');
        Route::post('/management/clasify_and_organise/job_family', [JobFamilyController::class, 'store'])->name('job-family.store');
        Route::get('/management/clasify_and_organise/job_family/{id}/edit', [JobFamilyController::class, 'edit'])->name('job-family.edit');
        Route::put('/management/clasify_and_organise/job_family/{id}', [JobFamilyController::class, 'update'])->name('job-family.update');
        Route::delete('/management/clasify_and_organise/job_family/{id}', [JobFamilyController::class, 'destroy'])->name('job-family.destroy');
    });

    // Proof of success (management)
    Route::prefix('{locale}')->group(function () {
        Route::get('/management/proof_of_success', [TrainingSignerController::class, 'index'])
            ->name('management.proof_of_success');
    });
});

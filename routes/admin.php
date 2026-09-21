<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminViewController;
use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CompaniesController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\StrainerOperatorAdminController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TMController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Simple User
Route::middleware(['auth', 'user', 'access'])->group(function () {
    Route::get('/dashboard', function () {
        // Liste des langues supportées
        $supported = ['fr', 'en', 'es', 'pt'];

        // 1️⃣ Essayer de récupérer la langue depuis l'URL
        $locale = request()->segment(1);

        // 2️⃣ Si l'URL n'a pas de langue valide, prendre la langue de l'utilisateur connecté
        if (!in_array($locale, $supported)) {
            $locale = Auth::check() ? Auth::user()->lang ?? 'fr' : 'fr';
        }

        // Rediriger vers la page d'accueil admin avec la langue choisie
        return redirect("/{$locale}/admin/home");
    })->name('dashboard');
});


// Admin routes
Route::middleware(['auth', 'admin', 'access'])->group(function () {
    Route::get('/{locale}', [AdminController::class, 'index'])

        ->name('admin.dashboard');
    Route::get('/{locale}', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/{locale}/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/{locale}/admin/home', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    Route::get('/{locale}/admin/register', [AdminController::class, 'create'])
        ->name('admin.register');
    Route::get('/{locale}/admin/entrix', [AdminController::class, 'entrix'])
        ->name('admin.entrix');

    // COMPANIES
    Route::get('/{locale}/admin/companies', [CompaniesController::class, 'index'])
        ->name('companies.index');
    Route::get('/{locale}/admin/companies/{id}/edit', [CompaniesController::class, 'edit'])
        ->name('companies.edit');
    Route::put('/{locale}/admin/companies/{id}', [CompaniesController::class, 'update'])
        ->name('companies.update');
    Route::delete('/{locale}/admin/companies/{id}', [CompaniesController::class, 'destroy'])
        ->name('companies.destroy');
    Route::get('/{locale}/admin/companies/create', [CompaniesController::class, 'create'])
        ->name('companies.create');
    Route::post('/{locale}/admin/companies', [CompaniesController::class, 'store'])
        ->name('companies.store');
    Route::post('/{locale}/admin/companies/maintenance-enable', [CompaniesController::class, 'enableMaintenanceAll'])
        ->name('companies.maintenance.enable');
    Route::post('/{locale}/admin/companies/maintenance-disable', [CompaniesController::class, 'disableMaintenanceAll'])
        ->name('companies.maintenance.disable');

    // GROUPS
    Route::get('/{locale}/groups', [GroupController::class, 'index'])
        ->name('group.index');
    Route::get('/{locale}/groups/{id}/edit', [GroupController::class, 'edit'])
        ->name('group.edit');
    Route::post('/{locale}/groups/update', [GroupController::class, 'update'])
        ->name('group.update');
    Route::get('/{locale}/groups/create', [GroupController::class, 'create'])
        ->name('group.create');
    Route::post('/{locale}/groups/store', [GroupController::class, 'store'])
        ->name('group.store');
    Route::delete('/{locale}/groups/{id}', [GroupController::class, 'destroy'])
        ->name('group.destroy');

    // CATEGORIES
    Route::prefix('{locale}')->group(function () {
        Route::get('/categories', [CategoryController::class, 'index'])->name('categorie.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categorie.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categorie.store');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categorie.edit');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categorie.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categorie.destroy');
    });

    // Calendar
    Route::get('/{locale}/calendar', [CalendarController::class, 'index'])
        ->name('admin.calendar');
    Route::get('/{locale}/calendar/training-details', [CalendarController::class, 'training_details'])
        ->name('admin.training-details');
    
    Route::get('/{locale}/report', [AdminController::class, 'report'])
        ->name('admin.report');

    // Admin View
    Route::prefix('{locale}')->group(function () {
        Route::prefix('admin-view')->group(function ()
        {
            Route::get('/', [AdminViewController::class, 'index'])
                ->name('admin-view.index');
            Route::post('/', [AdminViewController::class, 'store'])
                ->name('admin-view.store');
            Route::post('/training', [AdminViewController::class, 'store_training'])
                ->name('admin-view.store-training');
            Route::post('/company', [AdminViewController::class, 'store_company'])
                ->name('admin-view.store-company');
            Route::post('/set-active-tab', [AdminViewController::class, 'set_active_tab'])
                ->name('admin-view.set-active-tab');
            Route::post('/temporary-profil', [AdminViewController::class, 'store_temporary_profil'])
                ->name('admin-view.store-temporary-profil');
        });
    });

    // TM View
    Route::prefix('{locale}')->group(function () {
        Route::prefix('tm')->group(function ()
        {
            Route::get('/', [TMController::class, 'index'])
                ->name('tm-view.index');
            
        });
    });

    // LOGS
    Route::prefix('{locale}')->group(function () {
        Route::prefix('admin/logs')->group(function () {
            Route::get('/', [LogController::class, 'index'])->name('admin.logs.index');
            Route::get('/filter', [LogController::class, 'getFilteredLogs'])->name('admin.logs.filter');
        });
    });

    
    // Roles
    Route::prefix('{locale}')->group(function () {
        Route::prefix('settings/roles')->group(function ()
        {
            Route::get('/', [RoleController::class, 'index'])
                ->name('admin-roles.index');
            Route::get('/view/{id}', [RoleController::class, 'view'])
                ->name('admin-roles.view');
            Route::post('/', [RoleController::class, 'store'])
                ->name('admin-roles.store');
            Route::delete('/', [RoleController::class, 'destroy'])
                ->name('admin-roles.destroy');
            Route::post('/set-active-tab', [RoleController::class, 'set_active_tab'])
                ->name('admin-roles.set-active-tab');
            Route::post('/users', [RoleController::class, 'store_users'])
                ->name('admin-roles.store-users');
            Route::post('/menus', [RoleController::class, 'store_menus'])
                ->name('admin-roles.store-menus');
            Route::post('/routes', [RoleController::class, 'store_routes'])
                ->name('admin-roles.store-routes');
            Route::post('/updates', [RoleController::class, 'store_updates'])
                ->name('admin-roles.store-updates');
            Route::post('/permissions', [RoleController::class, 'store_permissions'])
                ->name('admin-roles.store-permissions');
        });

        Route::prefix('settings/assignment')->group(function ()
        {
            Route::get('/', [AssignmentController::class, 'index'])
                ->name('admin-assignment.index');
            Route::get('/view/{id}', [AssignmentController::class, 'view'])
                ->name('admin-assignment.view');
            Route::post('/', [AssignmentController::class, 'store'])
                ->name('admin-assignment.store');
        });

        Route::prefix('settings/routes')->group(function ()
        {
            Route::get('/', [RouteController::class, 'index'])
                ->name('admin-route.index');
            Route::get('/view/{id}', [RouteController::class, 'view'])
                ->name('admin-route.view');
            Route::post('/', [RouteController::class, 'store'])
                ->name('admin-route.store');
            Route::delete('/', [RouteController::class, 'destroy'])
                ->name('admin-route.destroy');
            Route::get('/sync', [RouteController::class, 'sync'])
                ->name('admin-route.sync');
        });

        Route::prefix('settings/permissions')->group(function ()
        {
            Route::get('/', [PermissionController::class, 'index2'])
                ->name('admin-permission.index');
            Route::get('/view/{id}', [PermissionController::class, 'view'])
                ->name('admin-permission.view');
            Route::post('/', [PermissionController::class, 'store'])
                ->name('admin-permission.store');
            Route::post('/roles', [PermissionController::class, 'store_roles'])
                ->name('admin-permission.store-roles');
            Route::delete('/', [PermissionController::class, 'destroy'])
                ->name('admin-permission.destroy');
        });
    });

    // Dashboard Supervisor & Itinerary Job
    Route::prefix('{locale}')->group(function () 
    {
        Route::prefix('dashboard')->group(function ()
        {
            Route::get('/supervisor', [TMController::class, 'supervisor'])
                ->name('dashboard.supervisor');
            Route::get('/supervisor-export-csv', [TMController::class, 'supervisor_export_csv'])
                ->name('dashboard.supervisor.export-csv');
            Route::get('/supervisor-export-excel', [TMController::class, 'supervisor_export_excel'])
                ->name('dashboard.supervisor.export-excel');
            Route::get('/itinerary-job', [TMController::class, 'itinerary_job'])
                ->name('dashboard.itinerary-job');
            Route::get('/itinerary-job-export-csv', [TMController::class, 'itinerary_job_export_csv'])
                ->name('dashboard.itinerary-job.export-csv');
            Route::get('/itinerary-job-export-excel', [TMController::class, 'itinerary_job_export_excel'])
                ->name('dashboard.itinerary-job.export-excel');
            Route::get('/user-detail', [TMController::class, 'user_detail'])
                ->name('dashboard.user-detail');
        });
    });

    // Ajax
    Route::prefix('{locale}')->group(function () 
    {
        Route::prefix('ajax')->group(function ()
        {
            Route::get('/users/search', [UserController::class, 'ajax_search'])
                ->name('ajax.users.search');
            Route::post('/users/search/param', [UserController::class, 'ajax_search_param'])
                ->name('ajax.users.search.param');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Gestion des opérateurs Strainer (traçabilité du compte partagé strainer1)
|--------------------------------------------------------------------------
| Accès réservé au rôle administrator (role_id = 7) via le middleware
| RoleMiddleware existant (alias 'role'). Le paramètre {strainer_operator}
| utilise le model binding sur le modèle StrainerOperator.
*/
Route::middleware(['auth', 'access', 'role:7'])->group(function () {
    Route::prefix('{locale}/admin/strainer-operators')->group(function () {
        Route::get('/', [StrainerOperatorAdminController::class, 'index'])
            ->name('admin.strainer-operators.index');
        Route::get('/create', [StrainerOperatorAdminController::class, 'create'])
            ->name('admin.strainer-operators.create');
        Route::post('/', [StrainerOperatorAdminController::class, 'store'])
            ->name('admin.strainer-operators.store');
        Route::get('/{strainer_operator}/edit', [StrainerOperatorAdminController::class, 'edit'])
            ->name('admin.strainer-operators.edit');
        Route::match(['put', 'patch'], '/{strainer_operator}', [StrainerOperatorAdminController::class, 'update'])
            ->name('admin.strainer-operators.update');
        Route::post('/{strainer_operator}/toggle-active', [StrainerOperatorAdminController::class, 'toggleActive'])
            ->name('admin.strainer-operators.toggle-active');
        Route::post('/{strainer_operator}/send-reset-code', [StrainerOperatorAdminController::class, 'sendResetCode'])
            ->name('admin.strainer-operators.send-reset-code');
    });
});

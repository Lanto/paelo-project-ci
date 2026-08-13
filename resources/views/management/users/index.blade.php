@extends('layouts.app-bo')
@section('title', __("menus.user_profiles"))
@section('content')
<style>

    .scrool-btn {
        position: fixed;
        bottom: 85px;
        right: 25px;
        z-index: 10;
    }

    /* Amélioration affichage des filtres dans le tableau utilisateurs */
    #table-users thead .form-select,
    #table-users thead .form-control {
        min-width: 130px;
        font-size: 12px;
        padding: 4px 8px;
        white-space: nowrap;
        overflow: visible;
    }

    #table-users thead th {
        min-width: 120px;
        white-space: nowrap;
        vertical-align: middle;
        font-size: 13px;
    }

    #table-users thead .form-select.select2 {
        min-width: 150px;
    }

    /* Afficher le texte complet dans les cellules du tableau */
    #table-users tbody td {
        white-space: nowrap;
        vertical-align: middle;
        font-size: 13px;
    }

    /* Colonne Actions : afficher TOUS les boutons sans coupure */
    #table-users tbody td:first-child,
    #table-users thead th:first-child {
        min-width: 280px;
        white-space: nowrap;
        overflow: visible;
    }

    #table-users tbody td:first-child .btn {
        margin-bottom: 2px;
    }

    /* Les colonnes de dates un peu plus larges */
    #table-users thead .daterange {
        min-width: 160px;
    }

    /* Select2 dans le tableau - afficher le texte complet */
    #table-users .select2-container {
        min-width: 130px !important;
    }

    #table-users .select2-container .select2-selection--single {
        height: 32px;
        font-size: 12px;
    }
</style>
@php 
$is_visible_list = App\Helper\TableView::is_visible('visible_users');
$col_user_visible = 0;
foreach ($is_visible_list as $var => $val)
{
    $str = '$' . $var . ' = ' . $val . ';';
    eval($str);
    if ($val)
    {
        $col_user_visible++;
    }
}
@endphp
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="majesticons:users-line"></iconify-icon>
                            {{ __('menus.user_profiles') }}
                        </h4>
                        @php
                            $active = app(\App\Http\Controllers\User\UserController::class)->countActiveUsers();
                            $max = app(\App\Http\Controllers\User\UserController::class)->getMaxUsersLimit();
                        @endphp
                        <p class="text-muted">{{ $active }} {{ __('users.active_users') }} {{ __('users.out_of') }} {{ $max }}</p>
                    </div>
                    @if(auth()->user()->company_id == 10000008)
                    <div class="alert alert-info mt-3">
                        <strong>{{ __('users.evolia_sync_notification') }}</strong>
                    </div>
                    @endif
                    
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        @if(!in_array(optional(auth()->user()->role_user)->role_id, [2, 3]))
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            <!-- Bulk Actions Dropdown -->
                            @if(optional(auth()->user()->role_user)->role_id != 6)
                            @if(auth()->user()->role_user->role_id != 5)
                            <div class="dropdown">
                                <select id="action" class="form-select" onchange="handleBulkAction()">
                                    <option value="">{{ __('users.bulk_actions') }}</option>
                                    <option value="bulkstatus">{{ __('users.bulk_status_change') }}</option>
                                    @if(optional(auth()->user()->role_user)->role_id === \App\Models\Role::SUPER_TRAINER_ROLE_ID)
                                    <option value="bulkeditselect">{{ __('users.bulk_edit') }}</option>
                                    @endif
                                    @if(auth()->user()->username == 'strainer1')
                                    <option value="enable">{{ __('users.enable_all_users') }}</option>
                                    <option value="disable">{{ __('users.disable_all_users') }}</option>
                                    @endif
                                    <option value="exportqr">{{ __('users.export_qr_codes') }}</option>
                                    <option value="blocked">{{ __('users.blocked_users_list') }}</option>
                                </select>
                            </div>
                            @else
                            <!-- RÔLE FORMATEUR - SEULEMENT RÉINITIALISER FILTRE -->
                            <div class="dropdown">
                                <select id="action" class="form-select" onchange="handleBulkAction()">
                                    <option value="">{{ __('users.bulk_actions') }}</option>
                                    <option value="reset">{{ __('users.reset_filters') }}</option>
                                </select>
                            </div>
                            @endif
                            @else
                            <input type="hidden" id="action" value="" aria-hidden="true">
                            @endif


                            @if(!in_array(auth()->user()?->role_user?->role_id, [5, 6]))
                            <a href="{{ route('users.export', array_merge([$locale], request()->query())) }}" 
                            class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-file-export fs-4"></i>
                                {{ __('app.export') }}
                            </a>
                            @endif
                            @if(optional(auth()->user()->role_user)->role_id != 6)
                            <a href="{{ route('users.create', $locale) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-plus fs-4"></i>
                                {{ __('users.create_users') }}
                            </a>
                            @endif
                            @if(auth()->user()->company_id == 24 && auth()->user()?->role_user?->role_id == 1)
                            <a href="{{ route('management.users.import-api-nomadis', $locale) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-upload fs-4"></i>
                                {{ __('users.nomadis_import') }}
                            </a>
                            @endif         

                        </div>
                        @endif
                    </div>
                </div>
                <form action="{{ route('users.index', [$locale, $is_temporary]) }}" method="GET" id="form-search">
                    <div class="mt-3 ms-2 me-2">
                        @if ($users->hasPages())
                            {{ $users->appends(request()->query())->withPath(route('users.index', ['locale' => $locale, 'is_temporary' => $is_temporary]))->links() }}
                        @else
                            <div class="mb-3 text-muted">
                                {{ __('pagination.Showing') }} {{ $users->firstItem() }} 
                                {{ __('pagination.to') }} {{ $users->lastItem() }}
                                {{ __('pagination.of') }} {{ $users->total() }} {{ __('pagination.results') }}
                            </div>
                            @endif
                    </div>

                    <div class="{{ $setting->table_div_class }}" id="table-users">
                        <table class="{{ $setting->table_class }}" id="table-users">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th>{{ __('users.actions') }}</th>
                                    {{-- ID (numéro de matricule) --}}
                                    <th class="sticky-search-button">
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'uid',
                                            'sort_dir' => (request('sort_by') === 'uid' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.id_matricule_num') }}
                                            @if(request('sort_by') === 'uid')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>

                                    {{-- Prénom --}}
                                    <th class="sticky-search-button">
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'fname',
                                            'sort_dir' => (request('sort_by') === 'fname' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.first_name') }}
                                            @if(request('sort_by') === 'fname')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>

                                    {{-- Nom de famille --}}
                                    <th class="sticky-search-button">
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'lname',
                                            'sort_dir' => (request('sort_by') === 'lname' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.last_name') }}
                                            @if(request('sort_by') === 'lname')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>

                                    {{-- Nom d'utilisateur --}}
                                    @if($is_visible_username)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'username',
                                            'sort_dir' => (request('sort_by') === 'username' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.username') }}
                                            @if(request('sort_by') === 'username')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif
                                    
                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_dateofbirth)<th>{{ __('users.date_of_birth') }}</th>@endif
                                    @if ($is_visible_seniority_date)<th>{{ __('users.seniority_date') }}</th>@endif
                                    @if ($is_visible_place_of_birth_id)<th>{{ __('users.place_of_birth') }}</th>@endif
                                    @endif
                                    @if ($is_visible_person_id)<th>{{ __('users.person_id') }}</th>@endif

                                    {{-- Rôle (role_id) --}}
                                    @if ($is_visible_role)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'role_id',
                                            'sort_dir' => (request('sort_by') === 'role_id' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.role') }}
                                            @if(request('sort_by') === 'role_id')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    {{-- E-mail d'entreprise (email) --}}
                                    @if ($is_visible_email)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'email',
                                            'sort_dir' => (request('sort_by') === 'email' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.corporate_e_mail') }}
                                            @if(request('sort_by') === 'email')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    {{-- E-mail personnel (email2) --}}
                                    @if ($is_visible_email2)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'email2',
                                            'sort_dir' => (request('sort_by') === 'email2' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.personal_e_mail') }}
                                            @if(request('sort_by') === 'email2')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif
                                    @endif

                                    {{-- Langue (lang) --}}
                                    @if ($is_visible_lang)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'lang',
                                            'sort_dir' => (request('sort_by') === 'lang' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.language') }}
                                            @if(request('sort_by') === 'lang')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    {{-- Sexe (sex) --}}
                                    @if ($is_visible_sex)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'sex',
                                            'sort_dir' => (request('sort_by') === 'sex' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.sex') }}
                                            @if(request('sort_by') === 'sex')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif
                                    @endif

                                    {{-- Date de début (datestart) --}}
                                    @if ($is_visible_datestart)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'datestart',
                                            'sort_dir' => (request('sort_by') === 'datestart' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.start_date') }}
                                            @if(request('sort_by') === 'datestart')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    {{-- Date de fin (datestop) --}}
                                    @if ($is_visible_datestop)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'datestop',
                                            'sort_dir' => (request('sort_by') === 'datestop' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.stop_date') }}
                                            @if(request('sort_by') === 'datestop')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    {{-- Département (department_id) --}}
                                    @if ($is_visible_department_id)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'department_id',
                                            'sort_dir' => (request('sort_by') === 'department_id' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.department') }}
                                            @if(request('sort_by') === 'department_id')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    {{-- Sous-département (subdepartment_id) --}}
                                    @if ($is_visible_subdepartment_id)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'subdepartment_id',
                                            'sort_dir' => (request('sort_by') === 'subdepartment_id' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.sub_department') }}
                                            @if(request('sort_by') === 'subdepartment_id')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    @if ($is_visible_location_id)
                                    <th>{{ __('users.location_division') }}</th>
                                    @endif

                                    {{-- Catégorie d'employé (employe_category_id) --}}
                                    @if ($is_visible_employe_category_id)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'employe_category_id',
                                            'sort_dir' => (request('sort_by') === 'employe_category_id' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.employee_categories') }}
                                            @if(request('sort_by') === 'employe_category_id')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    @if ($is_visible_employer_id)
                                    <th>{{ __('users.employer') }}</th>
                                    @endif

                                    @if ($is_visible_supervisor)
                                    <th>{{ __('users.supervisor') }}</th>
                                    @endif

                                    @if ($is_visible_team_id)
                                    <th>{{ __('users.team') }}</th>
                                    @endif

                                    @if ($is_visible_section_id)
                                    <th>{{ __('app.section') }}</th>
                                    @endif

                                    {{-- Poste (work_id) --}}
                                    @if ($is_visible_work_id)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'work_id',
                                            'sort_dir' => (request('sort_by') === 'work_id' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.job') }}
                                            @if(request('sort_by') === 'work_id')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    @if ($is_visible_sub_job_id)
                                    <th>{{ __('users.sub_posts') }}</th>
                                    @endif

                                    {{-- Famille de poste (job_family_id) --}}
                                    @if ($is_visible_job_family_id)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'job_family_id',
                                            'sort_dir' => (request('sort_by') === 'job_family_id' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.job_family') }}
                                            @if(request('sort_by') === 'job_family_id')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    {{-- Cadenassage (lockout) --}}
                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_is_lockout_resp)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'lockout',
                                            'sort_dir' => (request('sort_by') === 'lockout' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.is_responsible_lockout') }}
                                            @if(request('sort_by') === 'lockout')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    @if ($is_visible_is_procedure_resp)
                                    <th>{{ __('users.is_responsible_procedure') }}</th>
                                    @endif 
                                    <th>{{ __('users.requisition_s_adminnistrator') }}</th>
                                    @endif
                                    @if ($is_visible_minority)
                                    <th>{{ __('users.visible_minority') }}</th>
                                    @endif

                                    {{-- Statut d'emploi (job_status) --}}
                                    @if ($is_visible_job_status)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'job_status',
                                            'sort_dir' => (request('sort_by') === 'job_status' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.job_status') }}
                                            @if(request('sort_by') === 'job_status')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    {{-- Statut (status) --}}
                                    @if ($is_visible_status)
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'status',
                                            'sort_dir' => (request('sort_by') === 'status' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.status') }}
                                            @if(request('sort_by') === 'status')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    @endif

                                    {{-- Dernière connexion (date_last_login) --}}
                                    <th>
                                        <a href="{{ route('users.index', array_merge([
                                            'locale' => $locale,
                                            'is_temporary' => $is_temporary
                                        ], request()->query(), [
                                            'sort_by' => 'date_last_login',
                                            'sort_dir' => (request('sort_by') === 'date_last_login' && request('sort_dir') === 'asc') ? 'desc' : 'asc'
                                        ])) }}">
                                            {{ __('users.last_login') }}
                                            @if(request('sort_by') === 'date_last_login')
                                                @if(request('sort_dir') === 'asc')
                                                    <i class="ti ti-chevron-up"></i>
                                                @else
                                                    <i class="ti ti-chevron-down"></i>
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('users.index', [$locale, $is_temporary]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                        <button class="btn bg-primary-subtle text-primary" type="submit" name="per_page" value="all" title="{{ __('app.all') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            {{ __('app.all') }}
                                        </button>
                                    </th>
                                    <th><input type="text" class="form-control" id="matricule_id" name="matricule_id" /></th>
                                    <th><input type="text" class="form-control" id="fname" name="fname" /></th>
                                    <th><input type="text" class="form-control" id="lname" name="lname" /></th>
                                    @if ($is_visible_username)
                                    <th><input type="text" class="form-control" id="username" name="username" /></th>
                                    @endif
                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_dateofbirth)
                                        <th></th>
                                    @endif
                                    @if ($is_visible_seniority_date)
                                        <th></th>
                                    @endif
                                    @if ($is_visible_place_of_birth_id)
                                        <th>
                                            <select class="form-select select2" id="place_of_birth_id" name="place_of_birth_id" aria-label="{{ __('users.place_of_birth_id') }}">
                                                <option value="">&nbsp;</option>
                                                @foreach ($place_of_births as $place_of_birth)
                                                <option value="{{ $place_of_birth->id }}">{{ $place_of_birth->name }}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                    @endif
                                    @endif
                                    @if ($is_visible_person_id)
                                    <th></th>
                                    @endif
                                    @if ($is_visible_role)
                                    <th>
                                        <select class="form-select select2" id="role_id" name="role_id" aria-label="{{ __('users.role') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ __('users.'.$role->name )}} </option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_email)
                                    <th><input type="text" class="form-control" id="email" name="email" /></th>
                                    @endif 
                                    @if ($is_visible_email2)
                                    <th><input type="text" class="form-control" id="email2" name="email2" /></th>
                                    @endif
                                    @endif
                                    @if ($is_visible_lang)
                                    <th>
                                        <select class="form-select" id="lang" name="lang" aria-label="{{ __('users.language') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($langs as $lang)
                                            <option value="{{ $lang->code }}">{{ $lang->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_sex)
                                    <th>
                                        <select class="form-select" id="sex" name="sex" aria-label="{{ __('users.sex') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($sexes as $key => $val)
                                            <option value="{{ $key }}">{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @endif
                                    @if ($is_visible_datestart)
                                    <th>
                                        <input type="text" class="form-control daterange" id="datestart" name="datestart" />
                                    </th>
                                    @endif
                                    @if ($is_visible_datestop)
                                    <th>
                                        <input type="text" class="form-control daterange" id="datestop" name="datestop" />
                                    </th>
                                    @endif
                                    @if ($is_visible_department_id)
                                    <th>
                                        <select class="form-select select2" id="department_id" name="department_id" aria-label="{{ __('app.department') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_subdepartment_id)
                                    <th>
                                        <select class="form-select select2" id="subdepartment_id" name="subdepartment_id" aria-label="{{ __('app.sub_department') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($subdepartments as $subdepartment)
                                            <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_location_id)
                                    <th>
                                        <select class="form-select select2" id="location_id" name="location_id" aria-label="{{ __('users.location_division') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($locations as $location)
                                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_employe_category_id)
                                    <th>
                                        <select class="form-select select2" id="employe_category_id" name="employe_category_id" aria-label="{{ __('app.employe_category') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($employe_categories as $employe_category)
                                            <option value="{{ $employe_category->id }}">{{ $employe_category->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_employer_id)
                                    <th>
                                        <select class="form-select select2" id="employer_id" name="employer_id" aria-label="{{ __('app.employer') }}" {{ optional(auth()->user()->role_user)->role_id == \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID ? 'disabled' : '' }}>
                                            <option value="">&nbsp;</option>
                                            @foreach ($employers as $employer)
                                            <option value="{{ $employer->id }}" {{ (optional(auth()->user()->role_user)->role_id == \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID && auth()->user()->employer_id == $employer->id) ? 'selected' : '' }}>{{ $employer->name }}</option>
                                            @endforeach
                                        </select>
                                        @if(optional(auth()->user()->role_user)->role_id == \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID)
                                        <input type="hidden" name="employer_id" value="{{ auth()->user()->employer_id }}">
                                        @endif
                                    </th>
                                    @endif
                                    @if ($is_visible_supervisor)
                                    <th class="no-label">
                                        <select class="form-select select2 ajax-users-select2" id="supervisor_id" name="supervisor_id" aria-label="{{ __('users.supervisor') }}">
                                            @foreach ($supervisors as $sup)
                                            <option value="{{ $sup->id }}" selected>{{ $sup->fullnames }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif

                                    @if ($is_visible_team_id)
                                    <th>
                                        <select class="form-select select2" id="team_id" name="team_id" aria-label="{{ __('users.team') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($teams as $team)
                                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif

                                    @if ($is_visible_section_id)
                                    <th>
                                        <select class="form-select select2" id="section_id" name="section_id" aria-label="{{ __('app.section') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($sections as $section)
                                            <option value="{{ $section->id }}">{{ $section->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif

                                    @if ($is_visible_work_id)
                                    <th>
                                        <select class="form-select select2" id="work_id" name="work_id" aria-label="{{ __('users.work') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($works as $work)
                                            <option value="{{ $work->id }}">{{ $work->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif

                                    @if ($is_visible_sub_job_id)
                                    <th>
                                        <select class="form-select select2" id="subjob_id" name="subjob_id" aria-label="{{ __('users.sub_posts') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($subjobs as $subjob)
                                            <option value="{{ $subjob->id }}">{{ $subjob->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif

                                    @if ($is_visible_job_family_id)
                                    <th>
                                        <select class="form-select select2" id="job_family_id" name="job_family_id" aria-label="{{ __('users.job_family') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($jobs_family as $job_family)
                                            <option value="{{ $job_family->id }}">{{ $job_family->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif

                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_is_lockout_resp)
                                    <th>
                                        <select class="form-select" id="lockout" name="lockout" aria-label="{{ __('app.is_responsible_lockout') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($lockouts as $key => $val)
                                            <option value="{{ $key }}">{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_is_procedure_resp)
                                    <th>
                                        <select class="form-select" id="procedure" name="procedure" aria-label="{{ __('app.is_responsible_procedure') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($procedures as $key => $val)
                                            <option value="{{ $key }}">{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    <th></th>
                                    @endif
                                    @if ($is_visible_minority)
                                    <th>
                                        <select class="form-select" id="minority" name="minority" aria-label="{{ __('app.minority') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($minorities as $key => $val)
                                            <option value="{{ $key }}">{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_job_status)
                                    <th>
                                        <select class="form-select" id="job_status" name="job_status" aria-label="{{ __('app.job_status') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($job_status as $job_st)
                                            <option value="{{ $job_st->id }}">{{$job_st->name}}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    @if ($is_visible_status)
                                    <th>
                                        <select class="form-select" id="status" name="status" aria-label="{{ __('app.status') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($status as $key => $val)
                                            <option value="{{ $key }}">{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    @endif
                                    <th>
                                        <input type="text" class="form-control daterange" id="date_last_login" name="date_last_login" />
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($users as $user)
                                <tr>
                                    <td class="sticky-search-button">
                                        {{-- Toujours afficher "Voir" --}}
                                        <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn icon btn-info" title="{{ __('app.view') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                <path d="M12 4c-4.9 0-8.8 5.1-8.8 6s3.9 6 8.8 6 8.8-5.1 8.8-6-3.9-6-8.8-6zm0 10c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4z" />
                                            </svg>
                                        </a>

                                        {{-- Calcul de la permission --}}
                                        @php
                                        $currentUser = Auth::user();
                                        $currentUsername = $currentUser->username ?? '';
                                        $currentRoleId = $currentUser->role_user->role->id ?? 0;
                                        $targetUsername = $user->username ?? '';
                                        $canManage = (
                                        $currentUsername === 'strainer1'
                                        ||
                                        (
                                        in_array($currentRoleId, [1, 4])
                                        &&
                                        $targetUsername !== 'strainer1'
                                        )
                                        );
                                        @endphp

                                        {{-- Afficher les boutons d'action SENSIBLES seulement si autorisé --}}
                                        @if($canManage)
                                            <a href="{{ route('users.edit', [$locale, $user->id]) }}" class="btn icon btn-warning" title="{{ __('app.edit') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                    <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('users.loginAs', [$locale, $user->id]) }}" class="btn icon btn-success" title="{{ __('users.login_as') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                                                    <path fill="currentColor" d="M10 11V8l5 4l-5 4v-3H1v-2zm-7.542 4h2.124A8.003 8.003 0 0 0 20 12A8 8 0 0 0 4.582 9H2.458C3.732 4.943 7.522 2 12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10c-4.478 0-8.268-2.943-9.542-7" />
                                                </svg>
                                            </a>

                                            @if($user->status == -10)
                                            <a href="{{ route('users.unlockAccount', [$locale, $user->id]) }}" class="btn icon btn-success" title="{{ __('users.unlock_account') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                    <path fill="currentColor" d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6h2c0-1.66 1.34-3 3-3s3 1.34 3 3v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z" />
                                                </svg>
                                            </a>
                                            @endif

                                            @if(in_array($user->status, \App\Models\User::STATUSES_ACTIVE))
                                            <a href="{{ route('users.reinitializePassword', [$locale, $user->id]) }}"
                                                class="btn icon btn-secondary"
                                                title="{{ __('auth.reset_password_button') }}"
                                                onclick="return confirm('{!! addslashes(__('auth.confirm_reset_password')) !!}');">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                    <path fill="currentColor" d="M12 4c-4.42 0-8 3.58-8 8s3.58 8 8 8s8-3.58 8-8h-2c0 3.31-2.69 6-6 6s-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35C16.17 4.78 14.2 4 12 4z" />
                                                </svg>
                                            </a>
                                            @endif

                                            <a href="javascript:void(0)"
                                                class="btn icon btn-danger btn-delete-user"
                                                title="{{ __('app.delete') }}"
                                                data-user-id="{{ $user->id }}"
                                                data-user-name="{{ $user->uid }} - {{ $user->lname }}, {{ $user->fname }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modal-delete-user">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                    <path fill="currentColor" d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41z" />
                                                </svg>
                                            </a>

                                            @if ($user->email || $user->email2) {{-- Correction : tu avais écrit "email" 2 fois --}}
                                            <a href="{{ route('users.sendNotification', [$locale, $user]) }}" class="btn icon btn-primary" title="{{ __('app.send_email') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail">
                                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                                    <polyline points="22,6 12,13 2,6"></polyline>
                                                </svg>
                                            </a>
                                            @endif

                                            <a href="{{ route('users.duplicate-find', [$locale, $user->id]) }}" class="btn icon btn-warning" title="{{ __('users.duplicate') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                                    <path d="M7 7c0-1.1.9-2 2-2h8c1.1 0 2 .9 2 2v10c0 1.1-.9 2-2 2H9c-1.1 0-2-.9-2-2V7zm-4 4c0-1.1.9-2 2-2h1v8c0 2.2 1.8 4 4 4h8v1c0 1.1-.9 2-2 2H5c-1.1 0-2-.9-2-2V11z"/>
                                                </svg>
                                            </a>
                                        @endif
                                    </td>
                                    <td class="sticky-search-button"><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->uid }}</a></td>
                                    <td class="sticky-search-button">{{ $user->fname }}</td>
                                    <td class="sticky-search-button">{{ $user->lname }}</td>
                                    @if ($is_visible_username)
                                    <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->username }}</a></td>
                                    @endif
                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_dateofbirth)
                                    <td>{{ $user->dateofbirth }}</td>
                                    @endif
                                    @if ($is_visible_seniority_date)
                                    <td>{{ $user->seniority_date }}</td>
                                    @endif
                                    @if ($is_visible_place_of_birth_id)
                                    <td>{{ optional($user->place_of_birth)->name }}</td>
                                    @endif
                                    @endif
                                    @if ($is_visible_person_id)
                                    <td>{{ $user->person_id }}</td>
                                    @endif
                                    @if ($is_visible_role)
                                    <td>{{ __('users.'.optional(optional($user->role_user)->role)->name )}}</td>
                                    @endif
                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_email)
                                    <td>{{ $user->email }}</td>
                                    @endif
                                    @if ($is_visible_email2)
                                    <td>{{ $user->email2 }}</td>
                                    @endif
                                    @endif
                                    @if ($is_visible_lang)
                                    <td>{{ $user->LangName }}</td>
                                    @endif
                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_sex)
                                    <td>{{ $sexes[$user->sex] ?? '' }}</td>
                                    @endif
                                    @endif
                                    @if ($is_visible_datestart)
                                    <td>{{ $user->datestart }}</td>
                                    @endif
                                    {{-- ✅ CORRECTION : condition datestop (et non datestart) --}}
                                    @if ($is_visible_datestop)
                                    <td>{{ $user->datestop }}</td>
                                    @endif
                                    @if ($is_visible_department_id)
                                    <td>{{ optional(($user->department))->name }}</td>
                                    @endif
                                    @if ($is_visible_subdepartment_id)
                                    <td>{{ optional(($user->subdepartment))->name }}</td>
                                    @endif
                                    @if ($is_visible_location_id)
                                    <td>{{ optional(($user->location))->name }}</td>
                                    @endif
                                    @if ($is_visible_employe_category_id)
                                    <td>{{ optional(($user->employee_category))->name }}</td>
                                    @endif 
                                    @if ($is_visible_employer_id)
                                    <td>{{ optional(($user->employer))->name }}</td>
                                    @endif
                                    @if ($is_visible_supervisor)
                                    <td>
                                        @if (isset($user->supervisors))
                                            @foreach ($user->supervisors as $sup)
                                            <span class="badge bg-secondary m-1">{{ $sup->fullnames }}</span>
                                            @endforeach
                                        @endif
                                    </td>
                                    @endif
                                    @if ($is_visible_team_id)
                                    <td>{{ optional(($user->team))->name }}</td>
                                    @endif

                                    @if ($is_visible_section_id)
                                    <td>{{ optional(($user->section))->name }}</td>
                                    @endif
                                    @if ($is_visible_work_id)
                                    <td>{{ optional($user->work)->name }}</td>
                                    @endif
                                    @if ($is_visible_sub_job_id)
                                    <td>{{ optional(($user->subjob))->name }}</td>
                                    @endif
                                    @if ($is_visible_job_family_id)
                                    <td>{{ optional($user->job_family)->name }}</td>
                                    @endif

                                    @if(!in_array(Auth::user()->role_user->role_id, [2, 3, 5]))
                                    @if ($is_visible_is_lockout_resp)
                                    <td class="text-center"><span class="badge {{ $user->is_lockout_resp == 1 ? 'bg-success' : 'bg-danger' }}">{{ $user->is_lockout_resp == 1 ? __('app.Yes') : __('app.No') }}</span></td>
                                    @endif
                                    @if ($is_visible_is_procedure_resp)
                                    <td class="text-center"><span class="badge {{ $user->is_procedure_resp == 1 ? 'bg-success' : 'bg-danger' }}">{{ $user->is_procedure_resp == 1 ? __('app.Yes') : __('app.No') }}</span></td>
                                    @endif
                                    <td class="text-center"><span class="badge {{ $user->is_adminreq == 1 ? 'bg-success' : 'bg-danger' }}">{{ $user->is_adminreq == 1 ? __('app.Yes') : __('app.No') }}</span></td>
                                    @endif
                                    @if ($is_visible_minority)
                                    <td class="text-center"><span class="badge {{ $user->minority == 1 ? 'bg-success' : 'bg-danger' }}">{{ $user->minority == 1 ? __('app.Yes') : __('app.No') }}</span></td>
                                    @endif
                                    @if ($is_visible_job_status)
                                    <td>
                                        @foreach ($job_status as $job_st)
                                        @if ($job_st->id == $user->job_status)
                                        {{ $job_st->name}}
                                        @endif
                                        @endforeach
                                    </td>
                                    @endif
                                    @if ($is_visible_status)
                                    {{-- <td><span class="badge {{ in_array($user->status, [1,2,3]) ? 'bg-success' : ($user->status == -10 ? 'bg-danger' : 'bg-warning') }}">{{ in_array($user->status, [1,2,3]) ? __('app.Active') : ($user->status == -10 ? __('app.Blocked') : __('app.Inactive')) }}</span></td> --}}
                                    <td class="text-center"><span class="badge {{ in_array($user->status, \App\Models\User::STATUSES_ACTIVE) ? 'bg-success' : 'bg-danger' }}">{{ in_array($user->status, \App\Models\User::STATUSES_ACTIVE) ? __('app.Yes') : __('app.No') }}</span></td>
                                    @endif
                                    <td>{{ $user->last_login_at }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
                <div class="scrool-btn">
                    <button class="btn btn-info scrool-btn-left" type="button" onclick="document.getElementById('table-users').scrollLeft -= 100;">
                        <i class="ti ti-arrow-big-left-line fs-6"></i>
                    </button>
                    <button class="btn btn-info scrool-btn-right" type="button" onclick="document.getElementById('table-users').scrollLeft += 100;">
                        <i class="ti ti-arrow-big-right-line fs-6"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="modal-dialog-confirm" tabindex="-1" aria-labelledby="modal-title" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modal-title">{{ __('app.confirm') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
                {{ __('app.are_you_sure') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                <button type="button" class="btn btn-primary" id="modal-confirm-button" onclick="performAction(document.getElementById('action').value)">{{ __('app.confirm') }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression d'utilisateur -->
<div class="modal fade" id="modal-delete-user" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="ti ti-alert-triangle fs-4 me-2"></i>
                    {{ __('users.delete_user_title') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 class="fw-bold mb-3" id="delete-user-name"></h6>
                <p>{!! __('users.delete_user_warning') !!}</p>
                <p class="text-muted small">{!! __('users.delete_user_note') !!}</p>
                <hr>
                <label class="form-label fw-bold">{{ __('users.delete_user_confirm_label') }}</label>
                <input type="text" class="form-control" id="delete-confirm-input" placeholder="{{ __('users.delete_user_confirm_placeholder') }}" autocomplete="off">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    {{ __('app.cancel') }}
                </button>
                <a href="#" class="btn btn-danger disabled" id="btn-confirm-delete-user">
                    <i class="ti ti-trash fs-5 me-1"></i>
                    {{ __('app.delete') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $(".daterange").val('');

        $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });

        <?php foreach ($parameters as $key => $val) { ?>
            $("#<?= $key ?>").val("<?= $val ?>").trigger("change");
            $("select#<?= $key ?>").change(function() {
                $("form#form-search").submit();
            });
        <?php } ?>

        set_sticky_cols(document.querySelector("table#table-users"), [1, 2, 3, 4]);
    });

    // Configuration des routes pour les actions en masse
    const routes = {
        reset: "{{ route('users.index', ['locale' => $locale, 'is_temporary' => 0]) }}",
        bulkstatus: "{{ route('users.bulk-edit-status', ['locale' => $locale]) }}",
        bulkeditselect: "{{ route('users.bulkEditSelect', ['locale' => $locale]) }}",
        enable: "{{ route('users.enableAllUsers', ['locale' => $locale]) }}",
        disable: "{{ route('users.disableAllUsers', ['locale' => $locale]) }}",
        exportqr: "{{ route('users.exportQrCodeUsers', ['locale' => $locale]) }}",
        blocked: "{{ route('users.showBlockedUsers', ['locale' => $locale]) }}"
    };

    function handleBulkAction() {
        var action = document.getElementById('action').value;
        var userRoleId = {{auth()->user()->role_user->role_id }};
        // Pour le rôle formateur (5), seulement permettre reset
        if (userRoleId === 5 && action !== 'reset') {
            alert("{{ __('users.action_not_allowed_for_role') }}");
            document.getElementById('action').value = '';
            return;
        }

        switch (action) {
            case 'bulkstatus':
                if (userRoleId !== 5) {
                    window.location.href = routes.bulkstatus;
                }
                break;
            case 'bulkeditselect':
                if (userRoleId !== 5) {
                    window.location.href = routes.bulkeditselect;
                }
                break;
            case 'enable':
                if (userRoleId !== 5) {
                    if (confirm("{{ __('users.confirm_enable_all') }}")) {
                        window.location.href = routes.enable;
                    }
                }
                break;
            case 'disable':
                if (userRoleId !== 5) {
                    if (confirm("{{ __('users.confirm_disable_all') }}")) {
                        window.location.href = routes.disable;
                    }
                }
                break;
            case 'exportqr':
                if (userRoleId !== 5) {
                    window.location.href = routes.exportqr;
                }
                break;
            case 'blocked':
                if (userRoleId !== 5) {
                    window.location.href = routes.blocked;
                }
                break;
            case 'reset':
                window.location.reload();
                break;
        }

        // Reset the select to default option
        document.getElementById('action').value = '';
    }

    function performAction(val) {
        let action = document.getElementById('action');
        if (routes[val]) {
            window.location.replace(routes[val]);
        }

        if (action.value == 'enable' || action.value == 'disable' || action.value == 'exportqr') {
            $('#modal-dialog-confirm').modal('hide');
            if (routes[action.value]) {
                window.location.replace(routes[action.value]);
            }
            action.value = "";
        }
    }

    // set_sticky_cols
    function set_sticky_cols(table, cols) {
        cols.forEach(colIndex => {
            let offset = 0;
            for (let j = 1; j < colIndex; j++) {
                const cell = table.querySelector(`tr:first-child td:nth-child(${j}), tr:first-child th:nth-child(${j})`);
                if (cell) {
                    offset += cell.offsetWidth;
                }
            }

            table.querySelectorAll(`td:nth-child(${colIndex}), th:nth-child(${colIndex})`).forEach(cell => {
                cell.style.position = "sticky";
                cell.style.left = offset + "px";
                cell.style.zIndex = 8;
            });
        });
    }

    // Modal de suppression d'utilisateur
    $(document).ready(function() {
        var deleteUserId = null;

        $('.btn-delete-user').on('click', function() {
            deleteUserId = $(this).data('user-id');
            var userName = $(this).data('user-name');
            $('#delete-user-name').text(userName);
            $('#delete-confirm-input').val('');
            $('#btn-confirm-delete-user').addClass('disabled').attr('href', '#');
        });

        $('#delete-confirm-input').on('input', function() {
            var val = $(this).val().toLowerCase().trim();
            if (val === 'supprimer' || val === 'delete' || val === 'eliminar') {
                $('#btn-confirm-delete-user')
                    .removeClass('disabled')
                    .attr('href', '{{ url($locale . "/management/users/destroy") }}/' + deleteUserId);
            } else {
                $('#btn-confirm-delete-user').addClass('disabled').attr('href', '#');
            }
        });

        // Reset on modal close
        $('#modal-delete-user').on('hidden.bs.modal', function() {
            $('#delete-confirm-input').val('');
            $('#btn-confirm-delete-user').addClass('disabled').attr('href', '#');
            deleteUserId = null;
        });
    });
</script>
@endsection
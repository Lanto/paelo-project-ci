@extends('layouts.app-bo')
@section('title', __("app.supervisor_dashboard"))
@section('content')
<style>
    #table-wrapper th:nth-child(1), #table-wrapper td:nth-child(1) { position: sticky; left: 0; z-index: 8; min-width: 184px; max-width: 184px; }
    #table-wrapper th:nth-child(2), #table-wrapper td:nth-child(2) { position: sticky; left: 184px; z-index: 8; min-width: 184px; max-width: 184px; }
    #table-wrapper th:nth-child(3), #table-wrapper td:nth-child(3) { position: sticky; left: 368px; z-index: 8; min-width: 184px; max-width: 184px; }
    #table-wrapper th:nth-child(4), #table-wrapper td:nth-child(4) { position: sticky; left: 552px; z-index: 8; min-width: 184px; max-width: 184px; }
    #table-wrapper td {text-wrap: auto;}
    .scrool-btn {
        position: fixed;
        bottom: 85px;
        right: 25px;
        z-index: 10;
    }
</style>
@php 
$is_visible_list = App\Helper\TableView::is_visible('visible');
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
$col_user = (!in_array(auth()->user()->role_user->role->id, [2, 3, 5])) ? $col_user_visible : $col_user_visible - 5;
@endphp

@php
$is_visible_training_list = App\Helper\TableView::is_visible_training('visible_dashboard');
$col_training_visible = 0;
foreach ($is_visible_training_list as $var => $val)
{
    $str = '$' . $var . ' = ' . $val . ';';
    eval($str);
    if ($val)
    {
        $col_training_visible++;
    }
}
$is_visible_training_section_id = $is_visible_training_section_id ?? 0;
$is_visible_training_work_id = $is_visible_training_work_id ?? 0;
// $col_user += $col_training_visible;
@endphp
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <i class="ti ti-dashboard fs-7"></i>
                            {{ __("app.supervisor_dashboard") }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('dashboard.supervisor.export-csv', [$locale]) }}" class="btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-file-export fs-4"></i>
                            {{ __("app.export_to_csv") }}
                        </a>
                        <a href="{{ route('dashboard.supervisor.export-excel', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-file-type-xls fs-4"></i>
                            {{ __("app.export_to_excel") }}
                        </a>
                        <a href="{{ route('tm-view.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 ms-0">
                        <h4 class="card-title">{{ __('app.legend') }}</h4>
                    </div>
                    <div class="col-md-10">
                        <div class="row">
                            <div class="col-md-3">
                                <button type="button" class="btn d-flex bg-light-subtle w-100 d-block text-dark">
                                    {{ __('app.not_assigned') }}
                                    <span class="badge ms-auto text-bg-light">{{ $result_legend['not_assigned'] }}</span>
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn d-flex bg-danger-subtle w-100 d-block text-danger">
                                    {{ __('app.assigned_but_no_activity_done') }}
                                    <span class="badge ms-auto text-bg-danger">{{ $result_legend['assigned_but_no_activity_done'] }}</span>
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn d-flex bg-warning-subtle w-100 d-block text-warning">
                                    {{ __('app.assigned_and_in_progress') }}
                                    <span class="badge ms-auto text-bg-warning">{{ $result_legend['assigned_and_in_progress'] }}</span>
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn d-flex bg-success-subtle w-100 d-block text-success">
                                    {{ __('app.finished') }}
                                    <span class="badge ms-auto text-bg-success">{{ $result_legend['finished'] }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <form action="{{ route('dashboard.supervisor', $locale) }}" method="GET" id="form-search">
            <div class="card">
                <div class="accordion" id="accordion_filters">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading_filters">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_filters" aria-expanded="true" aria-controls="collapse_filters">
                                <h4 class="card-title">
                                    <i class="ti ti-filter fs-7"></i>
                                    {{ __('app.filters') }}
                                </h4>
                            </button>
                        </h2>
                        <div id="collapse_filters" class="accordion-collapse collapse show" aria-labelledby="heading_filters" data-bs-parent="#accordion_filters">
                            <div class="accordion-body">
                                <div class="d-md-flex align-items-center justify-content-between">
                                    <div class="mb-4 mb-md-0">
                                        <h5 class="card-title-x">
                                            <i class="ti ti-user fs-5"></i>
                                            {{ __('app.user_filters') }}
                                        </h5>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between gap-6">
                                        <i class="ti ti-user fs-7"></i>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="matricule_id" name="matricule_id" placeholder="{{ __('app.matricule_id') }}" />
                                            <label for="matricule_id">{{ __('app.matricule_id') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="user_id" name="user_id" aria-label="{{ __('app.user_id') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->lname }}, {{ $user->fname }} ({{ $user->uid }})</option>
                                                @endforeach
                                            </select>
                                            <label for="user_id">{{ __('app.name') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="username" name="username" placeholder="{{ __('users.username') }}" />
                                            <label for="username">{{ __('users.username') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="role_id" name="role_id" aria-label="{{ __('users.role') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="role_id">{{ __('users.role') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="department_id" name="department_id" aria-label="{{ __('app.department') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="department_id">{{ __('app.department') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="subdepartment_id" name="subdepartment_id" aria-label="{{ __('app.sub_department') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($subdepartments as $subdepartment)
                                                <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="subdepartment_id">{{ __ ('app.subdepartment') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="employer_id" name="employer_id" aria-label="{{ __('app.employer') }}" {{ auth()->user()->role_user->role_id == 6 ? 'disabled' : '' }}>
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($employers as $employer)
                                                <option value="{{ $employer->id }}" {{ (auth()->user()->role_user->role_id == 6 && auth()->user()->employer_id == $employer->id) ? 'selected' : '' }}>{{ $employer->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="employer_id">{{ __('app.employer') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="location_id" name="location_id" aria-label="{{ __('users.location_division') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($locations as $location)
                                                <option value="{{ $location->id }}">{{ $location->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="location_id">{{ __('users.location_division') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="team_id" name="team_id" aria-label="{{ __('users.team') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($teams as $team)
                                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="team_id">{{ __('users.team') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="employe_category_id" name="employe_category_id" aria-label="{{ __('app.employe_category') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($employe_categories as $employe_category)
                                                <option value="{{ $employe_category->id }}">{{ $employe_category->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="employe_category_id">{{ __('app.employe_category') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-none">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="place_of_birth_id" name="place_of_birth_id" aria-label="{{ __('users.place_of_birth_id') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($place_of_births as $place_of_birth)
                                                <option value="{{ $place_of_birth->id }}">{{ $place_of_birth->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="place_of_birth_id">{{ __('users.place_of_birth') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-none">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="minority" name="minority" aria-label="{{ __('app.minority') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($minorities as $key => $val)
                                                <option value="{{ $key }}">{{ $val }}</option>
                                                @endforeach
                                            </select>
                                            <label for="minority">{{ __('app.minority') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="sex" name="sex" aria-label="{{ __('users.sex') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($sexes as $key => $val)
                                                <option value="{{ $key }}">{{ $val }}</option>
                                                @endforeach
                                            </select>
                                            <label for="sex">{{ __('users.sex') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="job_status" name="job_status" aria-label="{{ __('users.job_status') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($jobs_status as $status)
                                                <option value="{{ $status->id }}">
                                                    {{ $status->company_id == 1 ? '' : '' }}{{ $status->company_id == 1 ? $status->name : $status->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <label for="job_status">{{ __('users.job_status') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="section_id" name="section_id" aria-label="{{ __('users.section') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($sections as $section)
                                                <option value="{{ $section->id }}">{{ $section->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="section_id">{{ __('users.section') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="work_id" name="work_id" aria-label="{{ __('menus.jobs') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                    @foreach ($works as $work)
                                                        <option value="{{ $work->id }}">{{ $work->name }}</option>
                                                    @endforeach
                                            </select>
                                            <label for="work_id">{{ __('menus.jobs') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="subjob_id" name="subjob_id" aria-label="{{ __('menus.sub_postes') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($subjobs as $subjob)
                                                <option value="{{ $subjob->id }}">{{ $subjob->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="subjob_id">{{ __('menus.sub_postes') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="job_family_id" name="job_family_id" aria-label="{{ __('menus.job_family') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($job_families as $job_family)
                                                <option value="{{ $job_family->id }}">{{ $job_family->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="job_family_id">{{ __('menus.job_family') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-none">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="procedure" name="procedure" aria-label="{{ __('app.is_responsible_procedure') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($procedures as $key => $val)
                                                <option value="{{ $key }}">{{ $val }}</option>
                                                @endforeach
                                            </select>
                                            <label for="procedure">{{ __('users.is_responsible_procedure') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-none">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="lockout" name="lockout" aria-label="{{ __('app.is_responsible_lockout') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($lockouts as $key => $val)
                                                <option value="{{ $key }}">{{ $val }}</option>
                                                @endforeach
                                            </select>
                                            <label for="lockout">{{ __('app.is_responsible_lockout') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="lang" name="lang" aria-label="{{ __('users.language') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($langs as $lang)
                                                <option value="{{ $lang->code }}">{{ $lang->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="lang">{{ __('users.language') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="user_status" name="user_status" aria-label="{{ __('app.user_status') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($user_status as $key => $val)
                                                <option value="{{ $key }}">{{ $val }}</option>
                                                @endforeach
                                            </select>
                                            <label for="user_status">{{ __('app.user_status') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2 ajax-users-select2" id="supervisor_id" name="supervisor_id" aria-label="{{ __('users.supervisor') }}">
                                                @foreach ($supervisors as $sup)
                                                    @if ($sup->id == ($parameters['supervisor_id'] ?? 0))
                                                        <option value="{{ $sup->id }}" selected>{{ $sup->fullnames }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            <label for="supervisor_id">{{ __('users.supervisor') }}</label>
                                        </div>
                                    </div>
                                </div>
                                <br />
                                <div class="d-md-flex align-items-center justify-content-between">
                                    <div class="mb-4 mb-md-0">
                                        <h5 class="card-title-x">
                                            <i class="ti ti-clipboard-list fs-5"></i>
                                            {{ __('app.training_filters') }}
                                        </h5>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between gap-6">
                                        <i class="ti ti-clipboard-list fs-7"></i>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="platform_id" name="platform_id" aria-label="{{ __('app.platform') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($platforms as $platform)
                                                <option value="{{ $platform->id }}">{{ $platform->type }}</option>
                                                @endforeach
                                            </select>
                                            <label for="platform_id">{{ __('app.platform') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="category_id" name="category_id" aria-label="{{ __('app.category') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->new_name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="category_id">{{ __('app.category') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="training_id" name="training_id" aria-label="{{ __('app.training_name') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($trainings as $training)
                                                <option value="{{ $training->id }}">{{ $training->name }} [{{ $training->prefix }}]</option>
                                                @endforeach
                                            </select>
                                            <label for="training_id">{{ __('app.training_name') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="training_prefix" name="training_prefix" aria-label="{{ __('app.training_prefix') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($trainings as $training)
                                                <option value="{{ $training->prefix }}">{{ $training->prefix }}</option>
                                                @endforeach
                                            </select>
                                            <label for="training_prefix">{{ __('app.training_prefix') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control daterange" autocomplete="off" id="assigned_date" name="assigned_date" placeholder="{{ __('app.assigned_date') }}" />
                                            <label for="assigned_date">{{ __('app.assigned_date') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control daterange" autocomplete="off" id="due_date" name="due_date" placeholder="{{ __('app.due_date') }}" />
                                            <label for="due_date">{{ __('app.due_date') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control daterange" autocomplete="off" id="completion_date" name="completion_date" placeholder="{{ __('app.completion_date') }}" />
                                            <label for="completion_date">{{ __('app.completion_date') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control daterange" autocomplete="off" id="refresh_date" name="refresh_date" placeholder="{{ __('app.refresh_date') }}" />
                                            <label for="refresh_date">{{ __('app.refresh_date') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control daterange" autocomplete="off" id="activity_date" name="activity_date" placeholder="{{ __('app.activity_date') }}" />
                                            <label for="activity_date">{{ __('app.activity_date') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" id="training_status" name="training_status" aria-label="{{ __('app.training_status') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($training_status as $key => $val)
                                                {{-- Masquer l'option "Besoin de pratique" (Need for Practice) du filtre --}}
                                                @if ($key !== 'Need for Practice')
                                                <option value="{{ $key }}">{{ $val }}</option>
                                                @endif
                                                @endforeach
                                            </select>
                                            <label for="training_status">{{ __('app.training_status') }}</label>
                                        </div>
                                    </div>
                                    @if ($is_visible_training_department_id)
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="training_department_id" name="training_department_id" aria-label="{{ __('app.training_department') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="training_department_id">{{ __('app.training_department') }}</label>
                                        </div>
                                    </div>
                                    @endif
                                    @if ($is_visible_training_section_id)
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="training_section_id" name="training_section_id" aria-label="{{ __('app.training_section') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($sections as $section)
                                                <option value="{{ $section->id }}">{{ $section->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="training_section_id">{{ __('app.training_section') }}</label>
                                        </div>
                                    </div>
                                    @endif
                                    @if ($is_visible_training_work_id)
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="training_work_id" name="training_work_id" aria-label="{{ __('app.training_work') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($works as $work)
                                                <option value="{{ $work->id }}">{{ $work->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="training_work_id">{{ __('app.training_work') }}</label>
                                        </div>
                                    </div>
                                    @endif
                                    @if ($is_visible_training_subdepartment_id)
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="training_subdepartment_id" name="training_subdepartment_id" aria-label="{{ __('app.training_sub_department') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($subdepartments as $subdepartment)
                                                <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="training_subdepartment_id">{{ __ ('app.training_sub_department') }}</label>
                                        </div>
                                    </div>
                                    @endif
                                    @if ($is_visible_training_location_id)
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="training_location_id" name="training_location_id" aria-label="{{ __('app.training_location_division') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($locations as $location)
                                                <option value="{{ $location->id }}">{{ $location->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="training_location_id">{{ __('app.training_location_division') }}</label>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="trainer_id" name="trainer_id" aria-label="{{ __('app.trainer') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($trainers as $trainer)
                                                <option value="{{ $trainer->id }}">
                                                    {{ $trainer->fname}} {{ $trainer->lname}} ({{ $trainer->training_institution}}) @if (!$trainer->user_id) [Ext]@endif
                                                </option>
                                                @endforeach
                                            </select>
                                            <label for="trainer_id">{{ __('app.trainer') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="training_demand_team_id" name="training_demand_team_id" aria-label="{{ __('app.training_demand_team') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($teams as $team)
                                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="training_demand_team_id">{{ __('app.training_demand_team') }}</label>
                                        </div>
                                    </div>
                                    <!--
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="training_demand_id" name="training_demand_id" placeholder="{{ __('app.training_demand_id') }}" />
                                            <label for="training_demand_id">{{ __('app.training_demand_id') }}</label>
                                        </div>
                                    </div>
                                    -->
                                    @if ($is_visible_equipement_id)
                                    <div class="col-md-3">
                                        <div class="form-floating mb-3 select2-auto-height">
                                            <select class="form-select select2" id="equipement_id" name="equipement_id" aria-label="{{ __('app.equipement') }}">
                                                <option value="">{{ __('app.select') }} ...</option>
                                                @foreach ($equipements as $equipement)
                                                <option value="{{ $equipement->id }}">{{ $equipement->name }}</option>
                                                @endforeach
                                            </select>
                                            <label for="equipement_id">{{ __('app.equipement') }}</label>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="form-actions">
                                    <div class="card-body text-center">
                                        <button type="submit" class="btn btn-primary" title="{{ __('app.submit') }}" data-bs-toggle="tooltip">
                                            <i class="ti ti-filter fs-4"></i>
                                            {{ __('app.submit') }}
                                        </button>
                                        <a class="btn btn-danger ms-3" href="{{ route('dashboard.supervisor', $locale) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip">
                                            <i class="ti ti-filter-off fs-4"></i>
                                            {{ __('app.reset_filter') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="d-md-flex align-items-center justify-content-between m-3">
                    <div class="mb-4 mb-md-0">
                        <h5 class="card-title">
                            <span>
                                <i class="ti ti-user fs-6"></i>{{ __("app.users_number") }} : {{ count($result_stats['users']) }}
                            </span>
                            <span class="ms-3 me-3">|</span>
                            <span>
                                 <i class="ti ti-clipboard-list fs-6"></i></i>{{ __("app.trainings_number") }} : {{ count($result_stats['trainings']) }}
                            </span>
                        </h5>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <button type="button" class="btn btn-success ms-3" onclick="document.location.reload()" title="{{ __('calendar.list') }}" data-bs-toggle="tooltip">
                            <i class="ti ti-refresh fs-4"></i>
                            {{ __('app.refresh_') }}
                        </button>
                    </div>
                </div>
                <div class="scrool-btn">
                    <button class="btn btn-info scrool-btn-left" type="button" onclick="document.getElementById('table-wrapper').scrollLeft -= 100;">
                        <i class="ti ti-arrow-big-left-line fs-6"></i>
                    </button>
                    <button class="btn btn-info scrool-btn-right" type="button" onclick="document.getElementById('table-wrapper').scrollLeft += 100;">
                        <i class="ti ti-arrow-big-right-line fs-6"></i>
                    </button>
                </div>
                <div class="card-body">
                    <div class="{{ $setting->table_div_class }}" id="table-wrapper">
                        <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="sticky-search-button"></th>
                                    <th class="sticky-search-button text-center fs-5">{{ __('app.user') }}</th>
                                    <th class="sticky-search-button"></th>
                                    <th class="sticky-search-button"></th>
                                    <td colspan="{{ $col_user - 4 }}" class="text-center fs-5"></td>
                                    @php $i = 0; @endphp
                                    @foreach ($result_categories as $type_id => $type)
                                        @php $category = $type['category']; $platform = $type['platform']; @endphp
                                        <th colspan="{{ count($result_trainings[$type_id]) }}" class="text-center fs-5 {{ match($i%3) {0 => 'table-success', 1 => 'table-warning', 2 => 'table-danger'} }}">
                                            {{ __('menus.' . $category->code) }} {{ $platform ? ' | ' . $platform->type : '' }}
                                        </th>
                                        @php $i++; @endphp
                                    @endforeach
                                </tr>
                                <tr class="table-info">
                                    <th class="sticky-search-button">{{ __("app.matricule_id") }}</th>
                                    <th class="sticky-search-button">{{ __("app.last_name") }}</th>
                                    <th class="sticky-search-button">{{ __("app.first_name") }}</th>
                                    <th class="sticky-search-button">{{ __("users.username") }}</th>
                                    @if ($is_visible_person_id)<th>{{ __("users.person_id") }}</th>@endif
                                    @if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5]))
                                    @if ($is_visible_email)<th>{{ __('users.corporate_e_mail') }}</th>@endif
                                    @if ($is_visible_email2)<th>{{ __('users.personal_e_mail') }}</th>@endif
                                    @endif
                                    @if ($is_visible_status)<th>{{ __('app.user_status') }}</th>@endif
                                    @if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5]))
                                    @if ($is_visible_place_of_birth_id)<th>{{ __('users.place_of_birth') }}</th>@endif
                                    @if ($is_visible_dateofbirth)<th>{{ __('users.date_of_birth') }}</th>@endif
                                    @if ($is_visible_seniority_date)<th>{{ __('users.seniority_date') }}</th>@endif
                                    @endif
                                    @if ($is_visible_sex)<th>{{ __('users.sex') }}</th>@endif
                                    @if ($is_visible_datestart)<th>{{ __('users.start_date') }}</th>@endif
                                    @if ($is_visible_datestop)<th>{{ __('users.stop_date') }}</th>@endif
                                    @if ($is_visible_department_id)<th>{{ __('users.department') }}</th>@endif
                                    @if ($is_visible_subdepartment_id)<th>{{ __('users.sub_department') }}</th>@endif
                                    @if ($is_visible_employer_id)<th>{{ __('users.employer') }}</th>@endif
                                    @if ($is_visible_supervisor)<th>{{ __('users.supervisor') }}</th>@endif
                                    @if ($is_visible_location_id)<th>{{ __('users.location_division') }}</th>@endif
                                    @if ($is_visible_team_id)<th>{{ __('users.team') }}</th>@endif
                                    @if ($is_visible_employe_category_id)<th>{{ __('app.employee_category') }}</th>@endif
                                    @if ($is_visible_minority)<th>{{ __('app.minority') }}</th>@endif
                                    @if ($is_visible_is_procedure_resp)<th>{{ __('app.procedure_responsible') }}</th>@endif
                                    @if ($is_visible_is_lockout_resp)<th>{{ __('app.lockout_responsible') }}</th>@endif
                                    @if ($is_visible_job_status)<th>{{ __('users.job_status') }}</th>@endif
                                    @if ($is_visible_section_id)<th>{{ __("users.section") }}</th>@endif
                                    @if ($is_visible_work_id)<th>{{ __('users.job') }}</th>@endif
                                    @if ($is_visible_sub_job_id)<th>{{ __('users.sub_posts') }}</th>@endif
                                    @if ($is_visible_job_family_id)<th>{{ __('users.job_family') }}</th>@endif
                                    @if ($is_visible_lang)<th>{{ __("users.lang") }}</th>@endif
                                    @if ($is_visible_role)<th>{{ __("users.role") }}</th>@endif
                                    @if ($is_visible_company_id)<th>{{ __("users.company") }}</th>@endif
                                    @if ($is_visible_nap)<th>{{ __("users.nas") }}</th>@endif
                                    @if ($is_visible_port_attach_id)<th>{{ __("users.portofregistry") }}</th>@endif
                                    @php $i = 0; @endphp
                                    @foreach ($result_categories as $type_id => $type)
                                        @php $category = $type['category']; $platform = $type['platform']; @endphp
                                        @foreach ($result_trainings[$type_id] as $training_id => $training)
                                            <th class="text-center {{ match($i%3) {0 => 'table-success', 1 => 'table-warning', 2 => 'table-danger'} }}" data-bs-toggle-tooltip="{{ __('menus.' . $category->code) }}">
                                                {{ $training->name }}
                                                @if (($is_visible_training_section_id ?? false) && $training->section->name)
                                                    <br><span class="text-muted small">{{ __('app.training_section') }} : {{ $training->section->name }}</span>
                                                @endif
                                                @if (($is_visible_training_work_id ?? false) && $training->work->name)
                                                    <br><span class="text-muted small">{{ __('app.training_work') }} : {{ $training->work->name }}</span>
                                                @endif
                                            </th>
                                            @php $i++; @endphp
                                        @endforeach
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($result_users as $user_id => $line_user)
                                @php $assigned_trainings = $result[$user_id]; @endphp
                                <tr>
                                    <td>{{ $line_user->uid }}</td>
                                    <td>
                                        <a href="javascript:void(0)" class="text-info edit user-detail" data-id="{{ $line_user->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-user-detail" data-bs-toggle-tooltip="{{ __('app.details') }}">
                                            {{ $line_user->lname }}
                                        </a>
                                    </td>
                                    <td>{{ $line_user->fname }}</td>
                                    <td>{{ $line_user->username }}</td>
                                    @if ($is_visible_person_id)<td>{{ $line_user->person_id }}</td>@endif
                                    @if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5]))
                                    @if ($is_visible_email)<td>{{ $line_user->email }}</td>@endif
                                    @if ($is_visible_email2)<td>{{ $line_user->email2 }}</td>@endif
                                    @endif
                                    @if ($is_visible_status)<td class="text-center">{!! in_array($line_user->status, \App\Models\User::STATUSES_ACTIVE) ? '<i class="ti ti-circle-check text-success fs-4"></i>' : '' !!}</td>@endif
                                    @if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5]))
                                    @if ($is_visible_place_of_birth_id)<td>{{ $line_user->place_of_birth->name }}</td>@endif
                                    @if ($is_visible_dateofbirth)<td>{{ $line_user->dateofbirth }}</td>@endif
                                    @if ($is_visible_seniority_date)<td>{{ $line_user->seniority_date }}</td>@endif
                                    @endif
                                    @if ($is_visible_sex)<td>{{ $sexes[$line_user->sex] ?? '' }}</td>@endif
                                    @if ($is_visible_datestart)<td>{{ $line_user->datestart }}</td>@endif
                                    @if ($is_visible_datestop)<td>{{ $line_user->datestop }}</td>@endif
                                    @if ($is_visible_department_id)<td>{{ $line_user->department->name }}</td>@endif
                                    @if ($is_visible_subdepartment_id)<td>{{ $line_user->subdepartment->name }}</td>@endif
                                    @if ($is_visible_employer_id)<td>{{ $line_user->employer->name }}</td>@endif
                                    @if ($is_visible_supervisor)
                                    <td>
                                        @foreach ($line_user->supervisors as $sup)
                                        <span class="badge bg-secondary m-1">{{ $sup->fullnames }}</span>
                                        @endforeach
                                    </td>
                                    @endif
                                    @if ($is_visible_location_id)<td>{{ $line_user->location->name }}</td>@endif
                                    @if ($is_visible_team_id)<td>{{ $line_user->team->name }}</td>@endif
                                    @if ($is_visible_employe_category_id)<td>{{ $line_user->employee_category->name ?? '' }}</td>@endif
                                    @if ($is_visible_minority)<td class="text-center">{!! $line_user->minority ? '<i class="ti ti-circle-check text-success fs-4"></i>' : '' !!}</td>@endif
                                    @if ($is_visible_is_procedure_resp)<td class="text-center">{!! $line_user->is_procedure_resp ? '<i class="ti ti-circle-check text-success fs-4"></i>' : '' !!}</td>@endif
                                    @if ($is_visible_is_lockout_resp)<td class="text-center">{!! $line_user->is_lockout_resp ? '<i class="ti ti-circle-check text-success fs-4"></i>' : '' !!}</td>@endif
                                    @if ($is_visible_job_status)<td>{{ ($jobs_status[$line_user->job_status]->name ?? '') ? __('app.' . ($jobs_status[$line_user->job_status]->name ?? '')) : '' }}</td>@endif
                                    @if ($is_visible_section_id)<td>{{ $line_user->section->name ?? '' }}</td>@endif
                                    @if ($is_visible_work_id)<td>{{ $line_user->work->name ?? '' }}</td>@endif
                                    @if ($is_visible_sub_job_id)<td>{{ $line_user->subjob->name ?? '' }}</td>@endif
                                    @if ($is_visible_job_family_id)<td>{{ $line_user->job_family->name ?? '' }}</td>@endif
                                    @if ($is_visible_lang)<td>{{ $line_user->LangCode }}</td>@endif
                                    @if ($is_visible_role)<td>{{ $line_user->role_user->role->name ?? '' }}</td>@endif
                                    @if ($is_visible_company_id)<td>{{ $line_user->company->name ?? '' }}</td>@endif
                                    @if ($is_visible_nap)<td>{{ $line_user->nas }}</td>@endif
                                    @if ($is_visible_port_attach_id)<td>{{ $line_user->port_attach->port_name ?? '' }}</td>@endif
                                    @foreach ($result_categories as $category_id => $category)
                                        @foreach ($result_trainings[$category_id] as $training_id => $training)
                                            @php $state = $assigned_trainings[$category_id][$training_id] ?? false; @endphp
                                            @if ($state)
                                            <td class="text-center {{ $state['color'] }}" 
                                                data-bs-toggle-tooltip="{{ $line_user->lname }} {{ $line_user->fname }} => {{ $training->name }}">
                                                {{ $state['value'] }}%
                                            </td>
                                            @else
                                            <td class="text-center bg-light"></td>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </tr>
                                @endforeach
                                @if (!count($result_users))
                                <tr>
                                    <td colspan="{{ $col_user }}">
                                        {{ __('app.no_results_found') }}
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

<!-- Modal dialog detail  -->
<div id="modal-dialog-user-detail" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-user-detail-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title text-white">
                    {{ __('app.user') }} : <span id="user-detail-name"></span>
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body-content-user-detail">
                {{ __('message.loading_please_wait') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $(".daterange").val('');

        $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });

        <?php foreach ($parameters as $key => $val) { ?>
            $("#<?= $key ?>").val("<?= $val ?>").trigger("change");
        <?php } ?>

        $("a.user-detail").click(function() {
            $("#modal-body-content-user-detail").html("{{ __('message.loading_please_wait') }}");
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("dashboard.user-detail", [$locale]) }}',
                type: 'GET',
                data: {
                    user_id: id
                },
                dataType: 'html',
                success: function(response) {
                    $("#modal-body-content-user-detail").html(response);
                }
            });
        });
    });
</script>
@endsection
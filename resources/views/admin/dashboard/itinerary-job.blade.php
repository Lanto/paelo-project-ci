@extends('layouts.app-bo')
@section('title', __("app.itinerary_job_dashboard"))
@section('content')
@php
$is_visible_list = App\Helper\TableView::is_visible('visible_total');
foreach ($is_visible_list as $var => $val)
{
    $$var = $val;
}
@endphp
<style>
    #table-wrapper th:nth-child(1), #table-wrapper td:nth-child(1) { position: sticky; left: 0; z-index: 8; min-width: 184px; max-width: 184px; }
    #table-wrapper th:nth-child(2), #table-wrapper td:nth-child(2) { position: sticky; left: 184px; z-index: 8; min-width: 184px; max-width: 184px; }
    #table-wrapper th:nth-child(3), #table-wrapper td:nth-child(3) { position: sticky; left: 368px; z-index: 8; min-width: 184px; max-width: 184px; }
    #table-wrapper th:nth-child(4), #table-wrapper td:nth-child(4) { position: sticky; left: 552px; z-index: 8; min-width: 184px; max-width: 184px; }
    #table-wrapper th:nth-child(5), #table-wrapper td:nth-child(5) { position: sticky; left: 736px; z-index: 8; min-width: 200px; }
    #table-wrapper td {text-wrap: auto;}
    .scrool-btn {
        position: fixed;
        bottom: 85px;
        right: 25px;
        z-index: 10;
    }
    #table-wrapper th, #table-wrapper td {
        vertical-align: middle;
    }
</style>
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <i class="ti ti-gauge fs-7"></i>
                            {{ __("app.itinerary_job_dashboard") }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                       <!-- <a href="{{ route('dashboard.itinerary-job.export-csv', [$locale]) }}" class="btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-file-export fs-4"></i>
                            {{ __("app.export_to_csv") }}
                        </a>-->
                        <a href="{{ route('dashboard.itinerary-job.export-excel', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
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
                            <div class="col-md-2">
                                <button type="button" class="btn d-flex bg-light-subtle w-100 d-block text-dark">
                                    {{ __('app.not_assigned') }}
                                   <!--  <span class="badge ms-auto text-bg-light">{{ $result_legend['not_assigned'] }}</span>-->
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn d-flex bg-danger-subtle w-100 d-block text-danger">
                                    {{ __('app.assigned_but_no_activity_done') }}
                                    <!-- <span class="badge ms-auto text-bg-danger">{{ $result_legend['assigned_but_no_activity_done'] }}</span> -->
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn d-flex bg-warning-subtle w-100 d-block text-warning">
                                    {{ __('app.assigned_and_in_progress') }}
                                   <!--  <span class="badge ms-auto text-bg-warning">{{ $result_legend['assigned_and_in_progress'] }}</span> -->
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn d-flex bg-success-subtle w-100 d-block text-success">
                                    {{ __('app.finished') }}
                                   <!--  <span class="badge ms-auto text-bg-success">{{ $result_legend['finished'] }}</span> -->
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn d-flex bg-secondary-subtle w-100 d-block text-muted fst-italic">
                                    {{ __('app.session_to_schedule') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <form action="{{ route('dashboard.itinerary-job', $locale) }}" method="GET" id="form-search" target="_blank">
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
                                                    @php
                                                        $roleKey = 'users.' . $role->name;
                                                        $roleLabel = __($roleKey);
                                                        if ($roleLabel === $roleKey) { $roleLabel = $role->name; }
                                                    @endphp
                                                    <option value="{{ $role->id }}">{{ $roleLabel }}</option>
                                                @endforeach
                                            </select>
                                            <label for="role_id">{{ __('users.role') }}</label>
                                        </div>
                                    </div>
                                    @if ($is_visible_department_id ?? true)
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
                                    @endif
                                    @if ($is_visible_subdepartment_id ?? true)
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
                                    @endif
                                    @if ($is_visible_employer_id ?? true)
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
                                    @endif
                                    @if ($is_visible_location_id ?? true)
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
                                    @endif
                                    @if ($is_visible_team_id ?? true)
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
                                    @endif
                                    @if ($is_visible_employe_category_id ?? true)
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
                                    @endif
                                    @if ($is_visible_place_of_birth_id ?? true)
                                    <div class="col-md-3">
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
                                    @endif
                                    @if ($is_visible_minority ?? true)
                                    <div class="col-md-3">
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
                                    @endif
                                    @if ($is_visible_sex ?? true)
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
                                    @endif
                                    @if ($is_visible_job_status ?? true)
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
                                    @endif
                                    @if ($is_visible_section_id ?? true)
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
                                    @endif
                                    @if ($is_visible_work_id ?? true)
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
                                    @endif
                                    @if ($is_visible_sub_job_id ?? true)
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
                                    @endif
                                    @if ($is_visible_job_family_id ?? true)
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
                                    @endif
                                    @if ($is_visible_lang ?? true)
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
                                    @endif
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
                                    @if ($is_visible_training_section_id ?? true)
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
                                    @if ($is_visible_training_work_id ?? true)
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
                                    <div class="col-md-6">
                                        <div class="form mb-3">
                                            <label for="job_training_group_prefix_id">{{ __('app.prefix') }} - {{ __('app.job_itinerary') }}</label>
                                            <select class="form-select select2" id="job_training_group_prefix_id" name="job_training_group_prefix_id[]" aria-label="{{ __('app.job_itinerary') }}" multiple="multiple">
                                                @foreach ($job_training_groups_prefix as $job_training_group) 
                                                <option value="{{ $job_training_group->id }}">{{ $job_training_group->prefix }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form mb-3">
                                            <label for="job_training_group_id">{{ __('app.name') }} - {{ __('app.job_itinerary') }}</label>
                                            <select class="form-select select2" id="job_training_group_id" name="job_training_group_id[]" aria-label="{{ __('app.prefix') }} - {{ __('app.job_itinerary') }}" multiple="multiple">
                                                @foreach ($job_training_groups as $job_training_group)
                                                <option value="{{ $job_training_group->id }}">{{ $job_training_group->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <div class="card-body text-center">
                                        <button type="submit" class="btn btn-primary" title="{{ __('app.submit') }}" data-bs-toggle="tooltip">
                                            <i class="ti ti-filter fs-4"></i>
                                            {{ __('app.submit') }}
                                        </button>
                                        <a class="btn btn-danger ms-3" href="{{ route('dashboard.itinerary-job', $locale) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip">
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
                        @php
                            $filtered_jtg_ids_count = array_keys($result_job_training_groups);
                            $displayed_users_count = 0;
                            foreach ($result_users as $uid => $u) {
                                $u_itins = array_keys($result_itinerary_job[$uid] ?? []);
                                if (!empty(array_intersect($u_itins, $filtered_jtg_ids_count)) || count($filtered_jtg_ids_count) == 0) {
                                    $displayed_users_count++;
                                }
                            }
                        @endphp
                        <h5 class="card-title">
                            <span>
                                <i class="ti ti-user fs-6"></i>{{ __("app.users_number") }} : {{ $pagination->total() ?? $displayed_users_count }}
                            </span>
                            <span class="ms-3 me-3">|</span>
                            <span>
                                 <i class="ti ti-clipboard-list fs-6"></i>{{ __("app.job_itinerary_number") }} : {{ count($result_job_training_groups) }}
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
                @php
                    // Calculer dynamiquement le nombre de colonnes utilisateur visibles
                    $col_user = 5; // Matricule, Nom, Prénom, Username, Itinéraire (toujours visibles)
                    if ($is_visible_person_id ?? true) $col_user++;
                    if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5])) {
                        if ($is_visible_email ?? true) $col_user++;
                        if ($is_visible_email2 ?? true) $col_user++;
                    }
                    if ($is_visible_status ?? true) $col_user++;
                    if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5])) {
                        if ($is_visible_place_of_birth_id ?? true) $col_user++;
                        if ($is_visible_dateofbirth ?? true) $col_user++;
                        if ($is_visible_seniority_date ?? true) $col_user++;
                    }
                    if ($is_visible_sex ?? true) $col_user++;
                    if ($is_visible_datestart ?? true) $col_user++;
                    if ($is_visible_datestop ?? true) $col_user++;
                    if ($is_visible_department_id ?? true) $col_user++;
                    if ($is_visible_subdepartment_id ?? true) $col_user++;
                    if ($is_visible_employer_id ?? true) $col_user++;
                    if ($is_visible_supervisor ?? true) $col_user++;
                    if ($is_visible_location_id ?? true) $col_user++;
                    if ($is_visible_team_id ?? true) $col_user++;
                    if ($is_visible_employe_category_id ?? true) $col_user++;
                    if ($is_visible_minority ?? true) $col_user++;
                    if ($is_visible_is_procedure_resp ?? true) $col_user++;
                    if ($is_visible_is_lockout_resp ?? true) $col_user++;
                    if ($is_visible_job_status ?? true) $col_user++;
                    if ($is_visible_section_id ?? true) $col_user++;
                    if ($is_visible_work_id ?? true) $col_user++;
                    if ($is_visible_sub_job_id ?? true) $col_user++;
                    if ($is_visible_job_family_id ?? true) $col_user++;
                    if ($is_visible_lang ?? true) $col_user++;
                    if ($is_visible_role ?? true) $col_user++;
                    if ($is_visible_company_id ?? true) $col_user++;
                    if ($is_visible_nap ?? true) $col_user++;
                    if ($is_visible_port_attach_id ?? true) $col_user++;
                @endphp
                {{-- Légende des itinéraires --}}
                @if (count($result_job_training_groups) > 0)
                <div class="d-flex flex-wrap gap-3 m-3 p-3 bg-light rounded">
                    @php
                        $colors = ['#E57368', '#4299E1', '#48BB78', '#ED8936', '#9F7AEA', '#38B2AC', '#DD6B20', '#667EEA'];
                    @endphp
                    @foreach ($result_job_training_groups as $jtg_id => $jtg_data)
                        @php
                            $count = $jtg_user_counts[$jtg_id] ?? 0;
                            $jtg_legend_label = !empty($jtg_data['prefix']) ? $jtg_data['prefix'] . ' - ' . $jtg_data['name'] : $jtg_data['name'];
                        @endphp
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge" style="background-color:{{ $colors[$loop->index % count($colors)] }};color:#fff;padding:5px 10px;">
                                {{ $jtg_legend_label }}
                                <span class="ms-1 badge bg-light text-dark" style="font-size:10px;border-radius:50%;padding:2px 6px;">{{ $count }}</span>
                            </span>
                        </div>
                    @endforeach
                   
                </div>
                @endif
                <div class="scrool-btn">
                    <button class="btn btn-info scrool-btn-left" type="button" onclick="document.getElementById('table-wrapper').scrollLeft -= 100;">
                        <i class="ti ti-arrow-big-left-line fs-6"></i>
                    </button>
                    <button class="btn btn-info scrool-btn-right" type="button" onclick="document.getElementById('table-wrapper').scrollLeft += 100;">
                        <i class="ti ti-arrow-big-right-line fs-6"></i>
                    </button>
                </div>
                <div class="card-body">
                    {{-- Contrôle du nombre d'éléments par page (server-side) --}}
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <label class="mb-0 text-muted small">{{ __('app.show') }}</label>
                            <select class="form-select form-select-sm" id="per-page-select" style="width:auto;" onchange="changePerPage(this.value)">
                                <option value="10" {{ (request('per_page', 100) == 10) ? 'selected' : '' }}>10</option>
                                <option value="50" {{ (request('per_page', 100) == 50) ? 'selected' : '' }}>50</option>
                                <option value="100" {{ (request('per_page', 100) == 100) ? 'selected' : '' }}>100</option>
                                <option value="200" {{ (request('per_page', 100) == 200) ? 'selected' : '' }}>200</option>
                                <option value="300" {{ (request('per_page', 100) == 300) ? 'selected' : '' }}>300</option>
                                <option value="400" {{ (request('per_page', 100) == 400) ? 'selected' : '' }}>400</option>
                                <option value="500" {{ (request('per_page', 100) == 500) ? 'selected' : '' }}>500</option>
                            </select>
                            <label class="mb-0 text-muted small">{{ __('app.items') }}</label>
                        </div>
                        @if (isset($pagination))
                        <div class="text-muted small">
                            {{ __('app.showing') }} {{ $pagination->firstItem() ?? 0 }} - {{ $pagination->lastItem() ?? 0 }} {{ __('app.of') }} {{ $pagination->total() }}
                        </div>
                        @endif
                    </div>
                    <div class="{{ $setting->table_div_class }}" id="table-wrapper" style="max-height:calc(100vh - 300px);overflow:auto;">
                        <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                            <thead class="{{ $setting->table_thead_class }}">
                                @php $col_user_extra = max($col_user - 5, 0); @endphp
                                <tr>
                                    <th class="sticky-search-button"></th>
                                    <th class="sticky-search-button text-center fs-5">{{ __('app.user') }}</th>
                                    <th class="sticky-search-button"></th>
                                    <th class="sticky-search-button"></th>
                                    <th class="sticky-search-button"></th>
                                    @if ($col_user_extra > 0)
                                    <td colspan="{{ $col_user_extra }}" class="text-center fs-5"></td>
                                    @endif
                                    @php $i = 0; @endphp
                                    @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                    @php $job_training_group_name = $job_training_group_data['name']; $job_training_group_vals = $job_training_group_data['vals']; @endphp
                                        @php $colspan = 0; @endphp
                                        @foreach ($job_training_group_vals as $type_id => $categories)
                                            @php $colspan += count($categories['vals']); @endphp
                                        @endforeach
                                        <th colspan="{{ $colspan }}" class="text-center fs-5 {{ match($i%3) {0 => 'table-danger', 1 => 'table-warning', 2 => 'table-success'} }}">
                                            {{ $job_training_group_name }}
                                        </th>
                                    @php $i++; @endphp
                                    @endforeach
                                </tr>
                                <tr>
                                    <th class="sticky-search-button"></th>
                                    <th class="sticky-search-button text-center fs-5">{{ __('app.user') }}</th>
                                    <th class="sticky-search-button"></th>
                                    <th class="sticky-search-button"></th>
                                    <th class="sticky-search-button"></th>
                                    @if ($col_user_extra > 0)
                                    <td colspan="{{ $col_user_extra }}" class="text-center fs-5"></td>
                                    @endif
                                    @php $i = 0; @endphp
                                    @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                        @php $job_training_group_vals = $job_training_group_data['vals'] ?? []; @endphp
                                        @foreach ($job_training_group_vals as $type_id => $categories)
                                            <th colspan="{{ count($categories['vals']) }}" class="text-center fs-5 {{ match($i%3) {0 => 'table-danger', 1 => 'table-warning', 2 => 'table-success'} }}">
                                                {{ $categories['name'] }}
                                            </th>
                                            @php $i++; @endphp
                                        @endforeach
                                    @endforeach
                                </tr>
                                <tr class="table-info">
                                    <th class="sticky-search-button">{{ __("app.matricule_id") }}</th>
                                    <th class="sticky-search-button">{{ __("app.last_name") }}</th>
                                    <th class="sticky-search-button">{{ __("app.first_name") }}</th>
                                    <th class="sticky-search-button">{{ __("users.username") }}</th>
                                    <th class="sticky-search-button">{{ __("app.job_itinerary") }}</th>
                                    @if ($is_visible_person_id ?? true)<th>{{ __("users.person_id") }}</th>@endif
                                    @if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5]))
                                    @if ($is_visible_email ?? true)<th>{{ __('users.corporate_e_mail') }}</th>@endif
                                    @if ($is_visible_email2 ?? true)<th>{{ __('users.personal_e_mail') }}</th>@endif
                                    @endif
                                    @if ($is_visible_status ?? true)<th>{{ __('app.user_status') }}</th>@endif
                                    @if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5]))
                                    @if ($is_visible_place_of_birth_id ?? true)<th>{{ __('users.place_of_birth') }}</th>@endif
                                    @if ($is_visible_dateofbirth ?? true)<th>{{ __('users.date_of_birth') }}</th>@endif
                                    @if ($is_visible_seniority_date ?? true)<th>{{ __('users.seniority_date') }}</th>@endif
                                    @endif
                                    @if ($is_visible_sex ?? true)<th>{{ __('users.sex') }}</th>@endif
                                    @if ($is_visible_datestart ?? true)<th>{{ __('users.start_date') }}</th>@endif
                                    @if ($is_visible_datestop ?? true)<th>{{ __('users.stop_date') }}</th>@endif
                                    @if ($is_visible_department_id ?? true)<th>{{ __('users.department') }}</th>@endif
                                    @if ($is_visible_subdepartment_id ?? true)<th>{{ __('users.sub_department') }}</th>@endif
                                    @if ($is_visible_employer_id ?? true)<th>{{ __('users.employer') }}</th>@endif
                                    @if ($is_visible_supervisor ?? true)<th>{{ __('users.supervisor') }}</th>@endif
                                    @if ($is_visible_location_id ?? true)<th>{{ __('users.location_division') }}</th>@endif
                                    @if ($is_visible_team_id ?? true)<th>{{ __('users.team') }}</th>@endif
                                    @if ($is_visible_employe_category_id ?? true)<th>{{ __('app.employee_category') }}</th>@endif
                                    @if ($is_visible_minority ?? true)<th>{{ __('app.minority') }}</th>@endif
                                    @if ($is_visible_is_procedure_resp ?? true)<th>{{ __('app.procedure_responsible') }}</th>@endif
                                    @if ($is_visible_is_lockout_resp ?? true)<th>{{ __('app.lockout_responsible') }}</th>@endif
                                    @if ($is_visible_job_status ?? true)<th>{{ __('users.job_status') }}</th>@endif
                                    @if ($is_visible_section_id ?? true)<th>{{ __("users.section") }}</th>@endif
                                    @if ($is_visible_work_id ?? true)<th>{{ __('users.job') }}</th>@endif
                                    @if ($is_visible_sub_job_id ?? true)<th>{{ __('users.sub_posts') }}</th>@endif
                                    @if ($is_visible_job_family_id ?? true)<th>{{ __('users.job_family') }}</th>@endif
                                    @if ($is_visible_lang ?? true)<th>{{ __("users.lang") }}</th>@endif
                                    @if ($is_visible_role ?? true)<th>{{ __("users.role") }}</th>@endif
                                    @if ($is_visible_company_id ?? true)<th>{{ __("users.company") }}</th>@endif
                                    @if ($is_visible_nap ?? true)<th>{{ __("users.nas") }}</th>@endif
                                    @if ($is_visible_port_attach_id ?? true)<th>{{ __("users.portofregistry") }}</th>@endif
                                    @php $i = 0; @endphp
                                    @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                        @php $job_training_group_vals = $job_training_group_data['vals'] ?? []; @endphp
                                        @foreach ($job_training_group_vals as $type_id => $categories)
                                            @php $category_name = $categories['name']; $category_vals = $categories['vals']; @endphp
                                            @foreach ($category_vals as $training)
                                                <th class="text-center {{ match($i%3) {0 => 'table-danger', 1 => 'table-warning', 2 => 'table-success'} }}" data-bs-toggle-tooltip="{{ $category_name }}">
                                                    @if ($type_id === \App\Models\JobTrainingGroup::COMPETENCY_TYPE_ID && !empty($training->prefix))
                                                        <span class="text-muted small">{{ $training->prefix }} — </span>
                                                    @endif
                                                    {{ $training->name }}
                                                    @if (($is_visible_training_section_id ?? false) && !empty($training->section->name))
                                                        <br><span class="text-muted small">{{ __('app.training_section') }} : {{ $training->section->name }}</span>
                                                    @endif
                                                    @if (($is_visible_training_work_id ?? false) && !empty($training->work->name))
                                                        <br><span class="text-muted small">{{ __('app.training_work') }} : {{ $training->work->name }}</span>
                                                    @endif
                                                </th>
                                                @php $i++; @endphp
                                            @endforeach
                                        @endforeach
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($result_users as $user_id => $line_user)
                                @php
                                    // Ne pas afficher les utilisateurs qui ne sont assignés à aucun des itinéraires filtrés
                                    $user_itinerary_ids = array_keys($result_itinerary_job[$user_id] ?? []);
                                    $filtered_jtg_ids = array_keys($result_job_training_groups);
                                    $user_has_filtered_itinerary = !empty(array_intersect($user_itinerary_ids, $filtered_jtg_ids));
                                    if (!$user_has_filtered_itinerary && count($filtered_jtg_ids) > 0) continue;
                                @endphp
                                <tr>
                                    <td>{{ $line_user->uid }}</td>
                                    <td>
                                        <a href="javascript:void(0)" class="text-info edit user-detail" data-id="{{ $line_user->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-user-detail" data-bs-toggle-tooltip="{{ __('app.details') }}">
                                            {{ $line_user->lname }}
                                        </a>
                                    </td>
                                    <td>{{ $line_user->fname }}</td>
                                    <td>{{ $line_user->username }}</td>
                                    <td style="white-space:nowrap;">
                                        @php
                                            $user_itinerary_ids = array_keys($result_itinerary_job[$user_id] ?? []);
                                            $filtered_jtg_ids = array_keys($result_job_training_groups);
                                            $colors = ['#E57368', '#4299E1', '#48BB78', '#ED8936', '#9F7AEA', '#38B2AC', '#DD6B20', '#667EEA'];
                                        @endphp
                                        @foreach ($filtered_jtg_ids as $idx => $jtg_id)
                                            @php
                                                $jtg_prefix = $result_job_training_groups[$jtg_id]['prefix'] ?? '';
                                                $jtg_name = $result_job_training_groups[$jtg_id]['name'] ?? '';
                                                $jtg_label = $jtg_prefix ? $jtg_prefix . ' - ' . $jtg_name : $jtg_name;
                                                $is_assigned = in_array($jtg_id, $user_itinerary_ids);
                                                $color = $colors[$idx % count($colors)];
                                            @endphp
                                            @if ($is_assigned)
                                                <span class="badge d-block mb-1" style="background-color:{{ $color }};color:#fff;font-size:10px;text-align:left;">{{ $jtg_label }}</span>
                                             @endif
                                        @endforeach
                                    </td>
                                    @if ($is_visible_person_id ?? true)<td>{{ $line_user->person_id }}</td>@endif
                                    @if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5]))
                                    @if ($is_visible_email ?? true)<td>{{ $line_user->email }}</td>@endif
                                    @if ($is_visible_email2 ?? true)<td>{{ $line_user->email2 }}</td>@endif
                                    @endif
                                    @if ($is_visible_status ?? true)<td class="text-center">{!! in_array($line_user->status, \App\Models\User::STATUSES_ACTIVE) ? '<i class="ti ti-circle-check text-success fs-4" data-bs-toggle-tooltip="' . __('app.active') . '"></i>' : '<i class="ti ti-circle-x text-danger fs-4" data-bs-toggle-tooltip="' . __('app.inactive') . '"></i>' !!}</td>@endif
                                    @if (!in_array(auth()->user()->role_user->role->id, [2, 3, 5]))
                                    @if ($is_visible_place_of_birth_id ?? true)<td>{{ $line_user->place_of_birth->name }}</td>@endif
                                    @if ($is_visible_dateofbirth ?? true)<td>{{ $line_user->dateofbirth }}</td>@endif
                                    @if ($is_visible_seniority_date ?? true)<td>{{ $line_user->seniority_date }}</td>@endif
                                    @endif
                                    @if ($is_visible_sex ?? true)<td>{{ $sexes[$line_user->sex] ?? '' }}</td>@endif
                                    @if ($is_visible_datestart ?? true)<td>{{ $line_user->datestart }}</td>@endif
                                    @if ($is_visible_datestop ?? true)<td>{{ $line_user->datestop }}</td>@endif
                                    @if ($is_visible_department_id ?? true)<td>{{ $line_user->department->name }}</td>@endif
                                    @if ($is_visible_subdepartment_id ?? true)<td>{{ $line_user->subdepartment->name }}</td>@endif
                                    @if ($is_visible_employer_id ?? true)<td>{{ $line_user->employer->name }}</td>@endif
                                    @if ($is_visible_supervisor ?? true)<td>
                                        @foreach ($line_user->supervisors as $sup)
                                        <span class="badge bg-secondary m-1">{{ $sup->fullnames }}</span>
                                        @endforeach
                                    </td>@endif
                                    @if ($is_visible_location_id ?? true)<td>{{ $line_user->location->name }}</td>@endif
                                    @if ($is_visible_team_id ?? true)<td>{{ $line_user->team->name }}</td>@endif
                                    @if ($is_visible_employe_category_id ?? true)<td>{{ $line_user->employee_category->name ?? '' }}</td>@endif
                                    @if ($is_visible_minority ?? true)<td class="text-center">{!! $line_user->minority ? '<i class="ti ti-circle-check text-success fs-4"></i>' : '' !!}</td>@endif
                                    @if ($is_visible_is_procedure_resp ?? true)<td class="text-center">{!! $line_user->is_procedure_resp ? '<i class="ti ti-circle-check text-success fs-4"></i>' : '' !!}</td>@endif
                                    @if ($is_visible_is_lockout_resp ?? true)<td class="text-center">{!! $line_user->is_lockout_resp ? '<i class="ti ti-circle-check text-success fs-4"></i>' : '' !!}</td>@endif
                                    @if ($is_visible_job_status ?? true)<td>{{ ($jobs_status[$line_user->job_status]->name ?? '') ? __('app.' . ($jobs_status[$line_user->job_status]->name ?? '')) : '' }}</td>@endif
                                    @if ($is_visible_section_id ?? true)<td>{{ $line_user->section->name ?? '' }}</td>@endif
                                    @if ($is_visible_work_id ?? true)<td>{{ $line_user->work->name ?? '' }}</td>@endif
                                    @if ($is_visible_sub_job_id ?? true)<td>{{ $line_user->subjob->name ?? '' }}</td>@endif
                                    @if ($is_visible_job_family_id ?? true)<td>{{ $line_user->job_family->name ?? '' }}</td>@endif
                                    @if ($is_visible_lang ?? true)<td>{{ $line_user->LangCode ?? '' }}</td>@endif
                                    @if ($is_visible_role ?? true)
                                    @php
                                        $rn = $line_user->role_user->role->name ?? '';
                                        $rk = 'users.' . $rn;
                                        $rl = $rn ? __($rk) : '';
                                        if ($rl === $rk) { $rl = $rn; }
                                    @endphp
                                    <td>{{ $rl }}</td>
                                    @endif
                                    @if ($is_visible_company_id ?? true)<td>{{ $line_user->company->name ?? '' }}</td>@endif
                                    @if ($is_visible_nap ?? true)<td>{{ $line_user->nas ?? '' }}</td>@endif
                                    @if ($is_visible_port_attach_id ?? true)<td>{{ $line_user->port_attach->name ?? '' }}</td>@endif
                                    @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                        @php
                                            $i = 0;
                                            $job_training_group_vals = $job_training_group_data['vals'] ?? [];
                                            $user_is_assigned_to_jtg = isset($result_itinerary_job[$user_id][$job_training_group_id]);
                                        @endphp
                                        @foreach ($job_training_group_vals as $type_id => $categories)
                                            @php $category_name = $categories['name']; $category_vals = $categories['vals']; @endphp
                                            @foreach ($category_vals as $training_id => $training)
                                                @if (!$user_is_assigned_to_jtg)
                                                    <td class="text-center" style="background-color:#F7FAFC;color:#A0AEC0;background-image:repeating-linear-gradient(45deg,#f0f0f0,#f0f0f0 10px,#ffffff 10px,#ffffff 20px);font-style:italic;"
                                                        data-bs-toggle-tooltip="{{ $line_user->lname }} {{ $line_user->fname }} => {{ $training->name }} (N/A)">
                                                        N/A
                                                    </td>
                                                @else
                                                    @php
                                                        $state = $type_id === \App\Models\JobTrainingGroup::COMPETENCY_TYPE_ID
                                                            ? ($result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training->id] ?? false)
                                                            : ($result_trainings_vals[$user_id][$type_id][$training->id] ?? false);
                                                    @endphp
                                                    @php
                                                        // Détecter une formation présentielle (platform_id = 2) sans session planifiée
                                                        $is_presentiel = false;
                                                        if ($type_id !== \App\Models\JobTrainingGroup::COMPETENCY_TYPE_ID) {
                                                            $type_parts = explode('|', $type_id);
                                                            $is_presentiel = isset($type_parts[1]) && (int) $type_parts[1] === 2;
                                                        }
                                                        $to_schedule = $is_presentiel && !$state;
                                                    @endphp
                                                    <td class="text-center {{ $to_schedule ? 'bg-secondary-subtle text-muted' : ($state ? $state['color'] : 'bg-light') }}"
                                                        style="{{ $to_schedule ? 'font-style:italic;' : '' }}"
                                                        data-bs-toggle-tooltip="{{ $line_user->lname }} {{ $line_user->fname }} => {{ $training->name }}{{ $to_schedule ? ' (' . __('app.session_to_schedule') . ')' : '' }}">
                                                        @if ($to_schedule)
                                                            {{ __('app.session_to_schedule') }}
                                                        @elseif ($type_id !== \App\Models\JobTrainingGroup::COMPETENCY_TYPE_ID && $state)
                                                            {{ $state['value'] }}%
                                                        @endif
                                                    </td>
                                                @endif
                                            @endforeach
                                            @php $i++; @endphp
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
                    @if (isset($pagination) && $pagination->lastPage() > 1)
                    <div class="d-flex justify-content-between align-items-center mt-3 px-3 pb-3">
                        <div>
                            {{ __('app.showing') }} {{ $pagination->firstItem() ?? 0 }} {{ __('app.to') }} {{ $pagination->lastItem() ?? 0 }} {{ __('app.of') }} {{ $pagination->total() }} {{ __('app.results') }}
                        </div>
                        <div>
                            {{ $pagination->links() }}
                        </div>
                    </div>
                    @endif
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

        add_select_all('job_training_group_prefix_id');
        add_select_all('job_training_group_id');

        <?php foreach ($parameters as $key => $val) { ?>
            <?php if ($key == "job_training_group_prefix_id" || $key == "job_training_group_id") { ?>
                $("#<?= $key ?>").val(<?= json_encode($val) ?>).trigger("change");
            <?php } else { ?>
                $("#<?= $key ?>").val("<?= $val ?>").trigger("change");
            <?php } ?>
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

        // ✅ INTERCEPTER LA SOUMISSION DU FORMULAIRE POUR OUVRIR DANS UN NOUVEL ONGLET
        $('#form-search').on('submit', function(e) {
            e.preventDefault(); // Empêche le comportement par défaut
            
            // Récupérer tous les paramètres du formulaire
            const formData = new FormData(this);
            const params = new URLSearchParams();
            const multiValues = {};

            for (let [key, value] of formData.entries()) {
                if (key.endsWith('[]')) {
                    if (value === 'select_all') continue;
                    (multiValues[key.slice(0, -2)] = multiValues[key.slice(0, -2)] || []).push(value);
                } else {
                    params.append(key, value);
                }
            }

            // Selects multiples envoyés sous forme compacte pour éviter l'erreur 414
            // (Request-URI Too Long) : "all" si tout est sélectionné, sinon "1,2,3"
            Object.keys(multiValues).forEach(function (key) {
                const select = document.getElementById(key);
                const total = select ? select.querySelectorAll('option:not([value="select_all"])').length : -1;
                const values = multiValues[key];
                params.set(key, values.length === total ? 'all' : values.join(','));
            });
            
            // Construire l'URL
            const baseUrl = this.action.split('?')[0];
            const queryString = params.toString();
            const url = baseUrl + (queryString ? '?' + queryString : '');
            
            // Ouvrir dans un nouvel onglet
            const newWindow = window.open(url, '_blank');
            
            // Vérifier si le pop-up a été bloqué
            if (!newWindow || newWindow.closed || typeof newWindow.closed === 'undefined') {
                alert('Pop-up bloqué. Veuillez autoriser les pop-ups pour ce site.');
            }
            
            // Rester sur la page actuelle (aucune action supplémentaire nécessaire)
        });
    });

    function add_select_all(id) {
        $('#' + id).select2({
            placeholder: "{{ __('app.select') }} ...",
            allowClear: true
        });

        const selectAllOption = new Option("{{ __('app.select_all') }}", 'select_all');
        $('#' + id).prepend(selectAllOption).trigger('change');

        $('#' + id).on('select2:select', function(e) {
            if (e.params.data.id === 'select_all') {
                $('#' + id).find('option:not([value="select_all"])').prop('selected', true).trigger('change');
            }
        });

        $('#' + id).on('select2:unselect', function(e) {
            if (e.params.data.id === 'select_all') {
                $('#' + id).find('option').prop('selected', false).trigger('change');
            }
        });
    }

    // Changement du nombre d'éléments par page (recharge server-side)
    function changePerPage(value) {
        var url = new URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.delete('page');
        window.location.href = url.toString();
    }
</script>
@endsection
@extends('layouts.app-bo')
@section('title', __("app.assign_training_by_users"))

@section('content')
<div class="main-content container-fluid">
  

    <div class="users-assign">
        <form id="assign_form" method="POST" action="{{ route('training.user-assign.store', [app()->getLocale()]) }}">
            @csrf
            <input type="hidden" name="depVal" id="depVal" value="{{ request('depVal', '') }}">
            <input type="hidden" name="grVal" id="grVal" value="{{ request('grVal', '') }}">
            <input type="hidden" name="empVal" id="empVal" value="{{ request('empVal', '') }}">
            <input type="hidden" name="selected_trainings" id="selectedTrainings" value="">

            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-0 py-4">
                    <!-- Navigation des onglets améliorée -->
                    <ul class="nav nav-pills nav-fill" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ !request('filtered') || (request('filtered') && request('depVal') != '') ? 'active' : '' }} d-flex align-items-center justify-content-center gap-2" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#department-tab" 
                                    type="button" 
                                    role="tab">
                                <i class="ti ti-building fs-5"></i>
                                <span>{{ __('app.by_department') }}</span>
                                <span class="badge bg-primary ms-2">{{ $departments->count() ?? 0 }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ request('filtered') && request('grVal') != '' ? 'active' : '' }} d-flex align-items-center justify-content-center gap-2" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#group-tab" 
                                    type="button" 
                                    role="tab">
                                <i class="ti ti-users fs-5"></i>
                                <span>{{ __('app.by_user_group') }}</span>
                                <span class="badge bg-success ms-2">{{ $groups->count() ?? 0 }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ request('filtered') && request('empVal') != '' ? 'active' : '' }} d-flex align-items-center justify-content-center gap-2" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#employer-tab" 
                                    type="button" 
                                    role="tab">
                                <i class="ti ti-briefcase fs-5"></i>
                                <span>{{ __('app.by_employer') }}</span>
                                <span class="badge bg-warning ms-2">{{ $employers->count() ?? 0 }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ request('filtered') && request('depVal') == '' && request('grVal') == '' && request('empVal') == '' ? 'active' : '' }} d-flex align-items-center justify-content-center gap-2" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#filters-tab" 
                                    type="button" 
                                    role="tab">
                                <i class="ti ti-filter fs-5"></i>
                                <span>{{ __('app.by_filters') }}</span>
                                <span class="badge bg-info ms-2">{{ __('app.advanced') }}</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-0">
                    <!-- Contenu des onglets -->
                    <div class="tab-content">
                        <!-- Onglet Département -->
                        <div class="tab-pane fade {{ !request('filtered') || (request('filtered') && request('depVal') != '') ? 'show active' : '' }}" 
                             id="department-tab" 
                             role="tabpanel">
                            <div class="p-4">
                                <div class="row justify-content-center">
                                    <div class="col-lg-8">
                                        <div class="selection-card">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body p-4">
                                                    <div class="text-center mb-4">
                                                        <div class="icon-circle bg-primary-subtle mb-3">
                                                            <i class="ti ti-building fs-1 text-primary"></i>
                                                        </div>
                                                        <h4 class="mb-2">{{ __('app.select_department') }}</h4>
                                                        <p class="text-muted">{{ __('app.department_description') ?? 'Choisissez un département pour voir les formations disponibles' }}</p>
                                                    </div>
                                                    
                                                    <div class="form-floating mb-4">
                                                        <select class="form-select form-select-lg" id="department" name="department" onchange="myFunction()">
                                                            <option value="">{{ __('app.select_department') }}</option>
                                                            @foreach($departments ?? [] as $department)
                                                                <option value="{{ $department->id }}" {{ request('depVal') == $department->id ? 'selected' : '' }}>
                                                                    {{ $department->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="department">
                                                            <i class="ti ti-building me-2"></i>
                                                            {{ __('app.department') }}
                                                        </label>
                                                    </div>
                                                    
                                                    <div id="departmentUserCount" class="text-center mb-3" style="display: none;">
                                                        <span class="badge bg-info fs-6">
                                                            <i class="ti ti-users me-1"></i>
                                                            {{ __('app.selected_users') }} : <span id="departmentUserCountValue">0</span>
                                                        </span>
                                                        <div class="action-buttons">
                                                            <div class="dropdown">
                                                                <button class="action-btn action-btn-primary dropdown-toggle" type="button" id="dropdown_select_solo_training" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="ti ti-book"></i>
                                                                    {{ __('app.select_solo_training') }}
                                                                </button>
                                                                <ul class="dropdown-menu" aria-labelledby="dropdown_select_solo_training">
                                                                    @foreach ($categories as $category)
                                                                    <li>
                                                                        @if (in_array($category->id, array(7, 9)))
                                                                        <a href="{{ route('user-form.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @elseif (in_array($category->id, array(8)))
                                                                        <a href="{{ route('user-report.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @else
                                                                        <a href="#" class="dropdown-item department-training-link" data-category-id="{{ $category->id }}">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @endif
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            <a href="#" class="action-btn action-btn-info">
                                                                <i class="ti ti-users-group"></i>
                                                                {{ __('app.select_group_training') }}
                                                            </a>
                                                            <a href="#" class="action-btn action-btn-warning">
                                                                <i class="ti ti-building"></i>
                                                                {{ __('app.select_department') }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Groupe -->
                        <div class="tab-pane fade {{ request('filtered') && request('grVal') != '' ? 'show active' : '' }}" 
                             id="group-tab" 
                             role="tabpanel">
                            <div class="p-4">
                                <div class="row justify-content-center">
                                    <div class="col-lg-8">
                                        <div class="selection-card">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body p-4">
                                                    <div class="text-center mb-4">
                                                        <div class="icon-circle bg-success-subtle mb-3">
                                                            <i class="ti ti-users fs-1 text-success"></i>
                                                        </div>
                                                        <h4 class="mb-2">{{ __('app.select_group') }}</h4>
                                                        <p class="text-muted">{{ __('app.group_description') ?? 'Choisissez un groupe d\'utilisateurs pour assigner des formations' }}</p>
                                                    </div>
                                                    
                                                    <div class="form-floating mb-4">
                                                        <select class="form-select form-select-lg" id="group" name="group" onchange="myFunction()">
                                                            <option value="">{{ __('app.select_group') }}</option>
                                                            @foreach($groups ?? [] as $group)
                                                                <option value="{{ $group->id }}" {{ request('grVal') == $group->id ? 'selected' : '' }}>
                                                                    {{ $group->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="group">
                                                            <i class="ti ti-users me-2"></i>
                                                            {{ __('app.user_group') }}
                                                        </label>
                                                    </div>
                                                    
                                                    <div id="groupUserCount" class="text-center mb-3" style="display: none;">
                                                        <span class="badge bg-success fs-6">
                                                            <i class="ti ti-users me-1"></i>
                                                            {{ __('app.selected_users') }} : <span id="groupUserCountValue">0</span>
                                                        </span>
                                                        <div class="action-buttons">
                                                            <div class="dropdown">
                                                                <button class="action-btn action-btn-primary dropdown-toggle" type="button" id="dropdown_select_solo_training_group" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="ti ti-book"></i>
                                                                    {{ __('app.select_solo_training') }}
                                                                </button>
                                                                <ul class="dropdown-menu" aria-labelledby="dropdown_select_solo_training_group">
                                                                    @foreach ($categories as $category)
                                                                    <li>
                                                                        @if (in_array($category->id, array(7, 9)))
                                                                        <a href="{{ route('user-form.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @elseif (in_array($category->id, array(8)))
                                                                        <a href="{{ route('user-report.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @else
                                                                        <a href="#" class="dropdown-item group-training-link" data-category-id="{{ $category->id }}">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @endif
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            <a href="#" class="action-btn action-btn-info">
                                                                <i class="ti ti-users-group"></i>
                                                                {{ __('app.select_group_training') }}
                                                            </a>
                                                            <a href="#" class="action-btn action-btn-warning">
                                                                <i class="ti ti-building"></i>
                                                                {{ __('app.select_department') }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Employeur -->
                        <div class="tab-pane fade {{ request('filtered') && request('empVal') != '' ? 'show active' : '' }}" 
                             id="employer-tab" 
                             role="tabpanel">
                            <div class="p-4">
                                <div class="row justify-content-center">
                                    <div class="col-lg-8">
                                        <div class="selection-card">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body p-4">
                                                    <div class="text-center mb-4">
                                                        <div class="icon-circle bg-warning-subtle mb-3">
                                                            <i class="ti ti-briefcase fs-1 text-warning"></i>
                                                        </div>
                                                        <h4 class="mb-2">{{ __('app.select_employer') }}</h4>
                                                        <p class="text-muted">{{ __('app.employer_description') ?? 'Choisissez un employeur pour assigner des formations' }}</p>
                                                    </div>
                                                    
                                                    <div class="form-floating mb-4">
                                                        <select class="form-select form-select-lg" id="employer" name="employer" onchange="myFunction()">
                                                            <option value="">{{ __('app.select_employer') }}</option>
                                                            @foreach($employers ?? [] as $employer)
                                                                <option value="{{ $employer->id }}" {{ request('empVal') == $employer->id ? 'selected' : '' }}>
                                                                    {{ $employer->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="employer">
                                                            <i class="ti ti-briefcase me-2"></i>
                                                            {{ __('app.employer') }}
                                                        </label>
                                                    </div>
                                                    
                                                    <div id="employerUserCount" class="text-center mb-3" style="display: none;">
                                                        <span class="badge bg-warning fs-6">
                                                            <i class="ti ti-users me-1"></i>
                                                            {{ __('app.selected_users') }} : <span id="employerUserCountValue">0</span>
                                                        </span>
                                                        <div class="action-buttons">
                                                            <div class="dropdown">
                                                                <button class="action-btn action-btn-primary dropdown-toggle" type="button" id="dropdown_select_solo_training_employer" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="ti ti-book"></i>
                                                                    {{ __('app.select_solo_training') }}
                                                                </button>
                                                                <ul class="dropdown-menu" aria-labelledby="dropdown_select_solo_training_employer">
                                                                    @foreach ($categories as $category)
                                                                    <li>
                                                                        @if (in_array($category->id, array(7, 9)))
                                                                        <a href="{{ route('user-form.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @elseif (in_array($category->id, array(8)))
                                                                        <a href="{{ route('user-report.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @else
                                                                        <a href="#" class="dropdown-item employer-training-link" data-category-id="{{ $category->id }}">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @endif
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            <a href="#" class="action-btn action-btn-info">
                                                                <i class="ti ti-users-group"></i>
                                                                {{ __('app.select_group_training') }}
                                                            </a>
                                                            <a href="#" class="action-btn action-btn-warning">
                                                                <i class="ti ti-building"></i>
                                                                {{ __('app.select_department') }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Filtres -->
                        <div class="tab-pane fade {{ request('filtered') && request('depVal') == '' && request('grVal') == '' && request('empVal') == '' ? 'show active' : '' }}" 
                             id="filters-tab" 
                             role="tabpanel">
                            <div class="p-4">
                                <div class="row justify-content-center">
                                    <div class="col-lg-10">
                                        <div class="selection-card">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body p-4">
                                                    <div class="text-center mb-4">
                                                        <div class="icon-circle bg-info-subtle mb-3">
                                                            <i class="ti ti-filter fs-1 text-info"></i>
                                                        </div>
                                                        <h4 class="mb-2">{{ __('app.advanced_filters') }}</h4>
                                                        <p class="text-muted">{{ __('app.filters_description') ?? 'Utilisez des filtres avancés pour affiner votre sélection' }}</p>
                                                    </div>
                                                    
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterDepartment" name="filterDepartment">
                                                                    <option value="">{{ __('app.select_department') }}</option>
                                                                    @foreach($departments ?? [] as $department)
                                                                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterDepartment">
                                                                    <i class="ti ti-building me-2"></i>
                                                                    {{ __('app.department') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterSubdepartment" name="filterSubdepartment">
                                                                    <option value="">{{ __('app.select_subdepartment') }}</option>
                                                                    @foreach($subdepartments ?? [] as $subdepartment)
                                                                        <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterSubdepartment">
                                                                    <i class="ti ti-layers me-2"></i>
                                                                    {{ __('app.subdepartment') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterLocation" name="filterLocation">
                                                                    <option value="">{{ __('app.select_location') }}</option>
                                                                    @foreach($locations ?? [] as $location)
                                                                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterLocation">
                                                                    <i class="ti ti-map-pin me-2"></i>
                                                                    {{ __('app.location') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterEmployer" name="filterEmployer">
                                                                    <option value="">{{ __('app.select_employer') }}</option>
                                                                    @foreach($employers ?? [] as $employer)
                                                                        <option value="{{ $employer->id }}">{{ $employer->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterEmployer">
                                                                    <i class="ti ti-briefcase me-2"></i>
                                                                    {{ __('app.employer') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div id="filtersUserCount" class="text-center mt-3" style="display: none;">
                                                        <span class="badge bg-info fs-6">
                                                            <i class="ti ti-users me-1"></i>
                                                            {{ __('app.selected_users') }} : <span id="filtersUserCountValue">0</span>
                                                        </span>
                                                        <div class="action-buttons">
                                                            <div class="dropdown">
                                                                <button class="action-btn action-btn-primary dropdown-toggle" type="button" id="dropdown_select_solo_training_filters" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="ti ti-book"></i>
                                                                    {{ __('app.select_solo_training') }}
                                                                </button>
                                                                <ul class="dropdown-menu" aria-labelledby="dropdown_select_solo_training_filters">
                                                                    @foreach ($categories as $category)
                                                                    <li>
                                                                        @if (in_array($category->id, array(7, 9)))
                                                                        <a href="{{ route('user-form.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @elseif (in_array($category->id, array(8)))
                                                                        <a href="{{ route('user-report.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @else
                                                                        <a href="#" class="dropdown-item filters-training-link" data-category-id="{{ $category->id }}">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @endif
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                            <a href="#" class="action-btn action-btn-info">
                                                                <i class="ti ti-users-group"></i>
                                                                {{ __('app.select_group_training') }}
                                                            </a>
                                                            <a href="#" class="action-btn action-btn-warning">
                                                                <i class="ti ti-building"></i>
                                                                {{ __('app.select_department') }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="text-center mt-4">
                                                        <button type="button" class="btn btn-info btn-lg" onclick="applyFilters()">
                                                            <i class="ti ti-search me-2"></i>
                                                            {{ __('app.apply_filters') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
/* Styles améliorés */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-primary-subtle {
    background-color: rgba(102, 126, 234, 0.1);
}

.bg-success-subtle {
    background-color: rgba(40, 167, 69, 0.1);
}

.bg-warning-subtle {
    background-color: rgba(255, 193, 7, 0.1);
}

.bg-info-subtle {
    background-color: rgba(23, 162, 184, 0.1);
}

.icon-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.selection-card {
    transition: all 0.3s ease;
}

.selection-card:hover {
    transform: translateY(-5px);
}

.nav-pills .nav-link {
    border-radius: 15px;
    padding: 12px 24px;
    margin: 0 5px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.nav-pills .nav-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.nav-pills .nav-link.active {
    border-color: var(--bs-primary);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.empty-state {
    padding: 40px 20px;
}

.empty-state i {
    display: block;
    margin-bottom: 15px;
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

.form-select-lg {
    padding: 1rem 1.5rem;
    font-size: 1.1rem;
}

.btn-lg {
    padding: 12px 30px;
    font-size: 1.1rem;
    border-radius: 10px;
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.card-header {
    border-bottom: none;
    padding: 1.5rem;
}

.stats-card {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
}

/* Styles pour les boutons d'action */
.action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-top: 30px;
    margin-bottom: 20px;
}

.action-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    border-radius: 12px;
    padding: 12px 24px;
    color: white;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-width: 180px;
    justify-content: center;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
    color: white;
    text-decoration: none;
}

.action-btn:hover::before {
    left: 100%;
}

.action-btn:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.action-btn i {
    font-size: 1.1rem;
}

/* Styles pour le dropdown */
.dropdown .action-btn {
    cursor: pointer;
}

.dropdown-menu {
    border: none;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    padding: 8px 0;
    margin-top: 8px;
    background: white;
    min-width: 200px;
    max-height: 300px;
    overflow-y: auto;
}

.dropdown-item {
    padding: 10px 20px;
    color: #333;
    font-weight: 500;
    transition: all 0.2s ease;
    border: none;
    background: transparent;
}

.dropdown-item:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    color: #007bff;
    transform: translateX(5px);
}

.dropdown-item:active {
    background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
    color: #0056b3;
}

/* Augmenter la hauteur minimale des sections */
.tab-pane {
    min-height: 600px;
}

.selection-card {
    min-height: 400px;
}

.card-body {
    min-height: 350px;
}

/* Scrollbar personnalisée pour le dropdown */
.dropdown-menu::-webkit-scrollbar {
    width: 6px;
}

.dropdown-menu::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.dropdown-menu::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.dropdown-menu::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.tab-pane.fade.show {
    animation: fadeInUp 0.5s ease-out;
}

.animate-spin {
    animation: spin 1s linear infinite;
}

.loading-state {
    padding: 40px 20px;
}

.loading-state i {
    display: block;
    margin-bottom: 15px;
}

.error-state {
    padding: 40px 20px;
}

.error-state i {
    display: block;
    margin-bottom: 15px;
}

/* Responsive */
@media (max-width: 768px) {
    .nav-pills .nav-link {
        margin: 2px 0;
        text-align: center;
    }
    
    .icon-circle {
        width: 60px;
        height: 60px;
    }
    
    .icon-circle i {
        font-size: 1.5rem !important;
    }
}

/* Dropdown styles (conservés du design original) */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-list {
    display: none;
    position: absolute;
    background-color: #f0f0f0;
    min-width: 250px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
    border-radius: 8px;
}

.dropdown-list a{
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    transition: background-color 0.2s ease;
}

.dropdown-list a:hover{
    background-color: #ddd;
}

.dropdown:hover .dropdown-list {
    display: block;
}

/* Variantes de couleurs pour les boutons */
.action-btn-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.action-btn-primary:hover {
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.4);
}

.action-btn-warning {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
    color: #212529;
}

.action-btn-warning:hover {
    box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
    color: #212529;
}

.action-btn-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
}

.action-btn-info:hover {
    box-shadow: 0 8px 25px rgba(23, 162, 184, 0.4);
}

/* Responsive pour les boutons */
@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .action-btn {
        min-width: 200px;
        width: 100%;
        max-width: 250px;
    }
}
</style>

<script>
// Données des utilisateurs par département, groupe et employeur
const userCounts = {
    departments: {
        @foreach($departments ?? [] as $department)
            {{ $department->id }}: {{ $department->user_count ?? 0 }},
        @endforeach
    },
    groups: {
        @foreach($groups ?? [] as $group)
            {{ $group->id }}: {{ $group->user_count ?? 0 }},
        @endforeach
    },
    employers: {
        @foreach($employers ?? [] as $employer)
            {{ $employer->id }}: {{ $employer->user_count ?? 0 }},
        @endforeach
    }
};

const myFunction = () => {
    var d = document.getElementById('department');
    var g = document.getElementById('group');
    var e = document.getElementById('employer');

    // Masquer tous les compteurs d'utilisateurs d'abord
    document.getElementById('departmentUserCount').style.display = 'none';
    document.getElementById('groupUserCount').style.display = 'none';
    document.getElementById('employerUserCount').style.display = 'none';
    document.getElementById('filtersUserCount').style.display = 'none';

    // Traiter chaque onglet indépendamment
    if (d && d.value !== '') {
        document.getElementById('depVal').value = d.value;
        const userCount = userCounts.departments[d.value] || 0;
        document.getElementById('departmentUserCountValue').textContent = userCount;
        document.getElementById('departmentUserCount').style.display = 'block';
    } else {
        document.getElementById('depVal').value = '';
    }

    if (g && g.value !== '') {
        document.getElementById('grVal').value = g.value;
        const userCount = userCounts.groups[g.value] || 0;
        document.getElementById('groupUserCountValue').textContent = userCount;
        document.getElementById('groupUserCount').style.display = 'block';
    } else {
        document.getElementById('grVal').value = '';
    }

    if (e && e.value !== '') {
        document.getElementById('empVal').value = e.value;
        const userCount = userCounts.employers[e.value] || 0;
        document.getElementById('employerUserCountValue').textContent = userCount;
        document.getElementById('employerUserCount').style.display = 'block';
    } else {
        document.getElementById('empVal').value = '';
    }
};

const applyFilters = () => {
    const departmentId = document.getElementById('filterDepartment').value;
    const subdepartmentId = document.getElementById('filterSubdepartment').value;
    const locationId = document.getElementById('filterLocation').value;
    const employerId = document.getElementById('filterEmployer').value;
    
    // Masquer tous les autres compteurs
    document.getElementById('departmentUserCount').style.display = 'none';
    document.getElementById('groupUserCount').style.display = 'none';
    document.getElementById('employerUserCount').style.display = 'none';
    
    // Faire une requête AJAX pour obtenir le nombre d'utilisateurs selon les filtres
    const params = {
        department: departmentId,
        subdepartment: subdepartmentId,
        location: locationId,
        employer: employerId
    };
    
    fetch(`{{ route('training.user-assign.user-count', [app()->getLocale()]) }}?${new URLSearchParams(params)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const userCount = data.user_count;
                document.getElementById('filtersUserCountValue').textContent = userCount;
                document.getElementById('filtersUserCount').style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Erreur lors du calcul du nombre d\'utilisateurs:', error);
            document.getElementById('filtersUserCount').style.display = 'none';
        });
};

// Initialiser la fonction au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    // Afficher le nombre d'utilisateurs si des valeurs sont déjà sélectionnées
    const department = document.getElementById('department');
    const group = document.getElementById('group');
    const employer = document.getElementById('employer');
    
    if (department && department.value !== '') {
        const userCount = userCounts.departments[department.value] || 0;
        document.getElementById('departmentUserCountValue').textContent = userCount;
        document.getElementById('departmentUserCount').style.display = 'block';
    }
    
    if (group && group.value !== '') {
        const userCount = userCounts.groups[group.value] || 0;
        document.getElementById('groupUserCountValue').textContent = userCount;
        document.getElementById('groupUserCount').style.display = 'block';
    }
    
    if (employer && employer.value !== '') {
        const userCount = userCounts.employers[employer.value] || 0;
        document.getElementById('employerUserCountValue').textContent = userCount;
        document.getElementById('employerUserCount').style.display = 'block';
    }
    
    myFunction();
    
    // Ajouter des effets de hover sur les cartes
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.05)';
        });
    });
    
    // Gérer les clics sur les liens de formation par département
    const departmentTrainingLinks = document.querySelectorAll('.department-training-link');
    departmentTrainingLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Récupérer l'ID du département sélectionné
            const departmentSelect = document.getElementById('department');
            const departmentId = departmentSelect ? departmentSelect.value : null;
            
            if (!departmentId) {
                alert('{{ __("app.please_select_department") }}');
                return;
            }
            
            // Récupérer l'ID de la catégorie depuis l'attribut data
            const categoryId = this.getAttribute('data-category-id');
            
            // Construire l'URL
            const url = `{{ route('user-training.create-department-group', [app()->getLocale(), 'DEPARTMENT_ID_PLACEHOLDER', 'CATEGORY_ID_PLACEHOLDER']) }}`
                .replace('DEPARTMENT_ID_PLACEHOLDER', departmentId)
                .replace('CATEGORY_ID_PLACEHOLDER', categoryId);
            
            // Rediriger vers la page
            window.location.href = url;
        });
    });
    
    // Gérer les clics sur les liens de formation par groupe d'utilisateurs
    const groupTrainingLinks = document.querySelectorAll('.group-training-link');
    groupTrainingLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Récupérer l'ID du groupe sélectionné
            const groupSelect = document.getElementById('group');
            const groupId = groupSelect ? groupSelect.value : null;
            
            if (!groupId) {
                alert('{{ __("app.please_select_group") }}');
                return;
            }
            
            // Récupérer l'ID de la catégorie depuis l'attribut data
            const categoryId = this.getAttribute('data-category-id');
            
            // Construire l'URL
            const url = `{{ route('user-training.create-user-group', [app()->getLocale(), 'GROUP_ID_PLACEHOLDER', 'CATEGORY_ID_PLACEHOLDER']) }}`
                .replace('GROUP_ID_PLACEHOLDER', groupId)
                .replace('CATEGORY_ID_PLACEHOLDER', categoryId);
            
            // Rediriger vers la page
            window.location.href = url;
        });
    });

    // Gérer les clics sur les liens de formation par employeur
    const employerTrainingLinks = document.querySelectorAll('.employer-training-link');
    employerTrainingLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Récupérer l'ID de l'employeur sélectionné
            const employerSelect = document.getElementById('employer');
            const employerId = employerSelect ? employerSelect.value : null;
            
            if (!employerId) {
                alert('{{ __("app.please_select_employer") }}');
                return;
            }
            
            // Récupérer l'ID de la catégorie depuis l'attribut data
            const categoryId = this.getAttribute('data-category-id');
            
            // Construire l'URL
            const url = `{{ route('user-training.create-employer-group', [app()->getLocale(), 'EMPLOYER_ID_PLACEHOLDER', 'CATEGORY_ID_PLACEHOLDER']) }}`
                .replace('EMPLOYER_ID_PLACEHOLDER', employerId)
                .replace('CATEGORY_ID_PLACEHOLDER', categoryId);
            
            // Rediriger vers la page
            window.location.href = url;
        });
    });

    // Gérer les clics sur les liens de formation par filtres avancés
    const filtersTrainingLinks = document.querySelectorAll('.filters-training-link');
    filtersTrainingLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            // Récupérer les valeurs des filtres
            const departmentId = document.getElementById('filterDepartment').value;
            const subdepartmentId = document.getElementById('filterSubdepartment').value;
            const locationId = document.getElementById('filterLocation').value;
            const employerId = document.getElementById('filterEmployer').value;

            if (!departmentId && !subdepartmentId && !locationId && !employerId) {
                alert('{{ __("app.please_select_first") }}');
                return;
            }

            // Récupérer l'ID de la catégorie depuis l'attribut data
            const categoryId = this.getAttribute('data-category-id');

            // Construire l'URL avec les filtres en query string
            let url = `{{ route('user-training.create-filters-group', [app()->getLocale(), 'CATEGORY_ID_PLACEHOLDER']) }}`
                .replace('CATEGORY_ID_PLACEHOLDER', categoryId);

            const params = new URLSearchParams();
            if (departmentId) params.append('department_id', departmentId);
            if (subdepartmentId) params.append('subdepartment_id', subdepartmentId);
            if (locationId) params.append('location_id', locationId);
            if (employerId) params.append('employer_id', employerId);

            url += '?' + params.toString();

            // Rediriger vers la page
            window.location.href = url;
        });
    });
});
</script>
@endsection
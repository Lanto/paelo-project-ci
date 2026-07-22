@extends('layouts.app-bo')
@section('title', __("app.assign_training_by_users"))

@section('content')
<div class="main-content container-fluid">
  
    <!-- Note importante en rouge -->
    <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
        <div class="d-flex justify-content-center">
            <div class="flex-shrink-0">
                <i class="ti ti-alert-triangle fs-4 text-danger"></i>
            </div>
            <div class="ms-3">
                <strong> {{ __('app.training_assignment_note') }} </strong> 
            </div>
        </div>
    </div>

    <div class="users-assign">

        <form id="assign_form" method="POST" action="{{ route('training.user-assign.store', [app()->getLocale()]) }}">
            @csrf
            <input type="hidden" name="grVal" id="grVal" value="{{ request('grVal', '') }}">
            <input type="hidden" name="selected_trainings" id="selectedTrainings" value="">

            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-0 py-4">
                    <!-- Navigation des onglets améliorée -->
                    <ul class="nav nav-pills nav-fill" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ !request('filtered') || (request('filtered') && request('grVal') != '') ? 'active' : '' }} d-flex align-items-center justify-content-center gap-2" 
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
                            <button class="nav-link {{ request('filtered') && request('grVal') == '' ? 'active' : '' }} d-flex align-items-center justify-content-center gap-2" 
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


                        <!-- Onglet Groupe -->
                        <div class="tab-pane fade {{ !request('filtered') || (request('filtered') && request('grVal') != '') ? 'show active' : '' }}" 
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
                                                        <h4 class="mb-2">{{ __('menus.lms_training_to_a_batch_of_users') }}</h4>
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
                                                                        @if ($category->id == 8)
                                                                            @continue
                                                                        @endif
                                                                    <li>
                                                                        {{-- @if (in_array($category->id, array(7, 9)))
                                                                        <a href="{{ route('user-form.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @elseif (in_array($category->id, array(8)))
                                                                        <a href="{{ route('user-report.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                        @else --}}
                                                                        <a href="#" class="dropdown-item group-training-link" data-category-id="{{ $category->id }}">
                                                                            {{ __('menus.' . $category->code)}}
                                                                        </a>
                                                                     {{-- @endif --}}
                                                                    </li>
                                                                    @endforeach
                                                                </ul>
                                                    </div>
                                                            <a href="#" class="action-btn action-btn-info group-training-selection-link">
                                                                <i class="ti ti-users-group"></i>
                                                                {{ __('app.select_group_training') }}
                                                            </a>
                                                            <button type="button" class="action-btn action-btn-warning group-job-itinerary-selection-link" onclick="event.preventDefault(); event.stopPropagation();">
                                                                <i class="ti ti-route"></i>
                                                                {{ __('app.select_job_itinerary') }}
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



                        <!-- Onglet Filtres -->
                        <div class="tab-pane fade {{ request('filtered') && request('grVal') == '' ? 'show active' : '' }}" 
                             id="filters-tab" 
                             role="tabpanel">
                            <div class="p-4">
                                <div class="row justify-content-center">
                                    <div class="col-lg-12">
                                        <div class="selection-card">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body p-4">
                                                    <div class="text-center mb-4">
                                                        <div class="icon-circle bg-info-subtle mb-3">
                                                            <i class="ti ti-filter fs-1 text-info"></i>
                                                        </div>
                                                        <h4 class="mb-2">{{ __('menus.lms_training_to_a_batch_of_users') }}</h4>
                                                        <p class="text-muted">{{ __('app.filters_description') ?? 'Utilisez des filtres avancés pour affiner votre sélection' }}</p>
                                                    </div>
                                                    
                                                    <div class="row g-3">
                                                        <!-- Département -->
                                                        <div class="col-md-4">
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
                                                        
                                                        <!-- Sous département -->
                                                        <div class="col-md-4">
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
                                                        
                                                                                                                <!-- Employeur -->
                                                        <div class="col-md-4">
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
                                                        
                                                        <!-- Poste -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterPosition" name="filterPosition">
                                                                    <option value="">{{ __('app.select_position') }}</option>
                                                                    @foreach($jobs ?? [] as $job)
                                                                        <option value="{{ $job->id }}">{{ $job->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterPosition">
                                                                    <i class="ti ti-user-check me-2"></i>
                                                                    {{ __('app.position') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Lieu / Division -->
                                                        <div class="col-md-4">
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
                                                        
                                                        <!-- Section -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterSection" name="filterSection">
                                                                    <option value="">{{ __('app.select_section') }}</option>
                                                                    @foreach($sections ?? [] as $section)
                                                                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterSection">
                                                                    <i class="ti ti-layout-grid me-2"></i>
                                                                    {{ __('app.section') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Equipe -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterTeam" name="filterTeam">
                                                                    <option value="">{{ __('app.select_team') }}</option>
                                                                    @foreach($teams ?? [] as $team)
                                                                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterTeam">
                                                                    <i class="ti ti-users me-2"></i>
                                                                    {{ __('app.team') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Categories de l'employée -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterEmployeeCategory" name="filterEmployeeCategory">
                                                                    <option value="">{{ __('app.select_employee_category') }}</option>
                                                                    @foreach($employeeCategories ?? [] as $category)
                                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterEmployeeCategory">
                                                                    <i class="ti ti-category me-2"></i>
                                                                    {{ __('app.employee_category') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Lieu de naissance -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterBirthPlace" name="filterBirthPlace">
                                                                    <option value="">{{ __('app.select_birth_place') }}</option>
                                                                    @foreach($birthPlaces ?? [] as $place)
                                                                        <option value="{{ $place->id }}">{{ $place->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterBirthPlace">
                                                                    <i class="ti ti-map me-2"></i>
                                                                    {{ __('app.birth_place') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Minorité -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterMinority" name="filterMinority">
                                                                    <option value="">{{ __('app.select_minority') }}</option>
                                                                    <option value="1">{{ __('app.yes') }}</option>
                                                                    <option value="0">{{ __('app.no') }}</option>
                                                                </select>
                                                                <label for="filterMinority">
                                                                    <i class="ti ti-user-star me-2"></i>
                                                                    {{ __('app.minority') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Sexe -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterGender" name="filterGender">
                                                                    <option value="">{{ __('app.select_gender') }}</option>
                                                                    <option value="0">{{ __('app.male') }}</option>
                                                                    <option value="1">{{ __('app.female') }}</option>
                                                                    <option value="-1">{{ __('app.other') }}</option>
                                                                </select>
                                                                <label for="filterGender">
                                                                    <i class="ti ti-gender-bigender me-2"></i>
                                                                    {{ __('app.gender') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Langue -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterLanguage" name="filterLanguage">
                                                                    <option value="">{{ __('app.select_language') }}</option>
                                                                    @foreach($languages ?? [] as $language)
                                                                        <option value="{{ $language->id }}">{{ $language->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <label for="filterLanguage">
                                                                    <i class="ti ti-language me-2"></i>
                                                                    {{ __('app.language') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Statut du travail -->
                                                        <div class="col-md-4">
                                                            <div class="form-floating">
                                                                <select class="form-select" id="filterWorkStatus" name="filterWorkStatus">
                                                                    <option value="">{{ __('app.select_work_status') }}</option>
                                                                    <option value="1">{{ __('app.permanent') }}</option>
                                                                    <option value="2">{{ __('app.permanent_part_time') }}</option>
                                                                    <option value="3">{{ __('app.temporary_full_time') }}</option>
                                                                    <option value="4">{{ __('app.temporary_part_time') }}</option>
                                                                </select>
                                                                <label for="filterWorkStatus">
                                                                    <i class="ti ti-briefcase me-2"></i>
                                                                    {{ __('app.work_status') }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div id="filtersUserCount" class="text-center mt-4" style="display: none;">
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
                                                                        @if ($category->id == 8)
                                                                            @continue
                                                                        @endif
                                                                    <li>
                                                                        @if (in_array($category->id, array(7, 9)))
                                                                        <a href="{{ route('user-form.create', [app()->getLocale(), 'user_id', $category->id]) }}" class="dropdown-item">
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
                                                            <a href="#" class="action-btn action-btn-info filters-training-selection-link">
                                                                <i class="ti ti-users-group"></i>
                                                                {{ __('app.select_group_training') }}
                                                            </a>
                                                            <button type="button" class="action-btn action-btn-warning filters-job-itinerary-selection-link" onclick="event.preventDefault(); event.stopPropagation();">
                                                                <i class="ti ti-route"></i>
                                                                {{ __('app.select_job_itinerary') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="text-center mt-4">
                                                        <button type="button" class="btn btn-info btn-lg" onclick="applyAdvancedFilters()">
                                                            <i class="ti ti-search me-2"></i>
                                                            {{ __('app.apply_filters') }}
                                                        </button>
                                                        <button type="button" class="btn btn-outline-secondary btn-lg ms-2" onclick="clearAdvancedFilters()">
                                                            <i class="ti ti-refresh me-2"></i>
                                                            {{ __('app.clear_filters') }}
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
// Fonction globale pour gérer le changement de groupe - DOIT ÊTRE DÉFINIE EN PREMIER
function myFunction() {
    var g = document.getElementById('group');

    // Masquer tous les compteurs d'utilisateurs d'abord
    document.getElementById('groupUserCount').style.display = 'none';
    document.getElementById('filtersUserCount').style.display = 'none';

    // Traiter l'onglet groupe
    if (g && g.value !== '') {
        document.getElementById('grVal').value = g.value;
        const userCount = userCounts.groups[g.value] || 0;
        document.getElementById('groupUserCountValue').textContent = userCount;
        document.getElementById('groupUserCount').style.display = 'block';
    } else {
        document.getElementById('grVal').value = '';
    }
}

// Rendre la fonction accessible globalement
window.myFunction = myFunction;

// Données des utilisateurs par groupe
const userCounts = {
    groups: {
        @foreach($groups ?? [] as $group)
            {{ $group->id }}: {{ $group->user_count ?? 0 }},
        @endforeach
    }
};

const applyAdvancedFilters = () => {
    const departmentId = document.getElementById('filterDepartment').value;
    const subdepartmentId = document.getElementById('filterSubdepartment').value;
    const employerId = document.getElementById('filterEmployer').value;
    const positionId = document.getElementById('filterPosition').value;
    const locationId = document.getElementById('filterLocation').value;
    const sectionId = document.getElementById('filterSection').value;
    const teamId = document.getElementById('filterTeam').value;
    const employeeCategoryId = document.getElementById('filterEmployeeCategory').value;
    const birthPlaceId = document.getElementById('filterBirthPlace').value;
    const minorityId = document.getElementById('filterMinority').value;
    const gender = document.getElementById('filterGender').value;
    const languageId = document.getElementById('filterLanguage').value;
    const workStatus = document.getElementById('filterWorkStatus').value;
    
    console.log('Filtres avancés sélectionnés:', {
        departmentId,
        subdepartmentId,
        employerId,
        positionId,
        locationId,
        sectionId,
        teamId,
        employeeCategoryId,
        birthPlaceId,
        minorityId,
        gender,
        languageId,
        workStatus
    });
    
    // Masquer tous les autres compteurs
    document.getElementById('groupUserCount').style.display = 'none';
    
    // Faire une requête AJAX pour obtenir le nombre d'utilisateurs selon les filtres
    const params = {
        department: departmentId,
        subdepartment: subdepartmentId,
        employer: employerId,
        position: positionId,
        location: locationId,
        section: sectionId,
        team: teamId,
        employee_category: employeeCategoryId,
        birth_place: birthPlaceId,
        minority: minorityId,
        gender: gender,
        language: languageId,
        work_status: workStatus
    };
    
    const url = `{{ route('training.user-assign.user-count', [app()->getLocale()]) }}?${new URLSearchParams(params)}`;
    console.log('URL de la requête:', url);
    console.log('Locale actuelle:', '{{ app()->getLocale() }}');
    console.log('Route générée:', '{{ route('training.user-assign.user-count', [app()->getLocale()]) }}');
    
    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        credentials: 'same-origin'
    })
        .then(response => {
            console.log('Réponse reçue:', response);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Données reçues:', data);
            if (data.success) {
                const userCount = data.user_count;
                document.getElementById('filtersUserCountValue').textContent = userCount;
                document.getElementById('filtersUserCount').style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Erreur lors du calcul du nombre d\'utilisateurs:', error);
            document.getElementById('filtersUserCount').style.display = 'none';
            
            // Afficher un message d'erreur à l'utilisateur
            const errorMessage = document.createElement('div');
            errorMessage.className = 'alert alert-danger mt-3';
            errorMessage.innerHTML = `
                <i class="ti ti-alert-circle me-2"></i>
                {{ __('app.error_calculating_users') ?? 'Erreur lors du calcul du nombre d\'utilisateurs. Veuillez réessayer.' }}
            `;
            
            const filtersSection = document.getElementById('filtersUserCount');
            if (filtersSection) {
                filtersSection.appendChild(errorMessage);
            }
        });
};

const clearAdvancedFilters = () => {
    // Réinitialiser tous les filtres
    document.getElementById('filterDepartment').value = '';
    document.getElementById('filterSubdepartment').value = '';
    document.getElementById('filterEmployer').value = '';
    document.getElementById('filterPosition').value = '';
    document.getElementById('filterLocation').value = '';
    document.getElementById('filterSection').value = '';
    document.getElementById('filterTeam').value = '';
    document.getElementById('filterEmployeeCategory').value = '';
    document.getElementById('filterBirthPlace').value = '';
    document.getElementById('filterMinority').value = '';
    document.getElementById('filterGender').value = '';
    document.getElementById('filterLanguage').value = '';
    document.getElementById('filterWorkStatus').value = '';
    
    // Masquer le compteur d'utilisateurs
    document.getElementById('filtersUserCount').style.display = 'none';
    
    console.log('Tous les filtres ont été réinitialisés');
};

    // Initialiser la fonction au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Page chargée, initialisation des événements...');
    // Afficher le nombre d'utilisateurs si des valeurs sont déjà sélectionnées
    const group = document.getElementById('group');
    
    if (group && group.value !== '') {
        const userCount = userCounts.groups[group.value] || 0;
        document.getElementById('groupUserCountValue').textContent = userCount;
        document.getElementById('groupUserCount').style.display = 'block';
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

    // Gérer les clics sur les liens de formation par filtres avancés
    const filtersTrainingLinks = document.querySelectorAll('.filters-training-link');
    filtersTrainingLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            // Récupérer les valeurs des filtres
            const departmentId = document.getElementById('filterDepartment').value;
            const subdepartmentId = document.getElementById('filterSubdepartment').value;
            const employerId = document.getElementById('filterEmployer').value;
            const positionId = document.getElementById('filterPosition').value;
            const locationId = document.getElementById('filterLocation').value;
            const sectionId = document.getElementById('filterSection').value;
            const teamId = document.getElementById('filterTeam').value;
            const employeeCategoryId = document.getElementById('filterEmployeeCategory').value;
            const birthPlaceId = document.getElementById('filterBirthPlace').value;
            const minorityId = document.getElementById('filterMinority').value;
            const gender = document.getElementById('filterGender').value;
            const languageId = document.getElementById('filterLanguage').value;
            const workStatus = document.getElementById('filterWorkStatus').value;

            console.log('Filtres avancés sélectionnés:', {
                departmentId,
                subdepartmentId,
                employerId,
                positionId,
                locationId,
                sectionId,
                teamId,
                employeeCategoryId,
                birthPlaceId,
                minorityId,
                gender,
                languageId,
                workStatus
            });

            // Vérifier qu'au moins un filtre est sélectionné
            const hasFilters = departmentId || subdepartmentId || employerId || positionId || 
                             locationId || sectionId || teamId || employeeCategoryId || 
                             birthPlaceId || minorityId || gender || languageId || workStatus;

            if (!hasFilters) {
                alert('{{ __("app.please_select_first") }}');
                return;
            }

            // Récupérer l'ID de la catégorie depuis l'attribut data
            const categoryId = this.getAttribute('data-category-id');
            console.log('Category ID:', categoryId);

            // Construire l'URL avec les filtres en query string
            let url = `{{ route('user-training.create-filters-group', [app()->getLocale(), 'CATEGORY_ID_PLACEHOLDER']) }}`
                .replace('CATEGORY_ID_PLACEHOLDER', categoryId);

            const params = new URLSearchParams();
            if (departmentId) params.append('department_id', departmentId);
            if (subdepartmentId) params.append('subdepartment_id', subdepartmentId);
            if (employerId) params.append('employer_id', employerId);
            if (positionId) params.append('position_id', positionId);
            if (locationId) params.append('location_id', locationId);
            if (sectionId) params.append('section_id', sectionId);
            if (teamId) params.append('team_id', teamId);
            if (employeeCategoryId) params.append('employee_category_id', employeeCategoryId);
            if (birthPlaceId) params.append('birth_place_id', birthPlaceId);
            if (minorityId) params.append('minority_id', minorityId);
            if (gender) params.append('gender', gender);
            if (languageId) params.append('language_id', languageId);
            if (workStatus) params.append('work_status', workStatus);

            url += '?' + params.toString();
            console.log('URL générée:', url);

            // Rediriger vers la page
            window.location.href = url;
        });
    });

    // Gestion du bouton "select group training" dans l'onglet groupe
    const groupTrainingSelectionBtn = document.querySelector('.group-training-selection-link');
    if (groupTrainingSelectionBtn) {
        groupTrainingSelectionBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Récupérer l'ID du groupe d'utilisateurs sélectionné
            const groupSelect = document.getElementById('group');
            const groupId = groupSelect ? groupSelect.value : null;
            
            if (!groupId) {
                alert('{{ __("app.please_select_group") }}');
                return;
            }
            
            // Construire l'URL pour la page de sélection des groupes de formations
            const url = `{{ route('user-training.select-training-group', [app()->getLocale(), 'USER_GROUP_ID_PLACEHOLDER']) }}`
                .replace('USER_GROUP_ID_PLACEHOLDER', groupId);
            
            // Rediriger vers la page
            window.location.href = url;
        });
    }

    // Gestion du bouton "select group training" dans l'onglet filtres multiples
    const filtersGroupTrainingSelectionBtn = document.querySelector('.filters-training-selection-link');
    if (filtersGroupTrainingSelectionBtn) {
        filtersGroupTrainingSelectionBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Récupérer les valeurs des filtres
            const departmentId = document.getElementById('filterDepartment').value;
            const subdepartmentId = document.getElementById('filterSubdepartment').value;
            const employerId = document.getElementById('filterEmployer').value;
            const positionId = document.getElementById('filterPosition').value;
            const locationId = document.getElementById('filterLocation').value;
            const sectionId = document.getElementById('filterSection').value;
            const teamId = document.getElementById('filterTeam').value;
            const employeeCategoryId = document.getElementById('filterEmployeeCategory').value;
            const birthPlaceId = document.getElementById('filterBirthPlace').value;
            const minorityId = document.getElementById('filterMinority').value;
            const gender = document.getElementById('filterGender').value;
            const languageId = document.getElementById('filterLanguage').value;
            const workStatus = document.getElementById('filterWorkStatus').value;

            // Vérifier qu'au moins un filtre est sélectionné
            const hasFilters = departmentId || subdepartmentId || employerId || positionId || 
                             locationId || sectionId || teamId || employeeCategoryId || 
                             birthPlaceId || minorityId || gender || languageId || workStatus;

            if (!hasFilters) {
                alert('{{ __("app.please_select_first") }}');
                return;
            }

            // Construire l'URL pour la page de sélection des groupes de formations par filtres
            let url = `{{ route('user-training.select-training-group-filters', [app()->getLocale()]) }}`;
            const params = new URLSearchParams();
            if (departmentId) params.append('department_id', departmentId);
            if (subdepartmentId) params.append('subdepartment_id', subdepartmentId);
            if (employerId) params.append('employer_id', employerId);
            if (positionId) params.append('position_id', positionId);
            if (locationId) params.append('location_id', locationId);
            if (sectionId) params.append('section_id', sectionId);
            if (teamId) params.append('team_id', teamId);
            if (employeeCategoryId) params.append('employee_category_id', employeeCategoryId);
            if (birthPlaceId) params.append('birth_place_id', birthPlaceId);
            if (minorityId) params.append('minority_id', minorityId);
            if (gender) params.append('gender', gender);
            if (languageId) params.append('language_id', languageId);
            if (workStatus) params.append('work_status', workStatus);
            url += '?' + params.toString();
            window.location.href = url;
        });
    }

    // Gestion du bouton "select job itinerary" dans l'onglet groupe
    const groupJobItinerarySelectionBtn = document.querySelector('.group-job-itinerary-selection-link');
    console.log('Bouton groupe trouvé:', groupJobItinerarySelectionBtn);
    
    if (groupJobItinerarySelectionBtn) {
        groupJobItinerarySelectionBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Clic sur le bouton sélection itinéraire de travail par groupe');
            
            // Récupérer l'ID du groupe d'utilisateurs sélectionné
            const groupSelect = document.getElementById('group');
            const groupId = groupSelect ? groupSelect.value : null;
            
            console.log('Group ID:', groupId);
            
            if (!groupId) {
                alert('{{ __("app.please_select_group") }}');
                return;
            }
            
            // Construire l'URL pour la page de sélection des itinéraires de travail
            const url = `{{ route('user-training.select-job-itinerary', [app()->getLocale(), 'USER_GROUP_ID_PLACEHOLDER']) }}`
                .replace('USER_GROUP_ID_PLACEHOLDER', groupId);
            
            console.log('URL générée:', url);
            
            // Rediriger vers la page
            window.location.href = url;
        });
    }

    // Gestion du bouton "select job itinerary" dans l'onglet filtres multiples
    const filtersJobItinerarySelectionBtn = document.querySelector('.filters-job-itinerary-selection-link');
    console.log('Bouton filtres trouvé:', filtersJobItinerarySelectionBtn);
    
    if (filtersJobItinerarySelectionBtn) {
        filtersJobItinerarySelectionBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Clic sur le bouton sélection itinéraire de travail par filtres');
            
            // Récupérer les valeurs des filtres
            const departmentId = document.getElementById('filterDepartment').value;
            const subdepartmentId = document.getElementById('filterSubdepartment').value;
            const employerId = document.getElementById('filterEmployer').value;
            const positionId = document.getElementById('filterPosition').value;
            const locationId = document.getElementById('filterLocation').value;
            const sectionId = document.getElementById('filterSection').value;
            const teamId = document.getElementById('filterTeam').value;
            const employeeCategoryId = document.getElementById('filterEmployeeCategory').value;
            const birthPlaceId = document.getElementById('filterBirthPlace').value;
            const minorityId = document.getElementById('filterMinority').value;
            const gender = document.getElementById('filterGender').value;
            const languageId = document.getElementById('filterLanguage').value;
            const workStatus = document.getElementById('filterWorkStatus').value;

            console.log('Filtres sélectionnés:', {
                departmentId, subdepartmentId, employerId, positionId, locationId, 
                sectionId, teamId, employeeCategoryId, birthPlaceId, minorityId, 
                gender, languageId, workStatus
            });

            // Vérifier qu'au moins un filtre est sélectionné
            const hasFilters = departmentId || subdepartmentId || employerId || positionId || 
                             locationId || sectionId || teamId || employeeCategoryId || 
                             birthPlaceId || minorityId || gender || languageId || workStatus;

            if (!hasFilters) {
                alert('{{ __("app.please_select_first") }}');
                return;
            }

            // Construire l'URL pour la page de sélection des itinéraires de travail par filtres
            let url = `{{ route('user-training.select-job-itinerary-filters', [app()->getLocale()]) }}`;
            const params = new URLSearchParams();
            if (departmentId) params.append('department_id', departmentId);
            if (subdepartmentId) params.append('subdepartment_id', subdepartmentId);
            if (employerId) params.append('employer_id', employerId);
            if (positionId) params.append('position_id', positionId);
            if (locationId) params.append('location_id', locationId);
            if (sectionId) params.append('section_id', sectionId);
            if (teamId) params.append('team_id', teamId);
            if (employeeCategoryId) params.append('employee_category_id', employeeCategoryId);
            if (birthPlaceId) params.append('birth_place_id', birthPlaceId);
            if (minorityId) params.append('minority_id', minorityId);
            if (gender) params.append('gender', gender);
            if (languageId) params.append('language_id', languageId);
            if (workStatus) params.append('work_status', workStatus);
            url += '?' + params.toString();
            
            console.log('URL générée:', url);
            window.location.href = url;
        });
    }


});
</script>
@endsection
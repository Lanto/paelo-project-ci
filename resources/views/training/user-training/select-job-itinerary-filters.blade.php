@extends('layouts.app-bo')
@section('title', __("app.select_job_itinerary"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="text-center mb-4">
            <h3>{{ __("app.select_job_itinerary") }}</h3>
            <p class="text-muted">{{ __('app.select_job_itinerary_description') ?? 'Choisissez un itinéraire de travail à assigner aux utilisateurs filtrés' }}</p>
        </div>

        <!-- Informations des filtres appliqués -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="ti ti-filter me-2"></i>
                    {{ __('app.applied_filters') }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-info">{{ __('app.filter_criteria') }}</h6>
                        <div class="filter-info">
                            @if(!empty($all_active))
                                <span class="badge bg-success me-2 mb-2">
                                    <i class="ti ti-users me-1"></i>
                                    {{ __('app.all_active_users') }}
                                </span>
                            @endif
                            @if($department_id)
                                @php
                                    $department = \App\Models\Department::find($department_id);
                                @endphp
                                <span class="badge bg-primary me-2 mb-2">
                                    <i class="ti ti-building me-1"></i>
                                    {{ __('app.department') }}: {{ $department ? $department->name : 'N/A' }}
                                </span>
                            @endif
                            @if($subdepartment_id)
                                @php
                                    $subdepartment = \App\Models\Subdepartment::find($subdepartment_id);
                                @endphp
                                <span class="badge bg-secondary me-2 mb-2">
                                    <i class="ti ti-layers me-1"></i>
                                    {{ __('app.subdepartment') }}: {{ $subdepartment ? $subdepartment->name : 'N/A' }}
                                </span>
                            @endif
                            @if($location_id)
                                @php
                                    $location = \App\Models\Location::find($location_id);
                                @endphp
                                <span class="badge bg-warning me-2 mb-2">
                                    <i class="ti ti-map-pin me-1"></i>
                                    {{ __('app.location') }}: {{ $location ? $location->name : 'N/A' }}
                                </span>
                            @endif
                            @if($employer_id)
                                @php
                                    $employer = \App\Models\Employer::find($employer_id);
                                @endphp
                                <span class="badge bg-success me-2 mb-2">
                                    <i class="ti ti-briefcase me-1"></i>
                                    {{ __('app.employer') }}: {{ $employer ? $employer->name : 'N/A' }}
                                </span>
                            @endif
                            @if($position_id)
                                @php
                                    $position = \App\Models\Work::find($position_id);
                                @endphp
                                <span class="badge bg-info me-2 mb-2">
                                    <i class="ti ti-user-check me-1"></i>
                                    {{ __('app.position') }}: {{ $position ? $position->name : 'N/A' }}
                                </span>
                            @endif
                            @if($section_id)
                                @php
                                    $section = \App\Models\Section::find($section_id);
                                @endphp
                                <span class="badge bg-dark me-2 mb-2">
                                    <i class="ti ti-layout-grid me-1"></i>
                                    {{ __('app.section') }}: {{ $section ? $section->name : 'N/A' }}
                                </span>
                            @endif
                            @if($team_id)
                                @php
                                    $team = \App\Models\Team::find($team_id);
                                @endphp
                                <span class="badge bg-light text-dark me-2 mb-2">
                                    <i class="ti ti-users me-1"></i>
                                    {{ __('app.team') }}: {{ $team ? $team->name : 'N/A' }}
                                </span>
                            @endif
                            @if($employee_category_id)
                                @php
                                    $category = \App\Models\EmployeCategory::find($employee_category_id);
                                @endphp
                                <span class="badge bg-purple me-2 mb-2">
                                    <i class="ti ti-category me-1"></i>
                                    {{ __('app.employee_category') }}: {{ $category ? $category->name : 'N/A' }}
                                </span>
                            @endif
                            @if($birth_place_id)
                                @php
                                    $birthPlace = \App\Models\PlaceOfBirth::find($birth_place_id);
                                @endphp
                                <span class="badge bg-orange me-2 mb-2">
                                    <i class="ti ti-map me-1"></i>
                                    {{ __('app.birth_place') }}: {{ $birthPlace ? $birthPlace->name : 'N/A' }}
                                </span>
                            @endif
                            @if($minority_id !== null && $minority_id !== '')
                                <span class="badge bg-pink me-2 mb-2">
                                    <i class="ti ti-user-star me-1"></i>
                                    {{ __('app.minority') }}: {{ (string) $minority_id === '1' ? __('app.yes') : __('app.no') }}
                                </span>
                            @endif
                            @if($gender !== null && $gender !== '')
                                <span class="badge bg-cyan me-2 mb-2">
                                    <i class="ti ti-gender-bigender me-1"></i>
                                    {{ __('app.gender') }}: {{ (string) $gender === '0' ? __('app.male') : ((string) $gender === '1' ? __('app.female') : __('app.other')) }}
                                </span>
                            @endif
                            @if($language_id)
                                @php
                                    $languageNames = [
                                        'fr' => 'Français',
                                        'en' => 'English',
                                        'pt' => 'Português',
                                        'es' => 'Español',
                                    ];
                                @endphp
                                <span class="badge bg-indigo me-2 mb-2">
                                    <i class="ti ti-language me-1"></i>
                                    {{ __('app.language') }}: {{ $languageNames[$language_id] ?? $language_id }}
                                </span>
                            @endif
                            @if($work_status !== null && $work_status !== '')
                                @php
                                    $statusLabels = [
                                        '1' => __('app.permanent'),
                                        '2' => __('app.permanent_part_time'),
                                        '3' => __('app.temporary_full_time'),
                                        '4' => __('app.temporary_part_time')
                                    ];
                                @endphp
                                <span class="badge bg-teal me-2 mb-2">
                                    <i class="ti ti-briefcase me-1"></i>
                                    {{ __('app.work_status') }}: {{ $statusLabels[(string) $work_status] ?? 'N/A' }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">{{ __('app.selected_users') }}:</h6>
                        <div class="text-center">
                            <span class="badge bg-info fs-5">
                                <i class="ti ti-users me-1"></i>
                                {{ __('app.users_count') }}: <span id="estimatedUserCount">{{ $user_count }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sélection de l'itinéraire de travail et dates -->
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="ti ti-route me-2"></i>
                    {{ __('app.select_job_itinerary') }}
                </h5>
            </div>
            <div class="card-body">
                @if($jobItineraries->count() > 0)
                    <form id="jobItineraryForm" method="POST" action="{{ route('user-training.store-user-job-itinerary-filters-direct', app()->getLocale()) }}">
                        @csrf
                        <input type="hidden" name="department_id" value="{{ $department_id }}">
                        <input type="hidden" name="subdepartment_id" value="{{ $subdepartment_id }}">
                        <input type="hidden" name="employer_id" value="{{ $employer_id }}">
                        <input type="hidden" name="position_id" value="{{ $position_id }}">
                        <input type="hidden" name="location_id" value="{{ $location_id }}">
                        <input type="hidden" name="section_id" value="{{ $section_id }}">
                        <input type="hidden" name="team_id" value="{{ $team_id }}">
                        <input type="hidden" name="employee_category_id" value="{{ $employee_category_id }}">
                        <input type="hidden" name="birth_place_id" value="{{ $birth_place_id }}">
                        <input type="hidden" name="minority_id" value="{{ $minority_id }}">
                        <input type="hidden" name="gender" value="{{ $gender }}">
                        <input type="hidden" name="language_id" value="{{ $language_id }}">
                        <input type="hidden" name="work_status" value="{{ $work_status }}">
                        
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <!-- Sélection de l'itinéraire de travail -->
                                <div class="form-floating mb-4 select2-auto-height">
                                    <select class="form-select select2" id="job_itinerary_select" name="job_itinerary_id" required>
                                        <option value="">{{ __('app.select_job_itinerary') }}</option>
                                        @foreach($jobItineraries as $jobItinerary)
                                            <option value="{{ $jobItinerary->id }}" data-count="{{ $jobItinerary->training_count ?? 0 }}">
                                                {{ $jobItinerary->prefix ? $jobItinerary->prefix . ' - ' : '' }}{{ $jobItinerary->name }} ({{ $jobItinerary->training_count ?? 0 }} {{ __('app.trainings') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="job_itinerary_select">
                                        <i class="ti ti-route me-2"></i>
                                        {{ __('app.job_itinerary') }}
                                    </label>
                                </div>
                                
                                <!-- Dates d'assignation -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control" id="start_date" name="start_date" required value="{{ date('Y-m-d') }}">
                                            <label for="start_date">{{ __('app.start_date') }} *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control" id="end_date" name="end_date">
                                            <label for="end_date">{{ __('app.end_date') }}</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Informations de l'assignation -->
                                <div id="assignmentInfo" class="alert alert-info mb-4" style="display: none;">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <h6 class="text-primary">{{ __('app.users_count') }}</h6>
                                            <span class="badge bg-primary fs-6" id="userCountDisplay">{{ $user_count }}</span>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="text-warning">{{ __('app.trainings_count') }}</h6>
                                            <span class="badge bg-warning fs-6" id="trainingCountDisplay">0</span>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="text-success">{{ __('app.total_assignments') }}</h6>
                                            <span class="badge bg-success fs-6" id="totalAssignmentsDisplay">0</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center d-flex flex-wrap justify-content-center gap-3">
                                    <button type="submit" class="btn btn-warning btn-lg" id="continueBtn" disabled>
                                        <i class="ti ti-check me-2"></i>
                                        {{ __('app.assign_job_itinerary_to_filtered_users') }}
                                    </button>
                                    <a href="{{ route('training.user-assign.groups', app()->getLocale()) }}" class="btn btn-secondary btn-lg">
                                        <i class="ti ti-arrow-left me-2"></i>
                                        {{ __('app.back_to_groups') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="text-center py-5">
                        <div class="icon-circle bg-light mb-3 mx-auto">
                            <i class="ti ti-alert-circle fs-2 text-muted"></i>
                        </div>
                        <h5 class="text-muted">{{ __('app.no_job_itineraries_available') }}</h5>
                        <p class="text-muted">{{ __('app.no_job_itineraries_description') ?? 'Aucun itinéraire de travail n\'est disponible pour le moment.' }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>

<style>
.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card {
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: none;
    padding: 1rem 1.5rem;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
}

.badge {
    font-size: 0.75rem;
}

.filter-info {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.form-select-lg {
    padding: 1rem 1.5rem;
    font-size: 1.1rem;
}

.btn-lg {
    padding: 12px 30px;
    font-size: 1.1rem;
}

.alert {
    border-radius: 12px;
    border: none;
}
</style>

<script>
$(function() {
    // Initialiser Select2 avec recherche à 3 caractères minimum
    $('#job_itinerary_select').select2({
        minimumInputLength: 0,
        placeholder: {!! json_encode(__("app.select_job_itinerary")) !!},
        allowClear: true,
        language: {
            noResults: function() {
                return {!! json_encode(__("app.no_results_found")) !!};
            }
        }
    });

    const jobItinerarySelect = $('#job_itinerary_select');
    const continueBtn = $('#continueBtn');
    const form = $('#jobItineraryForm');
    const assignmentInfo = $('#assignmentInfo');
    const userCountDisplay = $('#userCountDisplay');
    const trainingCountDisplay = $('#trainingCountDisplay');
    const totalAssignmentsDisplay = $('#totalAssignmentsDisplay');
    
    const userCount = {{ $user_count }};

    // Activer/désactiver le bouton selon la sélection
    jobItinerarySelect.on('change', function() {
        const selectedValue = $(this).val();
        const selectedOption = $(this).find('option:selected');
        const trainingCount = selectedOption.data('count') || 0;
        
        if (selectedValue) {
            continueBtn.prop('disabled', false);
            
            // Afficher les informations d'assignation
            trainingCountDisplay.text(trainingCount);
            totalAssignmentsDisplay.text(userCount * trainingCount);
            assignmentInfo.show();
            
            // Mettre à jour le texte du bouton
            continueBtn.html(`<i class="ti ti-check me-2"></i> {{ __('app.assign') }} ${trainingCount} {{ __('app.trainings') }} → ${userCount} {{ __('app.users') }} (${userCount * trainingCount} {{ __('app.assignments') }})`);
        } else {
            continueBtn.prop('disabled', true);
            assignmentInfo.hide();
            continueBtn.html(`<i class="ti ti-check me-2"></i> {{ __('app.assign_job_itinerary_to_filtered_users') }}`);
        }
    });

    // Gérer la soumission du formulaire
    form.on('submit', function(e) {
        e.preventDefault();
        
        const selectedJobItineraryId = jobItinerarySelect.val();
        const startDate = $('#start_date').val();
        
        if (!selectedJobItineraryId) {
            alert('{{ __("app.please_select_job_itinerary") }}');
            return;
        }
        
        if (!startDate) {
            alert('{{ __("app.please_select_start_date") }}');
            return;
        }
        
        // Confirmation avant l'assignation
        const selectedOption = jobItinerarySelect.find('option:selected');
        const trainingCount = selectedOption.data('count') || 0;
        const totalAssignments = userCount * trainingCount;
        
        if (!confirm(`{{ __('app.confirm_job_itinerary_assignment') }}\n\n${trainingCount} {{ __('app.trainings') }} → ${userCount} {{ __('app.users') }} = ${totalAssignments} {{ __('app.assignments') }}`)) {
            return;
        }

        // Soumettre le formulaire
        this.submit();
    });
});
</script>

@endsection 
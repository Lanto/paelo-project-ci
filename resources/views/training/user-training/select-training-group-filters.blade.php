@extends('layouts.app-bo')
@section('title', __("app.select_training_group"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="text-center mb-4">
            <h3>{{ __("app.select_training_group") }}</h3>
            <p class="text-muted">{{ __('app.select_training_group_description') ?? 'Choisissez un groupe de formations à assigner aux utilisateurs filtrés' }}</p>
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
                                <span class="badge bg-primary me-2 mb-2">
                                    <i class="ti ti-users me-1"></i>
                                    {{ __('app.team') }}: {{ $team ? $team->name : 'N/A' }}
                                </span>
                            @endif
                            @if($employee_category_id)
                                @php
                                    $employeeCategory = \App\Models\EmployeCategory::find($employee_category_id);
                                @endphp
                                <span class="badge bg-secondary me-2 mb-2">
                                    <i class="ti ti-category me-1"></i>
                                    {{ __('app.employee_category') }}: {{ $employeeCategory ? $employeeCategory->name : 'N/A' }}
                                </span>
                            @endif
                            @if($birth_place_id)
                                @php
                                    $birthPlace = \App\Models\PlaceOfBirth::find($birth_place_id);
                                @endphp
                                <span class="badge bg-warning me-2 mb-2">
                                    <i class="ti ti-map-pin me-1"></i>
                                    {{ __('app.birth_place') }}: {{ $birthPlace ? $birthPlace->name : 'N/A' }}
                                </span>
                            @endif
                            @if($minority_id !== null && $minority_id !== '')
                                <span class="badge bg-info me-2 mb-2">
                                    <i class="ti ti-user-star me-1"></i>
                                    {{ __('app.minority') }}: {{ $minority_id == 1 ? __('app.yes') : __('app.no') }}
                                </span>
                            @endif
                            @if($gender !== null && $gender !== '')
                                <span class="badge bg-success me-2 mb-2">
                                    <i class="ti ti-gender-bigender me-1"></i>
                                    {{ __('app.gender') }}: {{ (string) $gender === '0' ? __('app.male') : ((string) $gender === '1' ? __('app.female') : __('app.other')) }}
                                </span>
                            @endif
                            @if($language_id)
                                <span class="badge bg-dark me-2 mb-2">
                                    <i class="ti ti-language me-1"></i>
                                    {{ __('app.language') }}: {{ $language_id }}
                                </span>
                            @endif
                            @if($work_status !== null && $work_status !== '')
                                <span class="badge bg-primary me-2 mb-2">
                                    <i class="ti ti-briefcase me-1"></i>
                                    {{ __('app.work_status') }}: {{ $work_status }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">{{ __('app.estimated_users') }}:</h6>
                        <div class="text-center">
                            <span class="badge bg-info fs-5">
                                <i class="ti ti-users me-1"></i>
                                {{ __('app.users_count') }}: <span id="estimatedUserCount">...</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sélection du groupe de formations et dates -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="ti ti-users-group me-2"></i>
                    {{ __('app.select_training_group') }}
                </h5>
            </div>
            <div class="card-body">
                @if($trainingGroups->count() > 0)
                    <form id="trainingGroupForm" method="POST" action="{{ route('user-training.store-training-group-filters', app()->getLocale()) }}">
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
                                <!-- Sélection du groupe de formations -->
                                <div class="form-floating mb-4 select2-auto-height">
                                    <select class="form-select select2" id="training_group_select" name="training_group_id" required>
                                        <option value="">{{ __('app.select_training_group') }}</option>
                                        @foreach($trainingGroups as $trainingGroup)
                                            <option value="{{ $trainingGroup->id }}" data-count="{{ $trainingGroup->training_count ?? 0 }}">
                                                {{ $trainingGroup->prefix ? $trainingGroup->prefix . ' - ' : '' }}{{ $trainingGroup->name }} ({{ $trainingGroup->training_count ?? 0 }} {{ __('app.trainings') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="training_group_select">
                                        <i class="ti ti-users-group me-2"></i>
                                        {{ __('app.training_group') }}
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
                                            <span class="badge bg-primary fs-6" id="userCountDisplay">...</span>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="text-success">{{ __('app.trainings_count') }}</h6>
                                            <span class="badge bg-success fs-6" id="trainingCountDisplay">0</span>
                                        </div>
                                        <div class="col-md-4">
                                            <h6 class="text-warning">{{ __('app.total_assignments') }}</h6>
                                            <span class="badge bg-warning fs-6" id="totalAssignmentsDisplay">0</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center d-flex flex-wrap justify-content-center gap-3">
                                    <button type="submit" class="btn btn-success btn-lg" id="continueBtn" disabled>
                                        <i class="ti ti-check me-2"></i>
                                        {{ __('app.assign_training_group_to_filtered_users') }}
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
                        <h5 class="text-muted">{{ __('app.no_training_groups_available') }}</h5>
                        <p class="text-muted">{{ __('app.no_training_groups_description') ?? 'Aucun groupe de formations n\'est disponible pour le moment.' }}</p>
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

.form-floating > .form-control,
.form-floating > .form-select {
    height: calc(3.5rem + 2px);
    line-height: 1.25;
}

.form-floating > label {
    padding: 1rem 0.75rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser Select2 avec recherche à 3 caractères minimum
    $('#training_group_select').select2({
        minimumInputLength: 0,
        placeholder: {!! json_encode(__("app.select_training_group")) !!},
        allowClear: true,
        language: {
            noResults: function() {
                return {!! json_encode(__("app.no_results_found")) !!};
            }
        }
    }).on('change', function() {
        updateAssignmentInfo();
    });

    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const continueBtn = document.getElementById('continueBtn');
    const assignmentInfo = document.getElementById('assignmentInfo');
    const userCountDisplay = document.getElementById('userCountDisplay');
    const trainingCountDisplay = document.getElementById('trainingCountDisplay');
    const totalAssignmentsDisplay = document.getElementById('totalAssignmentsDisplay');

    // Calculer le nombre d'utilisateurs estimé
    calculateEstimatedUsers();

    function calculateEstimatedUsers() {
        const params = new URLSearchParams();
        if ('{{ $department_id }}') params.append('department', '{{ $department_id }}');
        if ('{{ $subdepartment_id }}') params.append('subdepartment', '{{ $subdepartment_id }}');
        if ('{{ $employer_id }}') params.append('employer', '{{ $employer_id }}');
        if ('{{ $position_id }}') params.append('position', '{{ $position_id }}');
        if ('{{ $location_id }}') params.append('location', '{{ $location_id }}');
        if ('{{ $section_id }}') params.append('section', '{{ $section_id }}');
        if ('{{ $team_id }}') params.append('team', '{{ $team_id }}');
        if ('{{ $employee_category_id }}') params.append('employee_category', '{{ $employee_category_id }}');
        if ('{{ $birth_place_id }}') params.append('birth_place', '{{ $birth_place_id }}');
        if ('{{ $minority_id }}' !== '') params.append('minority', '{{ $minority_id }}');
        if ('{{ $gender }}' !== '') params.append('gender', '{{ $gender }}');
        if ('{{ $language_id }}') params.append('language', '{{ $language_id }}');
        if ('{{ $work_status }}' !== '') params.append('work_status', '{{ $work_status }}');

        fetch(`{{ route('training.user-assign.user-count', [app()->getLocale()]) }}?${params}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('estimatedUserCount').textContent = data.user_count;
                    userCountDisplay.textContent = data.user_count;
                } else {
                    document.getElementById('estimatedUserCount').textContent = '0';
                    userCountDisplay.textContent = '0';
                }
            })
            .catch(error => {
                console.error('Erreur lors du calcul des utilisateurs:', error);
                document.getElementById('estimatedUserCount').textContent = '0';
                userCountDisplay.textContent = '0';
            });
    }

    function updateAssignmentInfo() {
        const trainingGroupSelect = document.getElementById('training_group_select');
        const selectedOption = trainingGroupSelect.options[trainingGroupSelect.selectedIndex];
        const trainingCount = selectedOption ? parseInt(selectedOption.dataset.count) || 0 : 0;
        const userCount = parseInt(userCountDisplay.textContent) || 0;
        const totalAssignments = trainingCount * userCount;

        trainingCountDisplay.textContent = trainingCount;
        totalAssignmentsDisplay.textContent = totalAssignments;

        if (trainingGroupSelect.value && startDateInput.value) {
            assignmentInfo.style.display = 'block';
            continueBtn.disabled = false;
        } else {
            assignmentInfo.style.display = 'none';
            continueBtn.disabled = true;
        }
    }

    startDateInput.addEventListener('change', updateAssignmentInfo);
    endDateInput.addEventListener('change', updateAssignmentInfo);

    // Validation du formulaire
    document.getElementById('trainingGroupForm').addEventListener('submit', function(e) {
        if (!trainingGroupSelect.value) {
            e.preventDefault();
            alert('{{ __("app.please_select_training_group") }}');
            return false;
        }
        if (!startDateInput.value) {
            e.preventDefault();
            alert('{{ __("app.please_select_start_date") }}');
            return false;
        }
    });
});
</script>
@endsection 
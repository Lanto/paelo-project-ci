@extends('layouts.app-bo')
@section('title', __("app.select_training_group"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="text-center mb-4">
            <h3>{{ __("app.select_training_group") }}</h3>
            <p class="text-muted">{{ __('app.select_training_group_description') ?? 'Choisissez un groupe de formations à assigner au groupe d\'utilisateurs' }}</p>
        </div>

        <!-- Informations du groupe d'utilisateurs -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0 text-white">
                    <i class="ti ti-users me-2"></i>
                    {{ __('app.selected_user_group') }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">{{ $userGroup->name }}</h6>
                        <p class="text-muted mb-0">{{ __('app.users_count') }}: <strong>{{ $user_count }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">{{ __('app.group_members') }}:</h6>
                        <div class="user-list-container">
                            <div class="user-list" id="userList">
                                @foreach($users as $user)
                                    <span class="badge bg-light text-dark user-badge">{{ $user->fname }} {{ $user->lname }}</span>
                                @endforeach
                            </div>
                            @if($users->count() > 20)
                                <div class="text-center mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="toggleUserList">
                                        <i class="ti ti-eye me-1"></i>
                                        {{ __('app.show_all_users') }}
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sélection du groupe de formations et dates -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0 text-white">
                    <i class="ti ti-users-group me-2"></i>
                    {{ __('app.select_training_group') }}
                </h5>
            </div>
            <div class="card-body">
                @if($trainingGroups->count() > 0)
                    <form id="trainingGroupForm" method="POST" action="{{ route('user-training.store-user-training-group-direct', app()->getLocale()) }}">
                        @csrf
                        <input type="hidden" name="user_group_id" value="{{ $userGroup->id }}" />
                        
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <!-- Sélection du groupe de formations -->
                                <div class="form-floating mb-4 select2-auto-height">
                                    <select class="form-select form-select-lg select2-search" id="training_group_select" name="training_group_id" required>
                                        <option value="">{{ __('app.select_training_group') }}</option>
                                        @foreach($trainingGroups as $trainingGroup)
                                            <option value="{{ $trainingGroup->id }}" data-count="{{ $trainingGroup->training_count }}">
                                                {{ $trainingGroup->prefix ? $trainingGroup->prefix . ' — ' : '' }}{{ $trainingGroup->name }} ({{ $trainingGroup->training_count }} {{ __('app.trainings') }})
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
                                            <span class="badge bg-primary fs-6" id="userCountDisplay">{{ $user_count }}</span>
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
                                        {{ __('app.assign_training_group_to_users') }}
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

.user-list-container {
    max-height: 200px;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.user-list-container.expanded {
    max-height: none;
}

.user-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.25rem;
    max-height: 150px;
    overflow-y: auto;
}

.user-badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
    margin: 0.1rem;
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
    const trainingGroupSelect = $('#training_group_select');
    const continueBtn = $('#continueBtn');
    const form = $('#trainingGroupForm');
    const assignmentInfo = $('#assignmentInfo');
    const userCountDisplay = $('#userCountDisplay');
    const trainingCountDisplay = $('#trainingCountDisplay');
    const totalAssignmentsDisplay = $('#totalAssignmentsDisplay');
    
    const userCount = {{ $user_count }};

    trainingGroupSelect.select2({
        width: '100%',
        placeholder: '{{ __('app.search') }}...',
        allowClear: true,
        language: {
            noResults: function() {
                return '{{ __('app.no_results_found') }}';
            },
            searching: function() {
                return '{{ __('app.searching') }}...';
            }
        }
    });

    // Activer/désactiver le bouton selon la sélection
    trainingGroupSelect.on('change', function() {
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
            continueBtn.html(`<i class="ti ti-check me-2"></i> {{ __('app.assign_training_group_to_users') }}`);
        }
    });

    // Gérer la soumission du formulaire
    form.on('submit', function(e) {
        e.preventDefault();
        
        const selectedTrainingGroupId = trainingGroupSelect.val();
        const startDate = $('#start_date').val();
        
        if (!selectedTrainingGroupId) {
            alert('{{ __("app.please_select_training_group") }}');
            return;
        }
        
        if (!startDate) {
            alert('{{ __("app.please_select_start_date") }}');
            return;
        }
        
        // Confirmation avant l'assignation
        const selectedOption = trainingGroupSelect.find('option:selected');
        const trainingCount = selectedOption.data('count') || 0;
        const totalAssignments = userCount * trainingCount;
        
        if (!confirm(`{{ __('app.confirm_training_group_assignment') }}\n\n${trainingCount} {{ __('app.trainings') }} → ${userCount} {{ __('app.users') }} = ${totalAssignments} {{ __('app.assignments') }}`)) {
            return;
        }

        // Soumettre le formulaire
        this.submit();
    });

    // Gérer l'affichage de la liste des utilisateurs
    const toggleUserListBtn = $('#toggleUserList');
    const userListContainer = $('.user-list-container');
    
    if (toggleUserListBtn.length) {
        toggleUserListBtn.on('click', function() {
            const isExpanded = userListContainer.hasClass('expanded');
            
            if (isExpanded) {
                userListContainer.removeClass('expanded');
                $(this).html('<i class="ti ti-eye me-1"></i> {{ __("app.show_all_users") }}');
            } else {
                userListContainer.addClass('expanded');
                $(this).html('<i class="ti ti-eye-off me-1"></i> {{ __("app.hide_users") }}');
            }
        });
    }
});
</script>

@endsection 
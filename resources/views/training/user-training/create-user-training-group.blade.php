@extends('layouts.app-bo')
@section('title', __("app.assign_training_group_to_user_group"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="text-center">
            <h3>{{ __("app.assign_training_group_to_user_group") }}</h3>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h4 class="card-title">
                            <strong>{{ __("app.user_group") }} : </strong> {{ $userGroup->name }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('app.training_group') }} : </b> {{ $trainingGroup->name }}
                        </div>
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('app.users_count') }} : </b> {{ $user_count }} {{ __('app.users') }}
                        </div>
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('app.trainings_count') }} : </b> {{ $training_count }} {{ __('app.trainings') }}
                        </div>
                    </div>
                    <div class="mb-3 mb-md-0 text-end">
                        <h4 class="card-title">
                            {{ __("app.confirm_assignment") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.total_assignments') }} <b>{{ $user_count * $training_count }}</b> {{ __('app.assignments') }}</div>
                    </div>
                </div>
                
                <!-- Liste des utilisateurs du groupe -->
                <div class="mb-4">
                    <h5>{{ __('app.user_group_members') }} :</h5>
                    <div class="row">
                        @foreach($users as $user)
                        <div class="col-md-4 col-lg-3 mb-2">
                            <div class="badge bg-primary-subtle text-primary p-2">
                                <i class="ti ti-user me-1"></i>
                                {{ $user->fname }} {{ $user->lname }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Liste des formations du groupe -->
                <div class="mb-4">
                    <h5>{{ __('app.training_group_contents') }} :</h5>
                    <div class="row">
                        @foreach($trainings as $training)
                        <div class="col-md-6 col-lg-4 mb-2">
                            <div class="badge bg-success-subtle text-success p-2">
                                <i class="ti ti-book me-1"></i>
                                {{ $training->name }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <br>
                <form action="{{ route('user-training.store-user-training-group', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" name="user_group_id" value="{{ $userGroup->id }}" />
                    <input type="hidden" name="training_group_id" value="{{ $trainingGroup->id }}" />
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="start_date" name="start_date" required value="{{ date('Y-m-d') }}">
                                <label for="start_date">{{ __('app.start_date') }} *</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="end_date" name="end_date">
                                <label for="end_date">{{ __('app.end_date') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="ti ti-users-group fs-4"></i>
                                {{ __('app.assign_training_group_to_users') }}
                            </button>
                            <a href="{{ route('training.user-assign.groups', $locale) }}" class="btn bg-danger-subtle text-danger ms-6">
                                <i class="ti ti-circle-x fs-4"></i>
                                {{ __('app.cancel') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        const submitBtn = $("#submitBtn");
        const userCount = {{ $user_count }};
        const trainingCount = {{ $training_count }};
        const totalAssignments = userCount * trainingCount;

        // Mettre à jour le texte du bouton avec les informations
        submitBtn.html(`<i class="ti ti-users-group fs-4"></i> {{ __('app.assign') }} ${trainingCount} {{ __('app.trainings') }} → ${userCount} {{ __('app.users') }} (${totalAssignments} {{ __('app.assignments') }})`);

        // Validation du formulaire
        $('form').on('submit', function(e) {
            const startDate = $('#start_date').val();
            if (!startDate) {
                e.preventDefault();
                alert('{{ __("app.please_select_start_date") }}');
                return false;
            }
            
            // Confirmation avant l'assignation
            if (!confirm(`{{ __('app.confirm_training_group_assignment') }}`)) {
                e.preventDefault();
                return false;
            }
        });
    });
</script>
@endsection 
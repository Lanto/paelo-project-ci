@extends('layouts.app-bo')
@section('title', __('users.bulk_edit_users'))
@section('content')

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">{{ __('app.Bulk Edit Employees') }}</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.bulkEditStore', ['locale' => $locale]) }}" class="needs-validation" novalidate>
                @csrf
                <!-- Hidden field for user IDs -->
                @if(isset($selected_users))
                    @foreach($selected_users as $user_id)
                        <input type="hidden" name="user_ids[]" value="{{ $user_id }}">
                    @endforeach
                @endif

                <div class="row">
                    <!-- First Column -->
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="sex" class="form-label">{{ __('Sexe') }}</label>
                            <select class="form-select" id="sex" name="sex">
                                <option value="">{{ __('Selectionner...') }}</option>
                                <option value="M">{{ __('Masculin') }}</option>
                                <option value="F">{{ __('Féminin') }}</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="location_id" class="form-label">{{ __('Lieu-Division') }}</label>
                            <select class="form-select" id="location_id" name="location_id">
                                <option value="">{{ __('Selectionner...') }}</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="datestart" class="form-label">{{ __('Date de début') }}</label>
                            <input type="date" class="form-control" id="datestart" name="datestart">
                        </div>

                        <div class="form-group mb-3">
                            <label for="department_id" class="form-label">{{ __('Département') }}</label>
                            <select class="form-select" id="department_id" name="department_id">
                                <option value="">{{ __('Selectionner...') }}</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Second Column -->
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="datestop" class="form-label">{{ __('Date de fin') }}</label>
                            <input type="date" class="form-control" id="datestop" name="datestop">
                        </div>

                        <div class="form-group mb-3">
                            <label for="subdepartment_id" class="form-label">{{ __('Sous département') }}</label>
                            <select class="form-select" id="subdepartment_id" name="subdepartment_id">
                                <option value="">{{ __('Selectionner...') }}</option>
                                @foreach($subdepartments as $subdepartment)
                                    <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="job_status" class="form-label">{{ __('Statut du travail') }}</label>
                            <select class="form-select" id="job_status" name="job_status">
                                <option value="">{{ __('Selectionner...') }}</option>
                                <option value="1">{{ __('Permanent') }}</option>
                                <option value="2">{{ __('Permanent temps partiel') }}</option>
                                <option value="3">{{ __('Temporaire temps plein') }}</option>
                                <option value="4">{{ __('Temporaire temps partiel') }}</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="section_id" class="form-label">{{ __('Section') }}</label>
                            <select class="form-select" id="section_id" name="section_id">
                                <option value="">{{ __('Selectionner...') }}</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Third Column -->
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="team_id" class="form-label">{{ __('Equipe') }}</label>
                            <select class="form-select" id="team_id" name="team_id">
                                <option value="">{{ __('Selectionner...') }}</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="minority" class="form-label">{{ __('Minorité visible') }}</label>
                            <select class="form-select" id="minority" name="minority">
                                <option value="">{{ __('Selectionner...') }}</option>
                                <option value="0">{{ __('Non') }}</option>
                                <option value="1">{{ __('Oui') }}</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="work_id" class="form-label">{{ __('Poste') }}</label>
                            <select class="form-select" id="work_id" name="work_id">
                                <option value="">{{ __('Selectionner...') }}</option>
                                @foreach($jobs as $job)
                                    <option value="{{ $job->id }}">{{ $job->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="status" class="form-label">{{ __('Statut') }}</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">{{ __('Selectionner...') }}</option>
                                <option value="0">{{ __('Inactif') }}</option>
                                <option value="1">{{ __('Actif') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Fourth Row -->
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="employer_id" class="form-label">{{ __('Employeur') }}</label>
                            <select class="form-select" id="employer_id" name="employer_id">
                                <option value="">{{ __('Selectionner...') }}</option>
                                @foreach($employers as $employer)
                                    <option value="{{ $employer->id }}">{{ $employer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="role_id" class="form-label">{{ __('Rôle') }}</label>
                            <select class="form-select" id="role_id" name="role_id">
                                <option value="">{{ __('Selectionner...') }}</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="lang" class="form-label">{{ __('Langue') }}</label>
                            <select class="form-select" id="lang" name="lang">
                                <option value="">{{ __('Selectionner...') }}</option>
                                <option value="fr">{{ __('Français') }}</option>
                                <option value="en">{{ __('Anglais') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> {{ __('app.Save Changes') }}
                        </button>
                        <a href="{{ route('users.index', ['locale' => $locale, 'is_temporary' => 0]) }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> {{ __('app.Cancel') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize date pickers
        $('#datestart, #datestop').flatpickr({
            dateFormat: "Y-m-d",
            allowInput: true,
            locale: "fr"
        });

        // Form validation
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    });
</script>
@endpush
@endsection 
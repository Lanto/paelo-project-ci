@extends('layouts.app-bo')
@section('title', __('app.create_new_training_demand'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="training-demand">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="solar:book-bookmark-minimalistic-outline"></iconify-icon>
                            {{ __("menus.send_training_reminder") }}
                        </h4>
                    </div> <!--
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('training-demand.list', $locale) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>-->
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div id="user_list">
                            <!-- La liste des utilisateurs sera chargée ici dynamiquement -->
                        </div>
                    </div>
                </div>
                <br />
                <form action="{{ route('training-reminder.store', $locale) }}" method="POST" onsubmit="return validation()" class="needs-validation" novalidate>
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="training_category_id" class="form-label">{{ __("app.training_category") }}</label>
                            <select name="training_category_id" id="training_category_id" class="form-control" onchange="loadTrainings(this.value)">
                                <option value="">{{ __("app.select_training_category") }}</option>
                                @foreach ($trainingCategories as $trainingCategory)
                                    <option value="{{ $trainingCategory->id }}">{{ $trainingCategory->new_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label for="training_id" class="form-label">{{ __("app.training") }}</label>
                            <select name="training_id" id="training_id" class="form-control" disabled>
                                <option value="">{{ __("app.select_training") }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="department_id" class="form-label">{{ __("app.department") }}</label>
                            <select name="department_id" id="department_id" class="form-control">
                                <option value="">{{ __("app.select_department") }}</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="subdepartment_id" class="form-label">{{ __("app.subdepartment") }}</label>
                            <select name="subdepartment_id" id="subdepartment_id" class="form-control">
                                <option value="">{{ __("app.select_subdepartment") }}</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="employer_id" class="form-label">{{ __("app.employer") }}</label>
                            <select name="employer_id" id="employer_id" class="form-control">
                                <option value="">{{ __("app.select_employer") }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="job_id" class="form-label">{{ __("app.job") }}</label>
                            <select name="job_id" id="job_id" class="form-control">
                                <option value="">{{ __("app.select_job") }}</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="location_id" class="form-label">{{ __("app.location") }}</label>
                            <select name="location_id" id="location_id" class="form-control">
                                <option value="">{{ __("app.select_location") }}</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="section_id" class="form-label">{{ __("app.section") }}</label>
                            <select name="section_id" id="section_id" class="form-control">
                                <option value="">{{ __("app.select_section") }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="employe_category_id" class="form-label">{{ __("app.employe_category") }}</label>
                            <select name="employe_category_id" id="employe_category_id" class="form-control">
                                <option value="">{{ __("app.select_employe_category") }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="team_id" class="form-label">{{ __("app.team") }}</label>
                            <select name="team_id" id="team_id" class="form-control">
                                <option value="">{{ __("app.select_team") }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="message" class="form-label">{{ __("app.message") }}</label>
                            <textarea name="message" id="message" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="date_send" class="form-label">{{ __("app.date_send") }}</label>
                            <input type="date" name="date_send" id="date_send" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <button type="reset" class="btn btn-secondary me-2" onclick="resetForm()">{{ __("app.reset") }}</button>
                            <button type="submit" class="btn btn-primary" id="send_reminder">{{ __("app.save") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>


@section('scripts')
<script>
    function loadTrainings(categoryId) {
        const trainingSelect = document.getElementById('training_id');
        trainingSelect.disabled = true;
        trainingSelect.innerHTML = '<option value="">{{ __("app.select_training") }}</option>';
        
        if (categoryId) {
            fetch(`{{ route('trainings.get-by-category', ['locale' => $locale, 'category_id' => '__CATEGORY_ID__']) }}`.replace('__CATEGORY_ID__', categoryId))
                .then(response => response.json())
                .then(data => {
                    data.forEach(training => {
                        const option = document.createElement('option');
                        option.value = training.id;
                        option.textContent = training.name;
                        trainingSelect.appendChild(option);
                    });
                    trainingSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error loading trainings:', error);
                });
        }
    }

    function loadFilteredUsers() {
        const filters = {
            training_category_id: $('#training_category_id').val(),
            training_id: $('#training_id').val(),
            department_id: $('#department_id').val(),
            subdepartment_id: $('#subdepartment_id').val(),
            employer_id: $('#employer_id').val(),
            job_id: $('#job_id').val(),
            location_id: $('#location_id').val(),
            section_id: $('#section_id').val(),
            employe_category_id: $('#employe_category_id').val(),
            team_id: $('#team_id').val()
        };

        $.ajax({
            url: '{{ route("training-reminder.get-filtered-users", $locale) }}',
            type: 'GET',
            data: filters,
            success: function(response) {
                const userList = $('#user_list');                

                if (response.count.length > 0) {
                    userList.empty();
                    userList.append(`
                        <div class="form-check">
                            <div class="alert alert-info mt-3">
                                <p><strong>Total d'utilisateurs trouvés:</strong> ${response.count[0].total_users}</p>
                                <p><strong>Utilisateurs avec courriel:</strong> ${response.count[0].users_with_email}</p>
                                <p><strong>Utilisateurs sans courriel perso:</strong> ${response.count[0].users_without_email_perso}</p>
                                <p><strong>Utilisateurs sans courriel pro:</strong> ${response.count[0].users_without_email_pro}</p>
                            </div>
                        </div>
                    `);
                    $('#send_reminder').prop('disabled', false);
                } else {
                    userList.empty();
                    userList.append(`
                        <div class="alert alert-danger mt-3">
                            <p>Aucun utilisateur trouvé</p>
                        </div>
                    `);
                    $('#send_reminder').prop('disabled', true);
                }
            },
            error: function(xhr) {
                console.error('Erreur lors du chargement des utilisateurs:', xhr);
            }
        });
    }

    function resetForm() {
        const userList = $('#user_list');
        userList.empty();
        $('#send_reminder').prop('disabled', false);
    }

    // Attacher les gestionnaires d'événements aux sélecteurs
    $(document).ready(function() {
        const selectors = [
            '#training_category_id',
            '#training_id',
            '#department_id',
            '#subdepartment_id',
            '#employer_id',
            '#job_id',
            '#location_id',
            '#section_id',
            '#category_id',
            '#team_id'
        ];

        selectors.forEach(selector => {
            $(selector).on('change', loadFilteredUsers);
        });
    });
</script>
@endsection
@endsection
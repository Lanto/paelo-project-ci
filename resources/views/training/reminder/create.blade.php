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
                            <div class="alert alert-light border mt-2 mb-0">
                                Sélectionnez une catégorie puis une formation pour afficher les utilisateurs concernés.
                            </div>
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
            training_id: $('#training_id').val()
        };

        if (!filters.training_id || !filters.training_category_id) {
            $('#user_list').empty();
            $('#send_reminder').prop('disabled', true);
            return;
        }

        $('#user_list').html(`
            <div class="alert alert-light border mt-2">
                Chargement des utilisateurs...
            </div>
        `);

        $.ajax({
            url: '{{ route("training-reminder.get-filtered-users", $locale) }}',
            type: 'GET',
            data: filters,
            success: function(response) {
                const userList = $('#user_list');                

                if ((response.count || 0) > 0) {
                    const usersHtml = (response.users || []).map(user =>
                        `<li class="list-group-item d-flex align-items-center">
                            <span class="badge bg-light text-dark border me-2">#${user.id}</span>
                            <span>${user.fname ?? ''} ${user.lname ?? ''}</span>
                        </li>`
                    ).join('');

                    userList.empty();
                    userList.append(`
                        <div class="card border-info mt-2">
                            <div class="card-header bg-info-subtle d-flex justify-content-between align-items-center">
                                <strong>Utilisateurs concernés</strong>
                                <span class="badge bg-info">${response.count}</span>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush" style="max-height: 280px; overflow-y: auto;">
                                    ${usersHtml}
                                </ul>
                            </div>
                        </div>
                    `);
                    $('#send_reminder').prop('disabled', false);
                } else {
                    userList.empty();
                    userList.append(`
                        <div class="alert alert-warning border mt-2 mb-0">
                            Aucun utilisateur trouvé pour cette formation.
                        </div>
                    `);
                    $('#send_reminder').prop('disabled', true);
                }
            },
            error: function(xhr) {
                const userList = $('#user_list');
                userList.empty();
                userList.append(`
                    <div class="alert alert-danger border mt-2 mb-0">
                        Une erreur est survenue lors du chargement des utilisateurs.
                    </div>
                `);
                console.error('Erreur lors du chargement des utilisateurs:', xhr);
            }
        });
    }

    function resetForm() {
        const userList = $('#user_list');
        userList.empty();
        $('#send_reminder').prop('disabled', true);
    }

    // Attacher les gestionnaires d'événements aux sélecteurs
    $(document).ready(function() {
        $('#send_reminder').prop('disabled', true);

        $('#training_id').on('change', loadFilteredUsers);
        $('#training_category_id').on('change', function() {
            $('#user_list').html(`
                <div class="alert alert-light border mt-2 mb-0">
                    Sélectionnez une formation pour afficher les utilisateurs concernés.
                </div>
            `);
            $('#send_reminder').prop('disabled', true);
        });
    });
</script>
@endsection
@endsection
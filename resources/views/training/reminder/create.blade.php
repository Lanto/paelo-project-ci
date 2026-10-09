@extends('layouts.app-bo')
@section('title', __('app.create_new_training_demand'))
@section('content')

<div class="main-content container-fluid">
    <style>
        .reminder-shell .reminder-card {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.04);
        }
        .reminder-shell .reminder-title {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-weight: 700;
        }
        .reminder-shell .reminder-subtitle {
            color: #6c757d;
            margin-top: .25rem;
            margin-bottom: 0;
            font-size: .92rem;
        }
        .reminder-shell .filter-block {
            background: #f8f9fa;
            border: 1px solid #edf0f2;
            border-radius: 10px;
            padding: 14px 14px 4px 14px;
        }
        .reminder-shell .actions-row {
            background: #fbfdff;
            border: 1px dashed #dbe5f0;
            border-radius: 10px;
            padding: 10px;
        }
    </style>
    <section class="section">
        <div class="card reminder-card reminder-shell" id="training-demand">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title reminder-title mb-1">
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
                <form action="{{ route('training-reminder.store', $locale) }}" method="POST" onsubmit="return validation()" class="needs-validation" novalidate>
                    @csrf
                    <div class="filter-block mb-3">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="training_category_id" class="form-label">{{ __("app.training_category") }}</label>
                            <select name="training_category_id" id="training_category_id" class="form-control" onchange="loadTrainings(this.value)">
                                <option value="">{{ __("app.select_training_category") }}</option>
                                @foreach ($trainingCategories as $trainingCategory)
                                    <option value="{{ $trainingCategory->id }}">{{ __('menus.' . $trainingCategory->code) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="training_id" class="form-label">{{ __("app.training") }}</label>
                            <select name="training_id" id="training_id" class="form-control select2-reminder-training-id" style="width: 100%;" disabled>
                                <option value="">{{ __("app.select_training") }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="department_id" class="form-label">{{ __("app.department") }}</label>
                            <select name="department_id" id="department_id" class="form-control">
                                <option value="">{{ __("app.select_department") }}</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="subdepartment_id" class="form-label">{{ __("app.subdepartment") }}</label>
                            <select name="subdepartment_id" id="subdepartment_id" class="form-control">
                                <option value="">{{ __("app.select_subdepartment") }}</option>
                                @foreach ($subdepartments as $subdepartment)
                                    <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="employer_id" class="form-label">{{ __("app.employer") }}</label>
                            <select name="employer_id" id="employer_id" class="form-control">
                                <option value="">{{ __("app.select_employer") }}</option>
                                @foreach ($employers as $employer)
                                    <option value="{{ $employer->id }}">{{ $employer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="job_id" class="form-label">{{ __("app.job") }}</label>
                            <select name="job_id" id="job_id" class="form-control">
                                <option value="">{{ __("app.select_job") }}</option>
                                @foreach ($jobs as $job)
                                    <option value="{{ $job->id }}">{{ $job->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">                       
                        <div class="col-md-3 mb-3">
                            <label for="location_id" class="form-label">{{ __("app.location") }}</label>
                            <select name="location_id" id="location_id" class="form-control">
                                <option value="">{{ __("app.select_location") }}</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="section_id" class="form-label">{{ __("app.section") }}</label>
                            <select name="section_id" id="section_id" class="form-control">
                                <option value="">{{ __("app.select_section") }}</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="employe_category_id" class="form-label">{{ __("app.employe_category") }}</label>
                            <select name="employe_category_id" id="employe_category_id" class="form-control">
                                <option value="">{{ __("app.select_employe_category") }}</option>
                                @foreach ($employeCategories as $employeCategory)
                                    <option value="{{ $employeCategory->id }}">{{ $employeCategory->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="team_id" class="form-label">{{ __("app.team") }}</label>
                            <select name="team_id" id="team_id" class="form-control">
                                <option value="">{{ __("app.select_team") }}</option>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                   
                    </div>
                    <div class="row mb-3 text-center">
                        <div class="col-md-12 d-flex gap-2 flex-wrap actions-row justify-content-center">
                            <button type="button" class="btn btn-primary px-3" id="apply_filters_btn">
                                <i class="ti ti-filter me-1"></i>
                                Appliquer les filtres
                            </button>
                            <button type="button" class="btn btn-outline-secondary px-3" id="reset_filters_btn">
                                <i class="ti ti-refresh me-1"></i>
                                Réinitialiser les filtres
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert border text-center py-2 mb-2" style="background-color: #f8f9fa; color: #212529; border-color: #dee2e6;">
                                {{ __('app.reminder_active_uncompleted_note') }}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div id="user_list">
                                <div class="alert alert-light border mt-2 mb-0">
                                    Sélectionnez une catégorie puis une formation, puis cliquez sur "Appliquer les filtres".
                                </div>
                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="message" class="form-label">{{ __("app.message") }}</label>
                            <textarea name="message" id="message" class="form-control" rows="3" placeholder="Saisissez votre message de rappel..."></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="date_send" class="form-label">{{ __("app.date_send") }}</label>
                            <input type="hidden" name="date_send" value="{{ old('date_send', now()->format('Y-m-d')) }}">
                            <input type="date" id="date_send" class="form-control bg-light" value="{{ old('date_send', now()->format('Y-m-d')) }}" disabled aria-readonly="true" tabindex="-1">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-success" id="send_reminder">
                                <i class="ti ti-send me-1"></i>{{ __("app.save") }}
                            </button>
                            <button type="reset" class="btn btn-secondary" onclick="resetForm()">{{ __("app.reset") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>


@section('scripts')
<script>
    function trainingIdSelect2Opts(disabled) {
        return {
            width: '100%',
            disabled: !!disabled
        };
    }

    function destroyTrainingIdSelect2() {
        const $el = $('#training_id');
        if ($el.length && $el.data('select2')) {
            $el.select2('destroy');
        }
    }

    function initTrainingIdSelect2(disabled) {
        const $el = $('#training_id');
        if (typeof $.fn.select2 === 'undefined') {
            return;
        }
        $el.select2(trainingIdSelect2Opts(disabled));
    }

    function loadTrainings(categoryId) {
        const $trainingSelect = $('#training_id');
        destroyTrainingIdSelect2();
        $trainingSelect.prop('disabled', true);
        $trainingSelect.html('<option value="">{{ __("app.select_training") }}</option>');
        initTrainingIdSelect2(true);

        if (categoryId) {
            fetch(`{{ route('trainings.get-by-category', ['locale' => $locale, 'category_id' => '__CATEGORY_ID__']) }}?exclude_archived=1`.replace('__CATEGORY_ID__', categoryId))
                .then(response => response.json())
                .then(data => {
                    destroyTrainingIdSelect2();
                    $trainingSelect.html('<option value="">{{ __("app.select_training") }}</option>');
                    data.forEach(training => {
                        $trainingSelect.append($('<option></option>').attr('value', training.id).text(training.name));
                    });
                    $trainingSelect.prop('disabled', false);
                    initTrainingIdSelect2(false);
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

    function resetFilters() {
        $('#training_category_id').val('');
        destroyTrainingIdSelect2();
        $('#training_id').prop('disabled', true).html('<option value="">{{ __("app.select_training") }}</option>');
        initTrainingIdSelect2(true);
        $('#department_id').val('');
        $('#subdepartment_id').val('');
        $('#employer_id').val('');
        $('#job_id').val('');
        $('#location_id').val('');
        $('#section_id').val('');
        $('#employe_category_id').val('');
        $('#team_id').val('');
        $('#user_list').html(`
            <div class="alert alert-light border mt-2 mb-0">
                Sélectionnez une catégorie puis une formation, puis cliquez sur "Appliquer les filtres".
            </div>
        `);
        $('#send_reminder').prop('disabled', true);
    }

    function validation() {
        const categoryId = $('#training_category_id').val();
        const trainingId = $('#training_id').val();

        if (!categoryId || !trainingId) {
            alert('Veuillez sélectionner une catégorie et une formation.');
            return false;
        }

        if ($('#send_reminder').prop('disabled')) {
            alert('Veuillez appliquer les filtres pour charger les utilisateurs avant de sauvegarder.');
            return false;
        }

        return true;
    }

    // Attacher les gestionnaires d'événements aux sélecteurs
    $(document).ready(function() {
        $('#send_reminder').prop('disabled', true);

        destroyTrainingIdSelect2();
        initTrainingIdSelect2($('#training_id').prop('disabled'));

        $('#apply_filters_btn').on('click', loadFilteredUsers);
        $('#reset_filters_btn').on('click', resetFilters);

        $('#training_category_id').on('change', function() {
            $('#user_list').html(`
                <div class="alert alert-light border mt-2 mb-0">
                    Sélectionnez une formation pour afficher les utilisateurs concernés.
                </div>
            `);
            $('#training_id').val('').trigger('change');
            $('#send_reminder').prop('disabled', true);
        });
    });
</script>
@endsection
@endsection
@extends('layouts.app-bo')
@section('title', __('app.import_from_excel'))

@section('styles')
    <style>
        .readonly {
            background-color: #e9ecef;
        }

        /* Added styles */
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .card-body {
            padding: 2rem;
        }

        .page-title h3 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 2rem;
        }

        .form-control {
            border-radius: 4px;
            border: 1px solid #dce4ec;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn {
            border-radius: 4px;
            padding: 8px 16px;
            font-weight: 500;
        }

        .btn-success {
            background-color: #2ecc71;
            border-color: #27ae60;
        }

        .btn-success:hover {
            background-color: #27ae60;
            border-color: #219a52;
        }

        .btn-info {
            background-color: #3498db;
            border-color: #2980b9;
        }

        .btn-info:hover {
            background-color: #2980b9;
            border-color: #2472a4;
        }

        .control-label {
            font-weight: 500;
            color: #34495e;
        }

        .checkbox-label {
            font-weight: normal;
        }

        hr {
            border-top: 1px solid #eee;
            margin: 2rem 0;
        }

        .alert-danger {
            border-radius: 4px;
        }

        .help-block-error {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 5px;
        }

        .col-lg-2,
        .col-lg-5 {
            vertical-align: middle;
            text-align: center;
        }

        .header {
            font-weight: bold;
            font-size: 1.1rem;
        }

        .error {
            border: 2px solid red;
        }
    </style>
@endsection

@section('content')
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        function checkField(el) {
            let checkbox = document.getElementById(el.name + "_exists");
            if (el.value === "") {
                checkbox.checked = false;
            } else {
                checkbox.checked = true;
                el.classList.remove('error');
                document.getElementById(el.name + "_errors").innerHTML = "";
            }
        }

        function validateMyForm(form) {
            let valid = true;

            let elements = document.getElementsByClassName("exists");

            Array.prototype.forEach.call(elements, function(el) {
                let field = el.id.slice(0, -7);
                let row = document.getElementById(field + "_row");

                // Ignorer les champs masqués (théorie/pratique en LMS, etc.)
                if (row && (row.style.display === "none" || (window.getComputedStyle && window.getComputedStyle(row).display === "none"))) {
                    return;
                }

                if (el.checked == true) {
                    let val = document.getElementById(field);
                    if (val && val.value === "") {
                        valid = false;
                        document.getElementById(field + "_errors").innerHTML =
                            "{{ __('app.trainings_import_validate_empty_field') }}";
                        document.getElementById(field).className = document.getElementById(
                                field)
                            .className + " error";
                    }
                }
            });

            let worksheet = document.getElementById('worksheet');
            if (worksheet.value === "") {
                valid = false;
                document.getElementById("worksheet_errors").innerHTML =
                    "{{ __('app.trainings_import_validate_sheet') }}";
                worksheet.className = document.getElementById(
                        "worksheet")
                    .className + " error";
            }


            if (valid) {
                form.submit();
            } else {
                swal({
                    title: "{{ __('app.trainings_import_error_title') }}",
                    text: "{{ __('app.trainings_import_error_text') }}",
                    icon: "warning",
                    button: "OK",
                });
            }


        }

        function platform_select(el) {
            let main = document.getElementById("mainContent");
            let max_att = document.getElementById("max_attendancy_row");
            let threshold = document.getElementById("threshold_row");
            let restrict_ff = document.getElementById("task_video_restrict_fstforward_row");
            let randomize = document.getElementById("randomize_row");
            let disable = document.getElementById("disable_row");
            let signer = document.getElementById("signer_id_row");
            let self = document.getElementById("self_assign_row");
            let contractor = document.getElementById("contractor_assign_row");
            let form = document.getElementById("form_id_row");
            let survey = document.getElementById("survey_id_row");
            let following = document.getElementById("following_training_id_row");
            let level = document.getElementById("training_level_id_row");
            let theory = document.getElementById('requires_theory_row');
            let practice = document.getElementById('requires_practice_row');
            let theory_duration = document.getElementById('duration_th_row');
            let practice_duration = document.getElementById('duration_pr_row');
            let theory_exam = document.getElementById('needs_exam_th_row');
            let practice_exam = document.getElementById('needs_exam_pr_row');
            let location = document.getElementById('location_id_row');

            switch (el.value) {
                case "1":
                    main.style.display = "block";
                    theory.style.display = "flex";
                    practice.style.display = "flex";
                    theory_duration.style.display = "flex";
                    practice_duration.style.display = "flex";
                    theory_exam.style.display = "flex";
                    practice_exam.style.display = "flex";
                    level.style.display = "flex";
                    max_att.style.display = "none";
                    threshold.style.display = "flex";
                    restrict_ff.style.display = "flex";
                    randomize.style.display = "flex";
                    disable.style.display = "flex";
                    if (signer) signer.style.display = "flex";
                    self.style.display = "flex";
                    contractor.style.display = "flex";
                    form.style.display = "flex";
                    survey.style.display = "flex";
                    following.style.display = "none";
                    theory.style.display = "none";
                    theory_duration.style.display = "flex";
                    theory_exam.style.display = "flex";
                    practice.style.display = "none";
                    practice_duration.style.display = "none";
                    practice_exam.style.display = "none";
                    location.style.display = "flex";
                    // Décocher et vider pour ne pas bloquer la validation (champs non utilisés en LMS)
                    if (document.getElementById('requires_theory_exists')) { document.getElementById('requires_theory_exists').checked = false; }
                    if (document.getElementById('requires_theory')) { document.getElementById('requires_theory').value = ''; document.getElementById('requires_theory_errors').innerHTML = ''; }
                    if (document.getElementById('requires_practice_exists')) { document.getElementById('requires_practice_exists').checked = false; }
                    if (document.getElementById('requires_practice')) { document.getElementById('requires_practice').value = ''; document.getElementById('requires_practice_errors').innerHTML = ''; }
                    break;
                case "2":
                    main.style.display = "block";
                    theory.style.display = "none";
                    practice.style.display = "none";
                    theory_duration.style.display = "none";
                    practice_duration.style.display = "none";
                    theory_exam.style.display = "none";
                    practice_exam.style.display = "none";
                    level.style.display = "none";
                    max_att.style.display = "none";
                    threshold.style.display = "none";
                    restrict_ff.style.display = "none";
                    randomize.style.display = "none";
                    disable.style.display = "none";
                    if (signer) signer.style.display = "none";
                    self.style.display = "none";
                    contractor.style.display = "flex";
                    form.style.display = "none";
                    survey.style.display = "none";
                    following.style.display = "flex";
                    location.style.display = "none";
                    theory.style.display = "none";
                    theory_duration.style.display = "none";
                    theory_exam.style.display = "none";
                    practice.style.display = "none";
                    practice_duration.style.display = "none";
                    practice_exam.style.display = "none";
                    location.style.display = "flex";
                    break;
                case "100":
                    main.style.display = "block";
                    level.style.display = "flex";
                    max_att.style.display = "flex";
                    threshold.style.display = "none";
                    restrict_ff.style.display = "none";
                    randomize.style.display = "none";
                    disable.style.display = "none";
                    if (signer) signer.style.display = "none";
                    self.style.display = "none";
                    contractor.style.display = "none";
                    form.style.display = "none";
                    survey.style.display = "none";
                    if (following) following.style.display = "none";
                    location.style.display = "flex";
                    theory.style.display = "flex";
                    theory_duration.style.display = "flex";
                    theory_exam.style.display = "flex";
                    practice.style.display = "flex";
                    practice_duration.style.display = "flex";
                    practice_exam.style.display = "flex";
                    location.style.display = "flex";
                    break;
                case "":
                    main.style.display = "none";
                    break;
            }
        }
    </script>




    <div class="main-content container-fluid">

        <div class="page-title text-center">
            <h3>{{ __('app.import_from_excel') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        <form action="{{ route('training.import-handle', ['locale' => $locale]) }}" method="post"
                            enctype="multipart/form-data" id="import_form"
                            onsubmit="event.preventDefault(); validateMyForm(this);">
                            @csrf

                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-lg-12">
                                    <h1>{{ __('users.import_training') }}</h1>
                                    <h3>{{ __('users.select_field') }}</h3>
                                </div>
                            </div>

                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-lg-6">
                                    <p><b>{{ __('app.trainings_import_worksheet_name') }}</b></p>
                                    <input type="text" class="form-control" name="worksheet" id="worksheet"
                                        value="trainings" />
                                    <div style="font-weight:bold; color:red;" id="worksheet_errors"></div>
                                </div>
                                <div class="col-lg-6">
                                    <p><b>{{ __('app.trainings_import_duration_metric') }}</b></p>
                                    <select class="form-control" name="duration_metric" id="duration_metric">
                                        <option value=1 selected>{{ __('app.minutes') }}</option>
                                        <option value=2>{{ __('app.hours') }}</option>
                                    </select>
                                    <div style="font-weight:bold; color:red;" id="duration_metric_errors"></div>
                                </div>
                            </div>

                            <div class="row" style="margin: 5px;">
                                <div class="col-md-12" style="border:1px solid black; border-radius:25px;">
                                    <h3 style="text-align:center">{{ __('app.trainings_import_check_duplicates_with') }}
                                    </h3>
                                    <div class="row">
                                        <div class="col-md-4"></div>
                                        <div class="col-md-2">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input style="float:right; margin-top:8px;" type="checkbox"
                                                        name="match_name" checked />
                                                </div>
                                                <div class="col-md-10" style="font-size:1.2rem; text-align:left;">
                                                    <label for="match_name">{{ __('app.training_name') }}</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input style="float:right; margin-top:8px;" type="checkbox"
                                                        name="match_prefix" />
                                                </div>
                                                <div class="col-md-10" style="font-size:1.2rem; text-align:left;">
                                                    <label for="match_prefix">{{ __('app.prefix') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h3>{{ __('app.category') }}</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <select id="platform" name="platform" class="form-control"
                                        onchange="platform_select(this)">
                                        <option value=0 selected="selected">{{ __('app.select') }}</option>
                                        <option value=1>{{ __('app.online_training_evaluation') }}</option>
                                        <option value=2>{{ __('app.online_reading_procedures') }}</option>
                                        <option value=100>{{ __('app.external_presentiel') }}</option>
                                    </select>
                                </div>
                            </div>

                            <!-- headers -->
                            <div id="mainContent" style="display:none;">
                                <div class="row" style="margin-bottom: 5px; margin-top:25px;">
                                    <div class="col-lg-2">
                                        <p class="header">{{ __('app.import_field_exists') }}</p>
                                    </div>
                                    <div class="col-lg-5">
                                        <p class="header">{{ __('app.import_field_label') }}</p>
                                    </div>
                                    <div class="col-lg-5">
                                        <p class="header">{{ __('app.import_field_name') }}</p>

                                    </div>
                                </div>

                                <x-import-field :required="true" field_name="name" :disabled="true"
                                    translation_file="app" />

                                <x-import-field :required="true" field_name="prefix" :disabled="true"
                                    translation_file="app" />

                                <x-import-field :required="true" field_name="max_attendancy" translation_file="app" />

                                <x-import-field field_name="refresh" translation_file="app" />

                                <x-import-field :required="true" field_name="result" translation_file="app" notes="result_notes"
                                    default="result_default" />

                                <x-import-field field_name="threshold" translation_file="app" default="threshold_default" />

                                <x-import-field field_name="requires_theory" translation_file="app"
                                    notes="boolean_notes" />
                                <x-import-field field_name="duration_th" translation_file="app"
                                    translation="import_duration_th" />
                                <x-import-field field_name="needs_exam_th" translation_file="app" notes="boolean_notes" />

                                <x-import-field field_name="requires_practice" translation_file="app"
                                    notes="boolean_notes" />
                                <x-import-field field_name="duration_pr" translation_file="app"
                                    translation="import_duration_pr" />
                                <x-import-field field_name="needs_exam_pr" translation_file="app"
                                    notes="boolean_notes" />

                                <x-import-field field_name="training_level_id" translation_file="app"
                                    translation="level_of_the_training" />

                                <x-import-field field_name="task_video_restrict_fstforward" translation_file="app"
                                    notes="boolean_notes" />

                                <x-import-field field_name="signer_id" translation_file="app" translation="signer" />

                                <x-import-field field_name="details" translation_file="app" />

                                <x-import-field field_name="department_id" translation_file="app"
                                    translation="department" />

                                <x-import-field field_name="subdepartment_id" translation_file="app"
                                    translation="subdepartment" />

                                <x-import-field field_name="location_id" translation_file="app" translation="location" />

                                <x-import-field field_name="equipement_id" translation_file="app"
                                    translation="equipement" />

                                <x-import-field field_name="form_id" translation_file="app" translation="form"
                                    notes="form_id_notes" />

                                <x-import-field field_name="survey_id" translation_file="app"
                                    translation="personal_survey" notes="survey_id_notes" />

                                <x-import-field field_name="following_training_id" translation_file="app"
                                    translation="following_training_id" notes="following_training_id_notes" />

                                <x-import-field field_name="randomize" translation_file="app"
                                    translation="randomize_exam_question_order" notes="boolean_notes" />

                                <x-import-field field_name="disable" translation_file="app"
                                    translation="disable_training_after_completion" notes="boolean_notes" />

                                <x-import-field field_name="self_assign" translation_file="app"
                                    translation="can_be_self_assigned" notes="boolean_notes" />

                                <x-import-field field_name="contractor_assign" translation_file="app"
                                    translation="can_be_assigned_by_a_contractor" notes="boolean_notes" />

                                {{-- File upload --}}

                                <div class="row" style="margin-top:25px;">
                                    <div class="col-md-3"></div>
                                    <div class="col-md-6 text-center">
                                        <h3>File Upload</h3>
                                        <input type="file"
                                            accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                                            name="trainings_file" id="trainings_file" class="form-control"
                                            onchange="document.getElementById('submit_btn').disabled = false;" />
                                        <small class="form-text text-muted d-block mt-2">
                                            <i class="ti ti-info-circle"></i> {{ __('app.import_accepted_files') }}
                                        </small>
                                    </div>
                                </div>

                                <div class="row" style="margin-top: 20px;">
                                    <div class="col-lg-12 text-center">
                                        <button type="submit" class="btn btn-primary btn-lg" id="submit_btn"
                                            disabled>Import</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>

@endsection

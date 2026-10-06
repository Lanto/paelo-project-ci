@extends('layouts.app-bo')
@section('title', __('users.import_from_excel'))

@push('styles')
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

        /* Bordures visibles des champs (uniquement cette page) */
        .main-content.container-fluid .form-control,
        .main-content.container-fluid input[type="text"],
        .main-content.container-fluid input[type="number"],
        .main-content.container-fluid select {
            border: 2px solid #5b6778 !important;
            border-radius: 10px;
        }

        .main-content.container-fluid .form-control:focus,
        .main-content.container-fluid input:focus,
        .main-content.container-fluid select:focus {
            border-color: #1e40af !important;
            box-shadow: 0 0 0 2px rgba(30, 64, 175, 0.25);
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
@endpush

@section('content')
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        function checkField(el) {
            let checkbox = document.getElementById(el.name + "_exists");
            // console.log(el.name);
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
            let valid_email = false;

            let elements = document.getElementsByClassName("exists");

            Array.prototype.forEach.call(elements, function(el) {
                let field = el.id.slice(0, -7);

                if (field === "corporate_e_mail") {
                    if (document.getElementById("corporate_e_mail_exists").checked == true && document
                        .getElementById("corporate_e_mail").value !== "") {
                        valid_email = true;
                    }
                } else if (field === "personal_e_mail") {
                    if (document.getElementById("personal_e_mail_exists").checked == true && document
                        .getElementById("personal_e_mail").value !== "") {
                        valid_email = true;
                    }
                }
                if (el.checked == true) {
                    let val = document.getElementById(field);
                    if (val.value === "") {
                        valid = false;
                        // console.log(field);
                        document.getElementById(field + "_errors").innerHTML =
                            "{{ __('users.users_import_validate_empty_field') }}";
                        document.getElementById(field).className = document.getElementById(
                                field)
                            .className + " error";
                    }

                }



                if (!valid_email) {
                    // valid = false;
                    document.getElementById("corporate_e_mail_errors").innerHTML =
                        "{{ __('users.users_import_validate_email') }}";
                    document.getElementById("corporate_e_mail").className = document.getElementById(
                            "corporate_e_mail")
                        .className + " error";
                    document.getElementById("personal_e_mail_errors").innerHTML =
                        "{{ __('users.users_import_validate_email') }}";
                    document.getElementById("personal_e_mail").className = document.getElementById(
                            "personal_e_mail")
                        .className + " error";
                }
            });

            let uidInput = document.getElementById("uid");
            let uidExists = document.getElementById("uid_exists");
            if (uidExists) {
                uidExists.checked = true;
            }
            if (!uidInput || uidInput.value.trim() === "") {
                valid = false;
                document.getElementById("uid_errors").innerHTML =
                    "{{ __('users.users_import_matricule_required') }}";
                if (uidInput) {
                    uidInput.className = uidInput.className + " error";
                }
            }

            let worksheet = document.getElementById('worksheet');
            // console.log(worksheet.value === "");
            if (worksheet.value === "") {
                valid = false;
                document.getElementById("worksheet_errors").innerHTML =
                    "{{ __('users.users_import_validate_email') }}";
                worksheet.className = document.getElementById(
                        "worksheet")
                    .className + " error";
            }


            if (valid && valid_email) {
                form.submit();
            } else {
                // console.log(valid);
                // console.log(valid_email);
                swal({
                    title: "{{ __('users.users_import_error_title') }}",
                    text: "{{ __('users.users_import_error_text') }}",
                    icon: "warning",
                    button: "OK",
                });
            }


        }
    </script>




    <div class="main-content container-fluid">
        {{-- @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif --}}
        <div class="page-title text-center">
            <h3>{{ __('users.import_user') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        <form action="{{ route('users.import-handle', ['locale' => $locale]) }}" method="post"
                            enctype="multipart/form-data" id="import_form"
                            onsubmit="event.preventDefault(); validateMyForm(this);">
                            @csrf

                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-lg-12">
                                    <h1>{{ __('users.uploid_users') }}</h1>
                                    <h3>{{ __('users.select_field') }}</h3>
                                </div>
                            </div>

                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-lg-12">
                                    <p><b>{{ __('users.users_import_worksheet_name') }}</b></p>
                                    <input type="text" class="form-control" name="worksheet" id="worksheet"
                                        value="users" />
                                    <div style="font-weight:bold; color:red;" id="worksheet_errors"></div>
                                </div>
                            </div>

                            <div class="alert alert-danger"
                                style="font-weight:bold; color:red; text-align:center; font-size:1.2rem;">
                                {{ __('users.users_import_date_format') }}</div>


                            <div class="row" style="margin: 5px;">
                                <div class="col-md-12" style="border:1px solid black; border-radius:25px;">
                                    <h3 style="text-align:center">{{ __('users.users_import_check_duplicates_with') }}</h3>
                                    <div class="row">
                                        <div class="col-md-1"></div>
                                        <div class="col-md-2">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input style="float:right; margin-top:8px;" type="checkbox"
                                                        name="match_uid" checked />
                                                </div>
                                                <div class="col-md-10" style="font-size:1.2rem; text-align:left;">
                                                    <label for="match_uid">{{ __('users.id_matricule_num') }}</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input style="float:right; margin-top:8px;" type="checkbox"
                                                        name="match_fname" />
                                                </div>
                                                <div class="col-md-10" style="font-size:1.2rem; text-align:left;">
                                                    <label for="match_fname">{{ __('users.first_name') }}</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input style="float:right; margin-top:8px;" type="checkbox"
                                                        name="match_lname" />
                                                </div>
                                                <div class="col-md-10" style="font-size:1.2rem; text-align:left;">
                                                    <label for="match_lname">{{ __('users.last_name') }}</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input style="float:right; margin-top:8px;" type="checkbox"
                                                        name="match_username" />
                                                </div>
                                                <div class="col-md-10" style="font-size:1.2rem; text-align:left;">
                                                    <label for="match_username">{{ __('users.username') }}</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input style="float:right; margin-top:8px;" type="checkbox"
                                                        name="match_dateofbirth" />
                                                </div>
                                                <div class="col-md-10" style="font-size:1.2rem; text-align:left;">
                                                    <label for="match_dateofbirth">{{ __('users.date_of_birth') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- headers -->
                            <div class="row" style="margin-bottom: 5px; margin-top:25px;">
                                <div class="col-lg-2">
                                    <p class="header">{{ __('users.import_field_exists') }}</p>
                                </div>
                                <div class="col-lg-5">
                                    <p class="header">{{ __('users.import_field_label') }}</p>
                                </div>
                                <div class="col-lg-5">
                                    <p class="header">{{ __('users.import_field_name') }}</p>

                                </div>
                            </div>

                            <!-- first name -->
                            <x-import-field :required="true" field_name="fname" :disabled="true" />

                            <!-- last name -->
                            <x-import-field :required="true" field_name="lname" :disabled="true" />

                            <!-- username -->
                            <x-import-field field_name="username" />

                            <!-- id -->
                            <x-import-field :required="true" field_name="uid" />

                            <!-- personID -->
                            <x-import-field field_name="person_id" />

                            <!-- date of birth -->
                            <x-import-field field_name="dateofbirth" />

                            <!-- nas -->
                            <x-import-field field_name="nas" />

                            <!-- email -->
                            <x-import-field :required="true" field_name="corporate_e_mail" />

                            <!-- email2 -->
                            <x-import-field :required="true" field_name="personal_e_mail" />

                            <!-- sex -->
                            <x-import-field field_name="sex" notes="sex_notes" />

                            <!-- lang -->
                            <x-import-field field_name="lang" notes="language_notes" />

                            <!-- start date -->
                            <x-import-field field_name="datestart" />

                            <!-- end date -->
                            <x-import-field field_name="datestop" />

                            <!-- minority -->
                            <x-import-field field_name="minority" notes="visible_minority_notes" />

                            <!-- department -->
                            <x-import-field field_name="department_id" />

                            <!-- sub department -->
                            <x-import-field field_name="subdepartment_id" />

                            <!-- location_division -->
                            <x-import-field field_name="location_id" />

                            <!-- employer -->
                            <x-import-field field_name="employer_id" />

                            <!-- section -->
                            <x-import-field field_name="section_id" />

                            <!-- job -->
                            <x-import-field field_name="work_id" />

                            <!-- sub job -->
                            <x-import-field field_name="subjob_id" />

                            <!-- job family -->
                            <x-import-field field_name="job_family_id" />

                            <!-- team -->
                            <x-import-field field_name="team_id" />

                            <!-- employee_categories -->
                            <x-import-field field_name="employe_category_id" />

                            <!-- place of birth -->
                            <x-import-field field_name="place_of_birth_id" />

                            <!-- port of attach -->
                            <x-import-field field_name="port_attach_id" />

                            <!-- supervisor -->
                            <x-import-field field_name="supervisor" />

                            <!-- seniority date -->
                            <x-import-field field_name="seniority_date" />

                            <!-- status -->
                            <x-import-field field_name="status" notes="status_notes" />

                            <!-- job_status -->
                            <x-import-field field_name="job_status" notes="job_status_notes" />

                            <!-- phone_number -->
                            <x-import-field field_name="phone_number" />


                            {{-- File upload --}}


                            <div class="row" style="margin-top:25px;">
                                <div class="col-md-3"></div>
                                <div class="col-md-6 text-center">
                                    <h3>{{ __('users.upload') }}</h3>
                                    <input type="file"
                                        accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                                        name="users_file" id="users_file" class="form-control"
                                        onchange="document.getElementById('submit_btn').disabled = false;" />
                                    <small class="form-text text-muted d-block mt-2">
                                        <i class="ti ti-info-circle"></i> {{ __('app.import_accepted_files') }}
                                    </small>
                                </div>
                            </div>

                            <div class="row" style="margin-top: 20px;">
                                <div class="col-md-5">
                                    <input style="float:right; margin-top:5px;" type="checkbox" name="send_notifications"
                                        checked />
                                </div>
                                <div class="col-md-6" style="font-size:1.2rem;">
                                    <label for="send_notifications">{{ __('users.send_notifications') }}</label>
                                </div>
                            </div>

                            <div class="row" style="margin-top: 20px;">
                                <div class="col-lg-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-lg" id="submit_btn"
                                        disabled>{{ __('app.submit') }}</button>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const uidExists = document.getElementById('uid_exists');
            if (!uidExists) {
                return;
            }
            uidExists.checked = true;
            uidExists.addEventListener('click', function (event) {
                event.preventDefault();
                this.checked = true;
            });
        });
    </script>
@endsection

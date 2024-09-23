@extends('layouts.app-bo')
@section('title', __('users.create_users'))
@section('content')

<div class="main-content container-fluid">
    <div class="page-title text-center">
        <h3>{{ __('users.create_users') }}</h3>
    </div>

    <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
        <!-- start Input Text Bold -->
        <div class="card w-100">
            <div class="card-body">
                <div class="text-center">
                    <button type="button" id="btn-generate" class="btn btn-success" name="" value="" style="margin: 5px" onclick="generate()">{{ __("users.generate_username_password_matricule") }}</button>
                </div>
                <br />
                <section class="section">
                    <form action="{{ route('users.store', ['locale' => app()->getLocale(), 'id' => $company->id]) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-id_field required has-error">
                                    <label class="control-label" for="id_field">{{ __('users.id_matricule_num') }}</label>
                                    <input type="text" id="id_field" class="form-control input-lg" name="uid" maxlength="64" aria-required="true" aria-invalid="true" readonly=''>
                                </div>
                                <div class="form-group field-already-has-matricule">
                                    <div class="checkbox">
                                        <label for="already-has-matricule">
                                            <input type="hidden" name="Users[useAutomaticMatricule]" value="0"><input type="checkbox" id="already-has-matricule" name="Users[useAutomaticMatricule]" value="1" onchange="matriculeExists(this);" >
                                            {{ __('users.manually_matricule') }}
                                        </label>
                                        <p class="help-block help-block-error"></p>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <input type="hidden" id="company" value="DÉMO PAÉLO">
                                <input type="hidden" id="matricule" value="153">
                                <div class="form-group field-username_field required has-success">
                                    <label class="control-label" for="username_field">{{ __('users.username') }}</label>
                                    <input type="text" id="username_field" class="form-control input-lg" name="username" maxlength="64" aria-required="true" aria-invalid="false" class="@error('username') is-invalid @enderror">
                                    @error('username')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-personID_field">
                                    <label class="control-label" for="personID_field">{{ __('users.person_id') }}</label>
                                    <input type="text" id="personID_field" class="form-control input-lg" name="person_id" maxlength="64">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-fname_field has-success">
                                    <label class="control-label" for="fname_field">{{ __('users.first_name') }}</label>
                                    <input type="text" id="fname_field" class="form-control input-lg" name="fname" maxlength="60" aria-invalid="false">
                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-lname_field required has-success">
                                    <label class="control-label" for="lname_field">{{ __('users.last_name') }}</label>
                                    <input type="text" id="lname_field" class="form-control input-lg" name="lname" maxlength="60" aria-required="true" aria-invalid="false">
                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-sex">
                                    <label class="control-label" for="users-sex">{{ __('users.sex') }}</label>
                                    <select id="users-sex" class="form-control input-lg" name="sex">
                                        <option value="">Select ...</option>
                                        <option value="0">{{ __('users.male') }}</option>
                                        <option value="1">{{ __('users.female') }}</option>
                                    </select>
                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-dateofbirth_field">
                                    <label class="control-label" for="dateofbirth_field">{{ __('users.date_of_birth') }}</label>
                                    <input type="date" id="dateofbirth_field" class="form-control input-lg" name="dateofbirth">
                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-place_of_birth">
                                    <label class="control-label" for="users-place_of_birth">{{ __('users.place_of_birth') }}</label>
                                    <select id="users-place_of_birth" class="form-control input-lg" name="place_of_birth_id">
                                        <option value="">Select ...</option>
                                        @foreach($placeofbirths as $placeofbirth)
                                        <option value="{{ $placeofbirth->id }}">{{ $placeofbirth->name }}</option>
                                        @endforeach
                                    </select>
                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-nas">
                                    <label class="control-label" for="users-nas">NAP</label>
                                    <input type="text" id="users-nas" class="form-control input-lg" name="nas">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>

                        </div>


                        <div class="row">

                            <div class="col-lg-4">
                                <div class="form-group field-users-email">
                                    <label class="control-label" for="users-email">{{ __('users.corporate_e_mail') }}</label>
                                    <input type="text" id="users-email" class="form-control input-lg" name="email" maxlength="50">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-email2">
                                    <label class="control-label" for="users-email2">{{ __('users.personal_e_mail') }}</label>
                                    <input type="text" id="users-email2" class="form-control input-lg" name="email2" maxlength="50">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-minority">
                                    <label class="control-label" for="users-minority">{{ __('users.visible_minority') }}</label>
                                    <select id="users-minority" class="form-control input-lg" name="minority">
                                        <option value="">Select ...</option>
                                        <option value="0">{{ __('users.no') }}</option>
                                        <option value="1">{{ __('users.yes') }}</option>
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-users-lang">
                                    <label class="control-label" for="users-lang">{{ __('users.language') }}</label>
                                    <select id="users-lang" class="form-control input-lg" name="lang">
                                        @foreach($langues as $langue)

                                        <option value="{{ $langue->id }}">{{ $langue->name }}</option>

                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-datestart">
                                    <label class="control-label" for="users-datestart">{{ __('users.start_date') }}</label>
                                    <input type="date" id="users-datestart" class="form-control input-lg" name="datestart">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-datestop">
                                    <label class="control-label" for="users-datestop">{{ __('users.stop_date') }}</label>
                                    <input type="date" id="users-datestop" class="form-control input-lg" name="datestop">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-users-port_attach_id">
                                    <label class="control-label" for="users-port_attach_id">{{ __('users.portofregistry') }}</label>
                                    <select id="users-port_attach_id" class="form-control input-lg" name="port_attach_id">
                                        <option value="">Select ...</option>
                                        @foreach ($portofregistrys as $portofregistry)
                                        <option value="{{ $portofregistry->id }}">{{ $portofregistry->port_name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-adress">
                                    <label class="control-label" for="users-adress">{{ __('users.adress') }}</label>
                                    <input type="text" id="users-adress" class="form-control input-lg" name="adress" maxlength="255">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-txtPhoneNo">
                                    <label class="control-label" for="txtPhoneNo">{{ __('users.phone_number') }}</label>
                                    <input type="text" id="txtPhoneNo" class="form-control input-lg" name="phone_number" maxlength="12">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-users-emergencycontact">
                                    <label class="control-label" for="users-emergencycontact">{{ __('users.emergency_contact') }}</label>
                                    <input type="text" id="users-emergencycontact" class="form-control" name="emergency_contact" maxlength="255">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-txtPhoneNoEmer">
                                    <label class="control-label" for="txtPhoneNoEmer">{{ __('users.emergency_phone_number') }}</label>
                                    <input type="text" id="txtPhoneNoEmer" class="form-control" name="emergency_phone_number" maxlength="12">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>

                        </div>

                        <br>
                        <hr>
                        <br>
                        <div class="row">

                            <div class="col-lg-4">
                                <div class="form-group field-users-department">
                                    <label class="control-label" for="users-department">{{ __('users.department') }}</label>
                                    <select id="users-department" class="form-control input-lg" name="department_id">
                                        <option value="">Select ...</option>
                                        @foreach ($departments as $department)
                                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-subdepartment">
                                    <label class="control-label" for="users-subdepartment">{{ __('users.sub_department') }}</label>
                                    <select id="users-subdepartment" class="form-control input-lg" name="subdepartment_id">
                                        <option value="">Select ...</option>
                                        @foreach ($subdepartments as $subdepartment)
                                        <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-location">
                                    <label class="control-label" for="users-location">{{ __('users.location_division') }}</label>
                                    <select id="users-location" class="form-control input-lg" name="location_id">
                                        <option value="">Select ...</option>
                                        @foreach ($locations as $location)
                                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-users-job_status">
                                    <label class="control-label" for="users-job_status">{{ __('users.job_status') }}</label>
                                    <select id="users-job_status" class="form-control input-lg" name="job_status">
                                        <option value="">Select ...</option>
                                        <option value="1">{{ __('users.permanent') }}</option>
                                        <option value="2">{{ __('users.permanent_part_time') }}</option>
                                        <option value="3">{{ __('users.temporary_full_time') }}</option>
                                        <option value="4">{{ __('users.temporary_part_time') }}</option>
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-employer">
                                    <label class="control-label" for="users-employer">{{ __('users.employer') }}</label>
                                    <select id="users-employer" class="form-control input-lg" name="employer_id" oninvalid="this.setCustomValidity(&quot;An employer/contractor must be selected for a Contractor Responsible User&quot;)" oninput="this.setCustomValidity(&quot;&quot;)">
                                        <option value="">Select ...</option>
                                        @foreach ($employers as $employer)
                                        <option value="{{ $employer->id }}">{{ $employer->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-sectionid">
                                    <label class="control-label" for="users-sectionid">Section</label>
                                    <select id="users-sectionid" class="form-control input-lg" name="section_id">
                                        <option value="">Select ...</option>
                                        @foreach ($sections as $section)
                                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-users-teamid">
                                    <label class="control-label" for="users-teamid">{{ __('users.team') }}</label>
                                    <select id="users-teamid" class="form-control input-lg" name="team_id">
                                        <option value="">Select ...</option>
                                        @foreach ($teams as $team)
                                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-employecategoryid">
                                    <label class="control-label" for="users-employecategoryid">{{ __('users.employee_categories') }}</label>
                                    <select id="users-employecategoryid" class="form-control input-lg" name="employe_category_id">
                                        <option value="">Select ...</option>
                                        @foreach ($employeeCategories as $emploayerc)
                                        <option value="{{ $emploayerc->id }}">{{ $emploayerc->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-jobid">
                                    <label class="control-label" for="users-jobid">{{ __('users.job') }}</label>
                                    <select id="users-jobid" class="form-control input-lg" name="work_id">
                                        <option value="">Select ...</option>
                                        @foreach ($jobs as $job)
                                        <option value="{{ $job->id }}">{{ $job->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-users-status required">
                                    <label class="control-label" for="users-status">{{ __('users.status') }}</label>
                                    <select id="users-status" class="form-control input-lg" name="status" aria-required="true">
                                        <option value="">Select ...</option>
                                        <option value="-1">{{ __('users.temporary') }}</option>
                                        <option value="0">{{ __('users.inactive') }}</option>
                                        <option value="1" selected="selected">{{ __('users.active') }}</option>
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="col-lg-4">

                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-companyid">
                                    <label class="control-label" for="users-companyid">{{ __('users.company') }}</label>
                                    <select id="users-companyid" class="form-control input-lg" name="company_id">
                                        <option value="">Select ...</option>
                                        @foreach ($companies as $compani)
                                        <option value="{{ $compani->id }}">{{ $compani->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                                <div class="form-group field-users-companyid">

                                    <input type="hidden" id="users-companyid" class="form-control" name="company_id" value="19">

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-users-password required has-success">
                                    <label class="control-label" for="users-password">{{ __('users.password') }}</label>
                                    <input type="password" id="users-password" class="form-control input-lg" name="password" maxlength="64" autocomplete="new-password" aria-required="true" aria-invalid="false">

                                    <p class="help-block help-block-error"></p>
                                </div> <input type="checkbox" id="reveal-password" name="reveal-password" value="1" style="margin-right: 10px; margin-left: 10px; margin-top: 0px; left: 100px;"><label for="reveal-password">{{ __('users.show_password') }}</label>
                            </div>
                            <div class="col-lg-4">
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-authassignment-item_name required">
                                    <label class="control-label" for="authassignment-item_name">Role</label>
                                    <select id="authassignment-item_name" class="form-control input-lg" name="ref" onchange="test();" aria-required="true">
                                        <option value="">Select ...</option>
                                        @foreach ($rols as $rol)
                                        <option value="{{ $rol->id }}">{{ $rol->name }}</option>
                                        @endforeach
                                    </select>

                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">

                            </div>
                            <div class="col-lg-4">

                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-islockoutresp has-success">
                                    <div class="checkbox">
                                        <label class="checkbox-label" for="users-islockoutresp">
                                            <input type="hidden" name="is_lockout_resp" value="0"><input type="checkbox" id="users-islockoutresp" name="isLockoutResp" value="1" aria-invalid="false">
                                            {{ __('users.is_responsible_lockout') }}
                                        </label>
                                        <p class="help-block help-block-error"></p>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group field-users-isadminreq has-success">
                                    <div class="checkbox">
                                        <label class="checkbox-label" for="users-isadminreq">
                                            <input type="hidden" name="is_adminreq" value="0"><input type="checkbox" id="users-isadminreq" name="isAdminreq" value="1" aria-invalid="false">
                                            {{ __('users.requisition_s_adminnistrator') }}
                                        </label>
                                        <p class="help-block help-block-error"></p>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">


                            </div>
                            <div class="col-lg-4">
                                <div class="form-group field-users-isprocedureresp has-success">
                                    <div class="checkbox">
                                        <label class="checkbox-label" for="users-isprocedureresp">
                                            <input type="hidden" name="is_procedure_resp" value="0"><input type="checkbox" id="users-isprocedureresp" name="isProcedureResp" value="1" aria-invalid="false">
                                            {{ __('users.is_responsible_procedure') }}
                                        </label>
                                        <p class="help-block help-block-error"></p>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-4">

                            </div>
                            <div class="col-lg-4">

                            </div>
                            <div class="col-lg-4">

                            </div>
                        </div>


                        <div class="row">
                            <div class="col-lg-4">

                            </div>
                        </div>

                        <div class="row" style="display: flex; align-items: center; justify-content: center;">
                        </div>

                        <div class="row">
                            <div class="form-group" style="display: flex; align-items: center; justify-content: center;">
                                <a href="{{ route('users.index', [$locale, $is_temporary]) }}" class="btn btn-info">
                                    <span class="glyphicon glyphicon-circle-arrow-left"></span>  {{ __('users.back') }}
                                </a>
                                &nbsp;
                                <button type="submit" class="btn btn-success"> {{ __('users.save') }}</button>
                            </div>
                        </div>


            </div>
            </form>
            </section>
        </div>
    </div>
</div>
</div>
<script>
    function generate() {
        var fname = document.getElementById('fname_field').value.trim();
        var lname = document.getElementById('lname_field').value.trim();
        if (fname && lname) {
            var username = (fname + '' + lname).toLowerCase();
            document.getElementById('username_field').value = username;

            // Vous pouvez également générer d'autres champs ici si nécessaire
            // Par exemple, pour générer un matricule ou un mot de passe
            // var matricule = ...;
            // document.getElementById('matricule_field').value = matricule;
        } else {
            alert('Veuillez remplir les champs Prénom et Nom.');
        }
    }

    // Fonction pour activer/désactiver le mode lecture seule du champ ID
    function matriculeExists(checkbox) {
        var idField = document.getElementById('id_field');
        if (checkbox.checked) {
            idField.removeAttribute('readonly');
        } else {
            idField.setAttribute('readonly', 'readonly');
        }
    }
</script>
@endsection
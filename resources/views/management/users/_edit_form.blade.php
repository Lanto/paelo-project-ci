<div class="col-md-12 col-lg-12 d-flex align-items-stretch">
    <!-- start Input Text Bold -->
    <div class="card w-100">
        <div class="card-body">
            <div class="text-center">
                <button type="button" id="btn-generate" class="btn btn-success" name="" value="" style="margin: 5px" onclick="generate()">{{ __("users.generate_username_password_matricule") }}</button>
            </div>
            <br />
            <section class="section">
                <form action="{{ route('users.update', [$locale, 'id' => $user->id]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-id_field required has-error">
                                <label class="control-label" for="id_field">{{ __('users.id_matricule_num') }}</label>
                                <input type="text" id="id_field" class="form-control input-lg @error('uid') is-invalid @enderror" name="uid" maxlength="64" aria-required="true" aria-invalid="true" readonly='' value="{{ old('uid', $user->uid) }}">
                                @error('uid')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group field-already-has-matricule">
                                <div class="checkbox">
                                    <label for="already-has-matricule">
                                        <input type="hidden" name="Users[useAutomaticMatricule]" value="0"><input type="checkbox" id="already-has-matricule" name="Users[useAutomaticMatricule]" value="1" onchange="matriculeExists(this);" {{ old('Users.useAutomaticMatricule', $user->useAutomaticMatricule) == 1 ? 'checked' : '' }}>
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
                                <input type="text" id="username_field" class="form-control input-lg @error('username') is-invalid @enderror" name="username" maxlength="64" aria-required="true" aria-invalid="false" value="{{ old('username', $user->username) }}" required>
                                @error('username')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-personID_field">
                                <label class="control-label" for="personID_field">{{ __('users.person_id') }}</label>
                                <input type="text" id="personID_field" class="form-control input-lg @error('person_id') is-invalid @enderror" name="person_id" maxlength="64" value="{{ old('person_id', $user->person_id) }}">
                                @error('person_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-fname_field has-success">
                                <label class="control-label" for="fname_field">{{ __('users.first_name') }}</label>
                                <input type="text" id="fname_field" class="form-control input-lg @error('fname') is-invalid @enderror" name="fname" maxlength="60" aria-invalid="false" value="{{ old('fname', $user->fname) }}">
                                @error('fname')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-lname_field required has-success">
                                <label class="control-label" for="lname_field">{{ __('users.last_name') }}</label>
                                <input type="text" id="lname_field" class="form-control input-lg @error('lname') is-invalid @enderror" name="lname" maxlength="60" aria-required="true" aria-invalid="false" value="{{ old('lname', $user->lname) }}">
                                @error('lname')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-sex">
                                <label class="control-label" for="users-sex">{{ __('users.sex') }}</label>
                                <select id="users-sex" class="form-control input-lg @error('sex') is-invalid @enderror" name="sex">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    <option value="0" {{ old('sex', $user->sex) == '0' ? 'selected' : '' }}>{{ __('users.male') }}</option>
                                    <option value="1" {{ old('sex', $user->sex) == '1' ? 'selected' : '' }}>{{ __('users.female') }}</option>
                                    <option value="-1" {{ old('sex', $user->sex) == '-1' ? 'selected' : '' }}>{{ __('app.other') }}</option>
                                </select>
                                @error('sex')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-dateofbirth_field">
                                <label class="control-label" for="dateofbirth_field">{{ __('users.date_of_birth') }}</label>
                                <input type="date" id="dateofbirth_field" class="form-control input-lg @error('dateofbirth') is-invalid @enderror" name="dateofbirth" value="{{ old('dateofbirth', $user->dateofbirth) }}">
                                @error('dateofbirth')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-place_of_birth">
                                <label class="control-label" for="users-place_of_birth">{{ __('users.place_of_birth') }}</label>
                                <select id="users-place_of_birth" class="form-control input-lg @error('place_of_birth_id') is-invalid @enderror" name="place_of_birth_id">
                                    <option value="">Select ...</option>
                                    @foreach($placeofbirths as $placeofbirth)
                                    <option value="{{ $placeofbirth->id }}" {{ old('place_of_birth_id', $user->place_of_birth_id) == $placeofbirth->id ? 'selected' : '' }}>{{ $placeofbirth->name }}</option>
                                    @endforeach
                                </select>
                                @error('place_of_birth_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-nas">
                                <label class="control-label" for="users-nas">NAP</label>
                                <input type="text" id="users-nas" class="form-control input-lg @error('nas') is-invalid @enderror" name="nas" value="{{ old('nas', $user->nas) }}">
                                @error('nas')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-users-email">
                                <label class="control-label" for="users-email">{{ __('users.corporate_e_mail') }}</label>
                                <input type="text" id="users-email" class="form-control input-lg @error('email') is-invalid @enderror" name="email" maxlength="50" value="{{ old('email', $user->email) }}">
                                @error('email')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-email2">
                                <label class="control-label" for="users-email2">{{ __('users.personal_e_mail') }}</label>
                                <input 
                                    type="text" 
                                    id="users-email2" 
                                    class="form-control input-lg @error('email2') is-invalid @enderror" 
                                    name="email2" 
                                    maxlength="50" 
                                    value="{{ old('email2', $user->email2) }}"
                                    @if($user->company_id == 66)
                                        readonly
                                    @endif
                                >
                                @error('email2')
                                    <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-minority">
                                <label class="control-label" for="users-minority">{{ __('users.visible_minority') }}</label>
                                <select id="users-minority" class="form-control input-lg @error('minority') is-invalid @enderror" name="minority">
                                    <option value="">Select ...</option>
                                    <option value="0" {{ old('minority', $user->minority) == '0' ? 'selected' : '' }}>{{ __('users.no') }}</option>
                                    <option value="1" {{ old('minority', $user->minority) == '1' ? 'selected' : '' }}>{{ __('users.yes') }}</option>
                                </select>
                                @error('minority')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-users-lang">
                                <label class="control-label" for="users-lang">{{ __('users.language') }}</label>
                                <select id="users-lang" class="form-control input-lg @error('lang') is-invalid @enderror" name="lang">
                                    @foreach($langues as $langue)
                                    <option value="{{ $langue->id }}" {{ old('lang', $user->lang) == $langue->id ? 'selected' : '' }}>{{ $langue->name }}</option>
                                    @endforeach
                                </select>
                                @error('lang')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-datestart">
                                <label class="control-label" for="users-datestart">{{ __('users.start_date') }}</label>
                                <input type="date" id="users-datestart" class="form-control input-lg @error('datestart') is-invalid @enderror" name="datestart" value="{{ old('datestart', $user->datestart) }}">
                                @error('datestart')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-datestop">
                                <label class="control-label" for="users-datestop">{{ __('users.stop_date') }}</label>
                                <input type="date" id="users-datestop" class="form-control input-lg @error('datestop') is-invalid @enderror" name="datestop" value="{{ old('datestop', $user->datestop) }}">
                                @error('datestop')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-users-department">
                                <label class="control-label" for="users-department">{{ __('users.department') }}</label>
                                <select id="users-department" class="form-control input-lg @error('department_id') is-invalid @enderror" name="department_id">
                                    <option value="">Select ...</option>
                                    @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-subdepartment">
                                <label class="control-label" for="users-subdepartment">{{ __('users.sub_department') }}</label>
                                <select id="users-subdepartment" class="form-control input-lg @error('subdepartment_id') is-invalid @enderror" name="subdepartment_id">
                                    <option value="">Select ...</option>
                                    @foreach ($subdepartments as $subdepartment)
                                    <option value="{{ $subdepartment->id }}" {{ old('subdepartment_id', $user->subdepartment_id) == $subdepartment->id ? 'selected' : '' }}>{{ $subdepartment->name }}</option>
                                    @endforeach
                                </select>
                                @error('subdepartment_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-location">
                                <label class="control-label" for="users-location">{{ __('users.location_division') }}</label>
                                <select id="users-location" class="form-control input-lg @error('location_id') is-invalid @enderror" name="location_id">
                                    <option value="">Select ...</option>
                                    @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" {{ old('location_id', $user->location_id) == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-users-job_status">
                                <label class="control-label" for="users-job_status">{{ __('users.job_status') }}</label>
                                <select id="users-job_status" class="form-control input-lg @error('job_status') is-invalid @enderror" name="job_status">
                                    <option value="">Select ...</option>
                                    @foreach ($job_status as $status)
                                    <option value="{{ $status->id }}"
                                        {{ (old('job_status', $user->job_status ?? '') == $status->id) ? 'selected' : '' }}>
                                        {{ $status->company_id == 1 ? __($status->name) : $status->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('job_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group field-users-sectionid">
                                <label class="control-label" for="users-sectionid">Section</label>
                                <select id="users-sectionid" class="form-control input-lg @error('section_id') is-invalid @enderror" name="section_id">
                                    <option value="">Select ...</option>
                                    @foreach ($sections as $section)
                                    <option value="{{ $section->id }}" {{ old('section_id', $user->section_id) == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                    @endforeach
                                </select>
                                @error('section_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group field-users-teamid">
                                <label class="control-label" for="users-teamid">{{ __('users.team') }}</label>
                                <select id="users-teamid" class="form-control input-lg @error('team_id') is-invalid @enderror" name="team_id">
                                    <option value="">Select ...</option>
                                    @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ old('team_id', $user->team_id) == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                                    @endforeach
                                </select>
                                @error('team_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-users-status required">
                                <label class="control-label" for="users-status">{{ __('users.status') }}</label>
                                <select id="users-status" class="form-control input-lg @error('status') is-invalid @enderror" name="status" aria-required="true">
                                    <option value="">Select ...</option>
                                    <option value="-1" {{ old('status', $user->status) == '-1' ? 'selected' : '' }}>{{ __('users.temporary') }}</option>
                                    <option value="0" {{ old('status', $user->status) == '0' ? 'selected' : '' }}>{{ __('users.inactive') }}</option>
                                    <option value="1" {{ old('status', in_array($user->status, [1, 2, 3]) ? 1 : $user->status) == '1' ? 'selected' : '' }}>{{ __('users.active') }}</option>
                                </select>
                                @error('status')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-authassignment-item_name required">
                                <label class="control-label" for="authassignment-item_name">Role</label>
                                <select id="authassignment-item_name" class="form-control input-lg @error('role_id') is-invalid @enderror" name="role_id" onchange="test();" aria-required="true" required>
                                    <option value="">Select ...</option>
                                    @foreach ($rols as $rol)
                                    <option value="{{ $rol->id }}" {{ old('role_id', $user->role_id) == $rol->id ? 'selected' : '' }}>{{ $rol->name }}</option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-companyid">
                                <label class="control-label" for="users-companyid">{{ __('users.company') }}</label>
                                <select id="users-company" class="form-control input-lg @error('company_id') is-invalid @enderror" name="company_id" onchange="test();" aria-required="true" disabled>
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                </select>
                                <input type="hidden" id="users-companyid" class="form-control" name="company_id" value="{{ $company->id }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group field-users-password required has-success" style="display:none;">
                                <label class="control-label" for="users-password">{{ __('users.password') }}</label>
                                <input type="hidden" id="users-password" class="form-control input-lg @error('password') is-invalid @enderror" name="password" maxlength="64" autocomplete="new-password" aria-required="true" aria-invalid="false" value="{{ old('password', $user->password_plain) }}">
                                @error('password')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                        </div>
                        <div class="col-lg-4 mt-4">
                            <div class="form-group field-users-isadminreq has-success">
                                <div class="checkbox">
                                    <label class="checkbox-label" for="users-isadminreq">
                                        <input type="hidden" name="is_adminreq" value="0"><input type="checkbox" id="users-isadminreq" name="isAdminreq" value="1" aria-invalid="false" {{ old('isAdminreq', $user->is_adminreq) == 1 ? 'checked' : '' }}>
                                        {{ __('users.requisition_s_adminnistrator') }}
                                    </label>
                                </div>
                            </div>
                            <div class="form-group field-users-islockoutresp has-success">
                                <div class="checkbox">
                                    <label class="checkbox-label" for="users-islockoutresp">
                                        <input type="hidden" name="is_lockout_resp" value="0"><input type="checkbox" id="users-islockoutresp" name="isLockoutResp" value="1" aria-invalid="false" {{ old('isLockoutResp', $user->is_lockout_resp) == 1 ? 'checked' : '' }}>
                                        {{ __('users.is_responsible_lockout') }}
                                    </label>
                                </div>
                            </div>
                            <div class="form-group field-users-isprocedureresp has-success">
                                <div class="checkbox">
                                    <label class="checkbox-label" for="users-isprocedureresp">
                                        <input type="hidden" name="is_procedure_resp" value="0"><input type="checkbox" id="users-isprocedureresp" name="isProcedureResp" value="1" aria-invalid="false" {{ old('isProcedureResp', $user->is_procedure_resp) == 1 ? 'checked' : '' }}>
                                        {{ __('users.is_responsible_procedure') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group mb-4" style="display: flex; align-items: center; justify-content: center;">
                            <a href="{{ route('users.index', [$locale, $is_temporary]) }}" class="btn btn-info">
                                <span class="glyphicon glyphicon-circle-arrow-left"></span> {{ __('users.back') }}
                            </a>
                            &nbsp;
                            <button type="submit" class="btn btn-success"> {{ __('app.save') }}</button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
<script>
document.getElementById('show-password').addEventListener('change', function() {
    const pwdInput = document.getElementById('users-password');
    pwdInput.type = this.checked ? 'text' : 'password';
});
</script>
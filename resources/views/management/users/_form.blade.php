@php
use Illuminate\Support\Facades\DB;
@endphp

<div class="col-md-12 col-lg-12 d-flex align-items-stretch">
    <!-- start Input Text Bold -->
    <div class="card w-100">
        <div class="card-body">
            <section class="section">
                @php
                    $contractorRoleId = \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID;
                    $selectedRoleId = session()->hasOldInput('role_id')
                        ? old('role_id')
                        : null;
                    if ($selectedRoleId === null) {
                        if ($isEdit) {
                            $selectedRoleId = \App\Models\UsersRoles::where('user_id', $user->id)->value('role_id')
                                ?? optional($user->role_user)->role_id
                                ?? $user->role_id
                                ?? null;
                        } else {
                            $selectedRoleId = 4;
                        }
                    }
                    $selectedEmployerId = session()->hasOldInput('employer_id')
                        ? old('employer_id')
                        : ($isEdit ? $user->employer_id : '');
                    $isContractorRoleSelected = (string) $selectedRoleId === (string) $contractorRoleId;
                @endphp
                <form id="user-profile-form" action="{{ $isEdit ? route('users.update', [$locale, 'id' => $user->id]) : route('users.store', [$locale, 'id' => $company->id]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @if($isEdit)
                    @method('PUT')
                    @endif
                    <input type="hidden" name="company_id" value="{{ $company->id }}">
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <div class="form-group field-fname_field has-success">
                                <label class="control-label" for="fname_field">{{ __('users.first_name') }}</label>
                                <input type="text" id="fname_field" class="form-control input-lg @error('fname') is-invalid @enderror" name="fname" maxlength="60" aria-invalid="false" value="{{ old('fname', $isEdit ? $user->fname : '') }}" {{ $isEdit ? 'readonly' : '' }}>
                                @error('fname')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group field-lname_field required has-success">
                                <label class="control-label" for="lname_field">{{ __('users.last_name') }}</label>
                                <input type="text" id="lname_field" class="form-control input-lg @error('lname') is-invalid @enderror" name="lname" maxlength="60" aria-required="true" aria-invalid="false" value="{{ old('lname', $isEdit ? $user->lname : '') }}" {{ $isEdit ? 'readonly' : '' }}>
                                @error('lname')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <button type="button" id="btn-generate" class="btn btn-success" name="" value="" style="margin: 5px" onclick="generate()">{{ __("users.generate_username_password_matricule") }}</button>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-id_field required has-error">
                                <label class="control-label" for="id_field">{{ __('users.id_matricule_num') }}</label>
                                <input type="text" id="id_field" class="form-control input-lg @error('uid') is-invalid @enderror" name="uid" maxlength="64" aria-required="true" aria-invalid="true" readonly='' value="{{ old('uid', $isEdit ? $user->uid : '') }}">
                                @error('uid')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group field-already-has-matricule">
                                <div class="checkbox">
                                    <label for="already-has-matricule">
                                        <input type="hidden" name="Users[useAutomaticMatricule]" value="0"><input type="checkbox" id="already-has-matricule" name="Users[useAutomaticMatricule]" value="1" onchange="matriculeExists(this);" {{ old('Users.useAutomaticMatricule', $isEdit ? $user->useAutomaticMatricule : '') == 1 ? 'checked' : '' }}>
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
                                <input type="text" id="username_field" class="form-control input-lg @error('username') is-invalid @enderror" name="username" maxlength="64" aria-required="true" aria-invalid="false" value="{{ old('username', $isEdit ? $user->username : '') }}" {{ $isEdit ? 'readonly' : '' }} required>
                                @error('username')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-password required has-success">
                                <label class="control-label" for="users-password">{{ __('users.password') }}</label>
                                @php
                                // Si en mode édition, essayer de récupérer le mot de passe directement de la DB au cas où
                                $password_value = '';
                                $password_source = 'Non disponible';

                                if ($isEdit && isset($user->id)) {
                                // Essayer d'abord la propriété de l'objet
                                if ($user->password_plain) {
                                $password_value = $user->password_plain;
                                $password_source = "De l'objet user (password_plain)";
                                }

                                // Si toujours vide, récupérer directement de la DB
                                if (empty($password_value)) {
                                $pwd = DB::table('users')->where('id', $user->id)->value('password_plain');
                                if ($pwd) {
                                $password_value = $pwd;
                                $password_source = "De la DB (requête directe)";
                                }
                                }

                                // Information de débogage
                                echo "<!-- DEBUG: User ID: " . $user->id . " -->";
                                echo "<!-- DEBUG: password_plain source: " . $password_source . " -->";
                                if ($password_value) {
                                echo "<!-- DEBUG: password_plain valeur: Disponible (" . strlen($password_value) . " caractères) -->";
                                } else {
                                echo "<!-- DEBUG: password_plain valeur: Non disponible -->";
                                }
                                }
                                @endphp

                                <!-- Information visible uniquement pour l'administrateur -->
                                @if($isEdit && empty($password_value))
                                <div class="alert alert-warning">
                                    <strong>Attention:</strong> Le mot de passe en texte clair n'est pas disponible pour cet utilisateur.
                                </div>
                                @endif

                                <!-- Champ de mot de passe -->
                                <input type="password" id="users-password"
                                    class="form-control input-lg @error('password') is-invalid @enderror"
                                    name="password" maxlength="64" autocomplete="new-password"
                                    aria-required="true" aria-invalid="false"
                                    value="{{ $password_value }}" {{ $isEdit ? 'readonly' : '' }}>

                                @error('password')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror

                                <div class="mt-2">
                                    <input type="checkbox" id="reveal-password">
                                    <label for="reveal-password">{{ __('users.show_password') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-users-email">
                                <label class="control-label" for="users-email">{{ __('users.corporate_e_mail') }}</label>
                                <input type="text" id="users-email" class="form-control input-lg @error('email') is-invalid @enderror" name="email" maxlength="50" value="{{ old('email', $isEdit ? $user->email : '') }}">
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
                                    value="{{ old('email2', $isEdit ? $user->email2 : '') }}"
                                    @if(isset($company_id) && $company_id == 66)
                                        readonly
                                        {{-- ou disabled si tu ne veux pas l’envoyer --}}
                                    @endif
                                >
                                @error('email2')
                                    <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-nas">
                                <label class="control-label" for="users-nas">NAP</label>
                                <input type="text" id="users-nas" class="form-control input-lg @error('nas') is-invalid @enderror" name="nas" value="{{ old('nas', $isEdit ? $user->nas : '') }}">
                                @error('nas')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-users-lang">
                                <label class="control-label" for="users-lang">{{ __('users.language') }}</label>
                                <select id="users-lang" class="form-control input-lg @error('lang') is-invalid @enderror" name="lang">
                                    @foreach($langues as $langue)
                                    <option value="{{ $langue->code }}" {{ old('lang', $isEdit ? ($user->LangCode ?? '') : '') == $langue->code ? 'selected' : '' }}>{{ $langue->name }}</option>
                                    @endforeach
                                </select>
                                @error('lang')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-txtPhoneNo">
                                <label class="control-label" for="txtPhoneNo">{{ __('users.phone_number') }}</label>
                                <input type="text" id="txtPhoneNo" class="form-control input-lg @error('phone_number') is-invalid @enderror" name="phone_number" maxlength="12" value="{{ old('phone_number', $isEdit ? $user->phone_number : '') }}">
                                @error('phone_number')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-adress">
                                <label class="control-label" for="users-adress">{{ __('users.adress') }}</label>
                                <input type="text" id="users-adress" class="form-control input-lg @error('adress') is-invalid @enderror" name="adress" maxlength="255" value="{{ old('adress', $isEdit ? $user->adress : '') }}">
                                @error('adress')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-seniority_date_field">
                                <label class="control-label" for="seniority_date_field">{{ __('users.seniority_date') }}</label>
                                <input type="date" id="seniority_date_field" class="form-control input-lg @error('seniority_date') is-invalid @enderror" name="seniority_date" value="{{ old('seniority_date', $isEdit ? $user->seniority_date : '') }}">
                                @error('seniority_date')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-datestart">
                                <label class="control-label" for="users-datestart">{{ __('users.start_date') }}</label>
                                <input type="date" id="users-datestart" class="form-control input-lg @error('datestart') is-invalid @enderror" name="datestart" value="{{ old('datestart', $isEdit ? $user->datestart : '') }}">
                                @error('datestart')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-datestop">
                                <label class="control-label" for="users-datestop">{{ __('users.stop_date') }}</label>
                                <input type="date" id="users-datestop" class="form-control input-lg @error('datestop') is-invalid @enderror" name="datestop" value="{{ old('datestop', $isEdit ? $user->datestop : '') }}">
                                @error('datestop')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-dateofbirth_field">
                                <label class="control-label" for="dateofbirth_field">{{ __('users.date_of_birth') }}</label>
                                <input type="date" id="dateofbirth_field" class="form-control input-lg @error('dateofbirth') is-invalid @enderror" name="dateofbirth" value="{{ old('dateofbirth', $isEdit ? $user->dateofbirth : '') }}">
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
                                    <option value="{{ $placeofbirth->id }}" {{ old('place_of_birth_id', $isEdit ? $user->place_of_birth_id : '') == $placeofbirth->id ? 'selected' : '' }}>{{ $placeofbirth->name }}</option>
                                    @endforeach
                                </select>
                                @error('place_of_birth_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-sex">
                                <label class="control-label" for="users-sex">{{ __('users.sex') }}</label>
                                <select id="users-sex" class="form-control input-lg @error('sex') is-invalid @enderror" name="sex">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    <option value="0" {{ old('sex', $isEdit ? $user->sex : '') == '0' ? 'selected' : '' }}>{{ __('users.male') }}</option>
                                    <option value="1" {{ old('sex', $isEdit ? $user->sex : '') == '1' ? 'selected' : '' }}>{{ __('users.female') }}</option>
                                    <option value="-1" {{ old('sex', $isEdit ? $user->sex : '') == '-1' ? 'selected' : '' }}>{{ __('app.other') }}</option>
                                </select>
                                @error('sex')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-users-minority">
                                <label class="control-label" for="users-minority">{{ __('users.visible_minority') }}</label>
                                <select id="users-minority" class="form-control input-lg @error('minority') is-invalid @enderror" name="minority">
                                    <option value="">Select ...</option>
                                    <option value="0" {{ old('minority', $isEdit ? $user->minority : '') == '0' ? 'selected' : '' }}>{{ __('users.no') }}</option>
                                    <option value="1" {{ old('minority', $isEdit ? $user->minority : '') == '1' ? 'selected' : '' }}>{{ __('users.yes') }}</option>
                                </select>
                                @error('minority')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-emergencycontact">
                                <label class="control-label" for="users-emergencycontact">{{ __('users.emergency_contact') }}</label>
                                <input type="text" id="users-emergencycontact" class="form-control @error('emergency_contact') is-invalid @enderror" name="emergency_contact" maxlength="255" value="{{ old('emergency_contact', $isEdit ? $user->emergency_contact : '') }}">
                                @error('emergency_contact')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-txtPhoneNoEmer">
                                <label class="control-label" for="txtPhoneNoEmer">{{ __('users.emergency_phone_number') }}</label>
                                <input type="text" id="txtPhoneNoEmer" class="form-control @error('emergency_phone_number') is-invalid @enderror" name="emergency_phone_number" maxlength="12" value="{{ old('emergency_phone_number', $isEdit ? $user->emergency_phone_number : '') }}">
                                @error('emergency_phone_number')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-users-port_attach_id">
                                <label class="control-label" for="users-port_attach_id">{{ __('users.portofregistry') }}</label>
                                <select id="users-port_attach_id" class="form-control input-lg @error('port_attach_id') is-invalid @enderror" name="port_attach_id">
                                    <option value="">Select ...</option>
                                    @foreach ($portofregistrys as $portofregistry)
                                    <option value="{{ $portofregistry->id }}" {{ old('port_attach_id', $isEdit ? $user->port_attach_id : '') == $portofregistry->id ? 'selected' : '' }}>{{ $portofregistry->port_name }}</option>
                                    @endforeach
                                </select>
                                @error('port_attach_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-users-department">
                                <label class="control-label" for="users-department">{{ __('users.department') }}</label>
                                <select id="users-department" class="form-control input-lg @error('department_id') is-invalid @enderror" name="department_id">
                                    <option value="">Select ...</option>
                                    @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('department_id', $isEdit ? $user->department_id : '') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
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
                                    <option value="{{ $subdepartment->id }}" {{ old('subdepartment_id', $isEdit ? $user->subdepartment_id : '') == $subdepartment->id ? 'selected' : '' }}>{{ $subdepartment->name }}</option>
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
                                    <option value="{{ $location->id }}" {{ old('location_id', $isEdit ? $user->location_id : '') == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-users-job_status">
                                <label class="control-label" for="users-job_status">{{ __('users.job_status') }}</label>
                                <select id="users-job_status" class="form-control input-lg @error('job_status') is-invalid @enderror" name="job_status">
                                    <option value="">Select ...</option>
                                    @foreach ($job_status as $status)
                                    <option value="{{ $status->id }}"
                                        {{ old('job_status_id', isset($user) ? $user->job_status_id : '') == $status->id ? 'selected' : '' }}>
                                        {{ $status->company_id == 1 ? __($status->name) : $status->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('job_status')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-employer {{ $isContractorRoleSelected ? 'required' : '' }}">
                                <label class="control-label" for="users-employer">{{ __('users.employer') }}@if($isContractorRoleSelected) <span class="text-danger">*</span>@endif</label>
                                <select id="users-employer" class="form-control input-lg @error('employer_id') is-invalid @enderror" name="employer_id" data-contractor-role-id="{{ $contractorRoleId }}" data-required-message="{{ __('users.employer_required_for_contractor_responsible') }}" onchange="toggleEmployerRequiredForContractorRole();" @if($isContractorRoleSelected) required @endif>
                                    <option value="" @selected((string) ($selectedEmployerId ?? '') === '')>{{ __('users.select') }}</option>
                                    @foreach ($employers as $employer)
                                    @php
                                        $employerHasLabel = trim((string) ($employer->name ?? '')) !== '';
                                        $employerIsSelected = (string) $selectedEmployerId === (string) $employer->id;
                                    @endphp
                                    @if($employerHasLabel || $employerIsSelected)
                                    <option value="{{ $employer->id }}" {{ $employerIsSelected ? 'selected' : '' }}>{{ $employerHasLabel ? $employer->name : __('users.select') . ' (#' . $employer->id . ')' }}</option>
                                    @endif
                                    @endforeach
                                </select>
                                @error('employer_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-sectionid">
                                <label class="control-label" for="users-sectionid">Section</label>
                                <select id="users-sectionid" class="form-control input-lg @error('section_id') is-invalid @enderror" name="section_id">
                                    <option value="">Select ...</option>
                                    @foreach ($sections as $section)
                                    <option value="{{ $section->id }}" {{ old('section_id', $isEdit ? $user->section_id : '') == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                    @endforeach
                                </select>
                                @error('section_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-users-teamid">
                                <label class="control-label" for="users-teamid">{{ __('users.team') }}</label>
                                <select id="users-teamid" class="form-control input-lg @error('team_id') is-invalid @enderror" name="team_id">
                                    <option value="">Select ...</option>
                                    @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ old('team_id', $isEdit ? $user->team_id : '') == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                                    @endforeach
                                </select>
                                @error('team_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-employecategoryid">
                                <label class="control-label" for="users-employecategoryid">{{ __('users.employee_categories') }}</label>
                                <select id="users-employecategoryid" class="form-control input-lg @error('employe_category_id') is-invalid @enderror" name="employe_category_id">
                                    <option value="">Select ...</option>
                                    @foreach ($employeeCategories as $emploayerc)
                                    <option value="{{ $emploayerc->id }}" {{ old('employe_category_id', $isEdit ? $user->employe_category_id : '') == $emploayerc->id ? 'selected' : '' }}>{{ $emploayerc->name }}</option>
                                    @endforeach
                                </select>
                                @error('employe_category_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-jobid">
                                <label class="control-label" for="users-jobid">{{ __('users.job') }}</label>
                                <select id="users-jobid" class="form-control input-lg @error('work_id') is-invalid @enderror" name="work_id">
                                    <option value="">Select ...</option>
                                    @foreach ($jobs as $job)
                                    <option value="{{ $job->id }}" {{ old('work_id', $isEdit ? $user->work_id : '') == $job->id ? 'selected' : '' }}>{{ $job->name }}</option>
                                    @endforeach
                                </select>
                                @error('work_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-users-status required">
                                <label class="control-label" for="users-status">{{ __('users.status') }}</label>
                                <input type="hidden" name="company_id" value="{{ $user->company_id }}">
                                <select id="users-status" class="form-control input-lg @error('status') is-invalid @enderror" name="status" aria-required="true" required>
                                    <option value="">Select ...</option>
                                    <option value="-1" {{ old('status', $isEdit ? $user->status : '') == '-1' ? 'selected' : '' }}>{{ __('users.temporary') }}</option>
                                    <option value="0" {{ old('status', $isEdit ? $user->status : '') == '0' ? 'selected' : '' }}>{{ __('users.inactive') }}</option>
                                    <option value="1" {{ old('status', $isEdit ? (in_array($user->status, [1, 2, 3]) ? 1 : $user->status) : (isset($user) ? $user->status : 1)) == '1' ? 'selected' : '' }}>{{ __('users.active') }}</option>
                                </select>
                                @error('status')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-authassignment-item_name required">
                                <label class="control-label" for="authassignment-item_name">Role</label>
                                <select id="authassignment-item_name" class="form-control input-lg @error('role_id') is-invalid @enderror" name="role_id" onchange="toggleEmployerRequiredForContractorRole();" aria-required="true" required>
                                    <option value="">Select ...</option>
                                    @foreach ($rols as $rol)
                                    <option value="{{ $rol->id }}" {{ (string) $selectedRoleId === (string) $rol->id ? 'selected' : '' }}>{{ __('users.'.$rol->name) }}</option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-jobfamilyid">
                                <label class="control-label" for="users-jobfamilyid">{{ __('users.job_family') }}</label>
                                <select id="users-jobfamilyid" class="form-control input-lg @error('job_family_id') is-invalid @enderror" name="job_family_id">
                                    <option value="">Select ...</option>
                                    @foreach ($jobs_family as $job_family)
                                    <option value="{{ $job_family->id }}" {{ old('job_family_id', $isEdit ? $user->job_family_id : '') == $job_family->id ? 'selected' : '' }}>{{ $job_family->name }}</option>
                                    @endforeach
                                </select>
                                @error('job_family_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-8">
                            <div class="form-group field-users-supervisor">
                                <label class="control-label" for="users-supervisor">{{ __('users.supervisor') }}</label>
                                <select class="form-select ajax-users-select2-multiple" name="supervisor[]" aria-label="{{ __('app.supervisor') }}" multiple>
                                    @if (isset($user->supervisors) && !isset($is_create))
                                        @foreach ($user->supervisors as $sup)
                                        <option value="{{ $sup->id }}" selected>{{ $sup->fullnames }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('supervisor')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group field-users-subjobs">
                                <label class="control-label" for="users-subjobs">{{ __('menus.sub_postes') }}</label>
                                <select id="users-subjobs" class="form-control input-lg @error('subjob_id') is-invalid @enderror" name="subjob_id">
                                    <option value="">Select ...</option>
                                    @foreach ($subjobs as $subjob)
                                    <option value="{{ $subjob->id }}" {{ old('subjob_id', $isEdit ? $user->subjob_id : '') == $subjob->id ? 'selected' : '' }}>{{ $subjob->name }}</option>
                                    @endforeach
                                </select>
                                @error('subjob_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group field-personID_field">
                                <label class="control-label" for="personID_field">{{ __('users.person_id') }}</label>
                                <input type="text" id="personID_field" class="form-control input-lg @error('person_id') is-invalid @enderror" name="person_id" maxlength="64" value="{{ old('person_id', $isEdit ? $user->person_id : '') }}" {{ $isEdit ? 'readonly' : '' }}>
                                @error('person_id')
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
                                @error('company_id')
                                <div class="help-block help-block-error">{{ $message }}</div>
                                @enderror
                                <p class="help-block help-block-error"></p>
                            </div>
                            <div class="form-group field-users-companyid">
                                <input type="hidden" id="users-companyid" class="form-control" name="company_id" value="{{ $company->id }}">
                                <p class="help-block help-block-error"></p>
                            </div>
                        </div>
                        <div class="col-lg-4 mt-4 d-none">
                            <div class="form-group field-users-isadminreq has-success">
                                <div class="checkbox">
                                    <label class="checkbox-label" for="users-isadminreq">
                                        <input type="hidden" name="is_adminreq" value="0"><input type="checkbox" id="users-isadminreq" name="isAdminreq" value="1" aria-invalid="false" {{ old('isAdminreq', $isEdit ? $user->is_adminreq : '') == 1 ? 'checked' : '' }}>
                                        {{ __('users.requisition_s_adminnistrator') }}
                                    </label>
                                    <p class="help-block help-block-error"></p>

                                </div>
                            </div>
                            <div class="form-group field-users-islockoutresp has-success">
                                <div class="checkbox">
                                    <label class="checkbox-label" for="users-islockoutresp">
                                        <input type="hidden" name="is_lockout_resp" value="0"><input type="checkbox" id="users-islockoutresp" name="isLockoutResp" value="1" aria-invalid="false" {{ old('isLockoutResp', $isEdit ? $user->is_lockout_resp : '') == 1 ? 'checked' : '' }}>
                                        {{ __('users.is_responsible_lockout') }}
                                    </label>
                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                            <div class="form-group field-users-isprocedureresp has-success">
                                <div class="checkbox">
                                    <label class="checkbox-label" for="users-isprocedureresp">
                                        <input type="hidden" name="is_procedure_resp" value="0"><input type="checkbox" id="users-isprocedureresp" name="isProcedureResp" value="1" aria-invalid="false" {{ old('isProcedureResp', $isEdit ? $user->is_procedure_resp : '') == 1 ? 'checked' : '' }}>
                                        {{ __('users.is_responsible_procedure') }}
                                    </label>
                                    <p class="help-block help-block-error"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="form-group mb-4" style="display: flex; align-items: center; justify-content: center;">
                            @if($isEdit)
                            <button type="button" id="btn-finish" class="btn btn-danger" style="margin: 5px" name="btnaction" value="finish" onclick="enableFields()">
                                {{ __('users.enable_fields') }}
                            </button>
                            @endif
                            <a href="{{ route('users.index', [$locale, $is_temporary]) }}" class="btn btn-info">
                                <span class="glyphicon glyphicon-circle-arrow-left"></span> {{ __('users.back') }}
                            </a>
                            &nbsp;
                            <button type="submit" class="btn btn-success"> {{ __('app.save') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
</div>

<!-- Javascript -->
<script>
    const passwordInput = document.getElementById('users-password');
    const revealCheckbox = document.getElementById('reveal-password');

    if (passwordInput && revealCheckbox) {
        revealCheckbox.addEventListener('change', function() {
            if (this.checked) {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        });
    }
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const companySelect = document.querySelector('select[name="company_id"]');
    const email2Input = document.getElementById('users-email2');

    function toggleEmail2() {
        if (companySelect && email2Input) {
            // Désactiver email2 si company_id est 66 ou 69
            if (companySelect.value === '66' || companySelect.value === '69') {
                email2Input.setAttribute('readonly', true);
                email2Input.style.backgroundColor = '#eee';
                email2Input.style.cursor = 'not-allowed';
            } else {
                email2Input.removeAttribute('readonly');
                email2Input.style.backgroundColor = '';
                email2Input.style.cursor = '';
            }
        }
    }

    if (companySelect) {
        toggleEmail2(); // Appliquer au chargement de la page
        companySelect.addEventListener('change', toggleEmail2); // Réagir au changement
    }
});
</script>

<script>
(function () {
    const CONTRACTOR_ROLE_ID = '{{ $contractorRoleId }}';

    function toggleEmployerRequiredForContractorRole() {
        const roleSelect = document.getElementById('authassignment-item_name');
        const employerSelect = document.getElementById('users-employer');
        const employerField = document.querySelector('.field-users-employer');
        const employerLabel = document.querySelector('label[for="users-employer"]');

        if (!roleSelect || !employerSelect) {
            return true;
        }

        const requiredMessage = employerSelect.dataset.requiredMessage || '';
        const isContractorResponsible = String(roleSelect.value) === String(CONTRACTOR_ROLE_ID);

        if (isContractorResponsible) {
            employerSelect.setAttribute('required', 'required');
            employerField?.classList.add('required');
        } else {
            employerSelect.removeAttribute('required');
            employerField?.classList.remove('required');
            employerSelect.setCustomValidity('');
        }

        if (employerLabel) {
            let asterisk = employerLabel.querySelector('.employer-required-asterisk');
            if (isContractorResponsible) {
                if (!asterisk) {
                    asterisk = document.createElement('span');
                    asterisk.className = 'text-danger employer-required-asterisk';
                    asterisk.textContent = ' *';
                    employerLabel.appendChild(asterisk);
                }
            } else if (asterisk) {
                asterisk.remove();
            }
        }

        if (isContractorResponsible && !employerSelect.value) {
            employerSelect.setCustomValidity(requiredMessage);
            return false;
        }

        employerSelect.setCustomValidity('');
        return true;
    }

    window.toggleEmployerRequiredForContractorRole = toggleEmployerRequiredForContractorRole;
    window.test = toggleEmployerRequiredForContractorRole;

    function bindEmployerRequiredValidation() {
        const form = document.getElementById('user-profile-form');
        const roleSelect = document.getElementById('authassignment-item_name');
        const employerSelect = document.getElementById('users-employer');

        if (!form || !roleSelect || !employerSelect) {
            return;
        }

        roleSelect.addEventListener('change', toggleEmployerRequiredForContractorRole);
        employerSelect.addEventListener('change', toggleEmployerRequiredForContractorRole);
        toggleEmployerRequiredForContractorRole();

        form.addEventListener('submit', function (event) {
            const roleIsContractor = String(roleSelect.value) === String(CONTRACTOR_ROLE_ID);
            const employerIsEmpty = !employerSelect.value;

            if (roleIsContractor && employerIsEmpty) {
                event.preventDefault();
                event.stopPropagation();
                toggleEmployerRequiredForContractorRole();
                employerSelect.focus();
                employerSelect.reportValidity();
                return;
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
        }, true);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindEmployerRequiredValidation);
    } else {
        bindEmployerRequiredValidation();
    }
})();
</script>
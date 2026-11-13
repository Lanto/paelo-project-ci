@extends('layouts.app-bo')
@section('title', __('app.create_contractor'))

@push('styles')
<style>
    .readonly {
        background-color: #e9ecef;
    }

    .card {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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
        height: 45px !important;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52,152,219,0.25);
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

    .contractor-create-warning {
        background-color: #fdecea;
        border: 2px solid #dc3545;
        color: #b30000;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.35;
        text-align: center;
        margin-bottom: 1.5rem;
        padding: 1.1rem 1.25rem;
        border-radius: 8px;
    }

    .help-block-error {
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 5px;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        font-weight: 500;
        color: #34495e;
        margin-bottom: 0.5rem;
    }

    .select2-container--default .select2-selection--single {
        height: 45px !important;
        border-radius: 4px !important;
        border: 1px solid #dce4ec;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 45px;
        padding-left: 1rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 43px;
    }

    body .select2-container--default .select2-selection--multiple {
        line-height: 20px;
        height : 45px;
    }

    /* Approval responsible: polished multi-select design */
    .approval-select-wrapper label {
        font-weight: 600;
        color: #2f3c4a;
        margin-bottom: 0.5rem;
    }

    #approval_responsible + .select2-container .select2-selection--multiple {
        /* min-height: 52px; */
        border: 1px solid #cfd9e6 !important;
        border-radius: 8px !important;
        padding: 6px 8px;
        background: #fff;
    }

    #approval_responsible + .select2-container .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        flex-wrap: nowrap !important;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        padding: 0;
    }

    #approval_responsible + .select2-container .select2-selection--multiple .select2-selection__choice {
        float: none !important;
        display: inline-flex !important;
        align-items: center;
        width: auto !important;
        margin: 0 !important;
        flex-shrink: 0;
        background-color: #0d6efd !important;
        color: #fff !important;
        border: 1px solid #0a58ca !important;
        border-radius: 90px !important;
        padding: 4px 10px !important;
        font-size: 0.82rem;
        line-height: 1.2;
    }

    #approval_responsible + .select2-container .select2-selection--multiple .select2-search--inline {
        float: none !important;
        display: inline-flex !important;
        width: auto !important;
        flex: 0 0 auto;
    }

    #approval_responsible + .select2-container .select2-selection--multiple .select2-search__field {
        min-width: 120px !important;
    }

    #approval_responsible + .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #fff !important;
        margin-right: 6px !important;
        border-right: 0 !important;
    }

    #approval_responsible + .select2-container--focus .select2-selection--multiple {
        border-color: #0d6efd !important;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.2) !important;
    }

    fieldset.categ {
        border: 1px solid #e0e0e0;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 2rem;
        background-color: #fff;
        position: relative;
    }

    fieldset.categ legend.legend {
        background: #fff;
        padding: 0 15px;
        margin-left: -15px;
        font-size: 1.2rem;
        font-weight: 600;
        color: #288cf1;
        border-bottom: 2px solid #288cf1;
        width: auto;
        display: inline-block;
        position: relative;
        top: -10px;
    }

    fieldset.categ hr {
        margin-top: 0;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="page-title text-center">
                <h3>{{ __('app.create_contractor') }}</h3>
            </div>

            <div class="contractor-create-warning" role="alert">
                {{ __('app.contractor_create_duplicate_warning') }}
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @php
                            $emailRequiredMessage = __('app.at_least_one_email_required');
                            $emailRequiredShown = false;
                        @endphp
                        @foreach($errors->all() as $error)
                            @if($error !== $emailRequiredMessage)
                                <li>{{ $error }}</li>
                            @elseif(!$emailRequiredShown)
                                <li>{{ $error }}</li>
                                @php $emailRequiredShown = true; @endphp
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('users.contractorcreate', app()->getLocale()) }}" class="user-form" autocomplete="off">
                        @csrf
                        <input type="hidden" name="autocomplete" value="autocomplete_off_hack_{{ rand() }}">
        {{-- 
                        @if(isset($exists))
                            <div class="alert alert-warning text-center" role="alert">
                                @if($exists->employer)
                                    {{ __('app.employee_exists_with_employer', ['employer' => $exists->employer->name]) }}<br>
                                @else
                                    {{ __('app.employee_exists') }}<br>
                                @endif
                                {{ __('app.press_save_again') }}<br><br>
                                <a href="{{ route('users.transfer', [app()->getLocale(), 'user' => $exists->id]) }}" class="btn btn-primary">{{ __('app.transfer') }}</a>
                                <input type="hidden" name="exists" value="{{ $exists->id }}">
                                <button type="submit" class="btn btn-success">{{ __('app.save') }}</button>
                            </div>
                        @else --}}
                        <fieldset class="categ mt-4">
                            <legend class="legend">{{ __('app.employee_information') }}</legend>
                            <hr>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group field-fname_field has-success">
                                            <label class="control-label" for="fname">{{ __('app.first_name') }} <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control input-lg @error('fname') is-invalid @enderror" 
                                                id="fname" name="fname" value="{{ old('fname') }}" required>
                                            @error('fname')
                                                <div class="help-block help-block-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="lname">{{ __('app.last_name') }} <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('lname') is-invalid @enderror" 
                                                id="lname" name="lname" value="{{ old('lname') }}" required>
                                            @error('lname')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group field-users-sex">
                                            <label class="control-label" for="users-sex">{{ __('users.sex') }}</label>
                                            <select id="users-sex" class="form-control input-lg @error('sex') is-invalid @enderror" name="sex">
                                                <option value="">Select ...</option>
                                                <option value="0" {{ old('sex') == '0' ? 'selected' : '' }}>{{ __('users.male') }}</option>
                                                <option value="1" {{ old('sex') == '1' ? 'selected' : '' }}>{{ __('users.female') }}</option>
                                            </select>
                                            @error('sex')
                                                <div class="help-block help-block-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="email">{{ __('app.email') }}</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror @error('email_required') is-invalid @enderror" 
                                                id="email" name="email" value="{{ old('email') }}">
                                            @error('email')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="email2">{{ __('app.personal_email') }}</label>
                                            <input type="email" class="form-control @error('email2') is-invalid @enderror @error('email_required') is-invalid @enderror" 
                                                id="email2" name="email2" value="{{ old('email2') }}">
                                            @error('email2')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">{{ __('app.at_least_one_email_required') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="lang">{{ __('app.language') }}</label>
                                            <select class="form-control @error('lang') is-invalid @enderror" id="lang" name="lang">
                                                <option value="">{{ __('app.select') }}</option>
                                                <option value="en" {{ old('lang', 'fr') == 'en' ? 'selected' : '' }}>English</option>
                                                <option value="fr" {{ old('lang', 'fr') == 'fr' ? 'selected' : '' }}>Français</option>
                                                <option value="es" {{ old('lang', 'fr') == 'es' ? 'selected' : '' }}>Español</option>
                                                <option value="pt" {{ old('lang', 'fr') == 'pt' ? 'selected' : '' }}>Portugais</option>
                                            </select>
                                            @error('lang')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="dateofbirth">{{ __('app.date_of_birth') }}</label>
                                            <input type="date" class="form-control @error('dateofbirth') is-invalid @enderror" 
                                                id="dateofbirth" name="dateofbirth" value="{{ old('dateofbirth') }}">
                                            @error('dateofbirth')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="adress">{{ __('app.address') }}</label>
                                            <input type="text" class="form-control @error('adress') is-invalid @enderror" 
                                                id="adress" name="adress" value="{{ old('adress') }}">
                                            @error('adress')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="phone_number">{{ __('app.phone_number') }}</label>
                                            <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" 
                                                id="txtPhoneNo" name="phone_number" value="{{ old('phone_number') }}" 
                                                pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}">
                                            @error('phone_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="categ mt-4">
                                <legend class="legend">{{ __('app.emergency_information') }}</legend>
                                <hr>
                                <div class="row mt-2">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="emergency_contact">{{ __('app.emergency_contact') }}</label>
                                            <input type="text" class="form-control @error('emergency_contact') is-invalid @enderror" 
                                                id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact') }}">
                                            @error('emergency_contact')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="emergency_phone_number">{{ __('app.emergency_phone') }}</label>
                                            <input type="tel" class="form-control @error('emergency_phone_number') is-invalid @enderror" 
                                                id="txtPhoneNoEmer" name="emergency_phone_number" value="{{ old('emergency_phone_number') }}"
                                                pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}">
                                            @error('emergency_phone_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="categ mt-4">
                                <legend class="legend">{{ __('app.visit_information') }}</legend>
                                <hr>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="datestart">{{ __('app.start_date') }}</label>
                                            <input type="date" class="form-control @error('datestart') is-invalid @enderror" 
                                                id="datestart" name="datestart" value="{{ old('datestart') }}">
                                            @error('datestart')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="datestop">{{ __('app.stop_date') }}</label>
                                            <input type="date" class="form-control @error('datestop') is-invalid @enderror" 
                                                id="datestop" name="datestop" value="{{ old('datestop') }}">
                                            @error('datestop')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="location_id">{{ __('app.location') }}</label>
                                            <select class="form-control @error('location_id') is-invalid @enderror" id="location_id" name="location_id">
                                                <option value="">{{ __('app.select') }}</option>
                                                @foreach($locations as $location)
                                                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                                        {{ $location->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('location_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="work_id">Poste/Job</label>
                                            <select class="form-control @error('work_id') is-invalid @enderror" id="work_id" name="work_id">
                                                <option value="">{{ __('app.select') }}</option>
                                                @foreach($works as $work)
                                                    <option value="{{ $work->id }}" {{ old('work_id') == $work->id ? 'selected' : '' }}>
                                                        {{ $work->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('work_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="section_id">{{ __('users.section') }}</label>
                                            <select class="form-control @error('section_id') is-invalid @enderror" id="section_id" name="section_id">
                                                <option value="">{{ __('app.select') }}</option>
                                                @foreach($sections as $section)
                                                    <option value="{{ $section->id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>
                                                        {{ $section->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('section_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="categ mt-4">
                                <legend class="legend">{{ __('app.employer_information') }}</legend>
                                <hr>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>{{ __('app.employer') }}</label>
                                            <input type="text" class="form-control" value="{{ auth()->user()->employer->name }}" disabled>
                                            <input type="hidden" name="employer_id" value="{{ auth()->user()->employer_id }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>{{ __('app.company') }}</label>
                                            <input type="text" class="form-control" value="{{ auth()->user()->company->name }}" disabled>
                                            <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>{{ __('app.contractor_responsible') }}</label>
                                            <input type="text" class="form-control" 
                                                value="{{ auth()->user()->fname . ' ' . auth()->user()->lname }}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>{{ __('app.phone_number') }}</label>
                                            <input type="text" class="form-control" 
                                                value="{{ auth()->user()->phone_number }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>{{ __('app.email') }}</label>
                                            <input type="text" class="form-control" 
                                                value="{{ auth()->user()->email ?: auth()->user()->email2 }}" disabled>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="categ mt-4">
                                <legend class="legend">{{ __('app.other_information') }}</legend>
                                <hr>
                                @php
                                    $showApprovalResponsible = (int) auth()->user()->company->temporary_profil === 0
                                        && (int) auth()->user()->company->approbation_process === 0;
                                @endphp
                                <div class="row mt-2">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="supervisor">{{ __('app.supervisor') }}</label>
                                            <input type="text" class="form-control @error('supervisor') is-invalid @enderror" 
                                                id="supervisor" name="supervisor" value="{{ old('supervisor') }}">
                                            @error('supervisor')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    @if($showApprovalResponsible)
                                    <div class="col-lg-4">
                                        <div class="form-group approval-select-wrapper">
                                            <label for="approval_responsible">{{ __('app.approval_responsible') }}</label>
                                            <select
                                                class="form-select select2 @error('approval_responsible') is-invalid @enderror"
                                                id="approval_responsible"
                                                name="approval_responsible[]"
                                                aria-label="{{ __('app.approval_responsible') }}"
                                                multiple
                                            >
                                                @foreach ($approvalResponsibles as $approver)
                                                    <option value="{{ $approver->id }}" {{ in_array($approver->id, old('approval_responsible', [])) ? 'selected' : '' }}>
                                                        {{ $approver->lname }} {{ $approver->fname }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('approval_responsible')
                                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                
                              
                            </fieldset>

                        

                            <div class="row mt-2">
                                <div class="form-group mb-4" style="display: flex; align-items: center; justify-content: center;">
                                    @if(optional(auth()->user()->role_user)->role_id == \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID && empty(auth()->user()->employer_id))
                                    <a href="#" class="btn btn-info" id="employee-list-back-link">
                                        <span class="glyphicon glyphicon-circle-arrow-left"></span> {{ __('app.back') }}
                                    </a>
                                    @else
                                    <a href="{{ route('users.employee-list', app()->getLocale()) }}" class="btn btn-info">
                                        <span class="glyphicon glyphicon-circle-arrow-left"></span> {{ __('app.back') }}
                                    </a>
                                    @endif
                                    &nbsp;
                                        <input type="hidden" name="from" value="{{ request()->get('from') }}">
                                        <input type="hidden" id="input-submit-return" name="submit_return" value="">
                                        <input type="hidden" id="input-submit-competency" name="submit_competency" value="">
                                        <button type="submit" class="btn btn-success">{{ __('app.save') }}</button>
                                    &nbsp;
                                    <button type="submit" class="btn btn-primary" id="submit-return">
                                        <i class="fas fa-redo"></i> {{ __('app.save_and_return') }}
                                    </button>
                                    &nbsp;
                                    <button type="submit" class="btn btn-warning" id="submit-competency">
                                        <i class="fas fa-plus"></i> {{ __('app.save_and_add_competency') }}
                                    </button>
                                </div>
                            </div>
                        {{-- @endif --}}
                    </form>
                </div>
    </div>
</section>
</div>
</div>
@endsection

@section('scripts')
@include('lib.profile-misconfiguration-modal')

<script>
document.addEventListener('DOMContentLoaded', function () {
    var blockedLink = document.getElementById('employee-list-back-link');
    if (blockedLink) {
        blockedLink.addEventListener('click', function (e) {
            e.preventDefault();
            if (typeof window.showProfileMisconfigurationModal === 'function') {
                window.showProfileMisconfigurationModal();
            }
        });
    }
});
</script>

<script>
$(document).ready(function() {
    // Phone number formatting
    $("[id^=txtPhoneNo]").on('keydown', function(e) {
        if (e.key === "Backspace" || e.key === "Delete") return;
        if ($(this).val().length == 3) {
            $(this).val($(this).val() + "-");
        } else if ($(this).val().length == 7) {
            $(this).val($(this).val() + "-");
        }

        const keyCode = event.keyCode;
        const excludedKeys = [8, 37, 39, 46];

        if (!((keyCode >= 48 && keyCode <= 57) ||
            (keyCode >= 96 && keyCode <= 105) ||
            (excludedKeys.includes(keyCode)))) {
            event.preventDefault();
        }
    });

    // Form submission handlers
    $('#submit-return').on('click', function(e) {
        e.preventDefault();
        $('#input-submit-return').val('submit-return');
        $('form.user-form').submit();
    });

    $('#submit-competency').on('click', function(e) {
        e.preventDefault();
        $('#input-submit-competency').val('submit-competency');
        $('form.user-form').submit();
    });

    // Phone number validation
    function validatePhoneNumber(input) {
        const phoneRegex = /^\(?([0-9]{3})\)?[-. ]?([0-9]{3})[-. ]?([0-9]{4})$/;
        if (!phoneRegex.test(input.value)) {
            alert("{{ __('app.invalid_phone_number') }}");
            return false;
        }
        return true;
    }

    // Initialize Select2 for dropdowns
    $('.select2').not('#approval_responsible').select2({
        theme: 'bootstrap4',
        width: '100%'
    });

    // Same behavior as presentiel/edit multiple field
    $('#approval_responsible').select2({
        width: '100%',
        closeOnSelect: false
    });

});
</script>
@endsection 
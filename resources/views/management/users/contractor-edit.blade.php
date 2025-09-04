@extends('layouts.app-bo')
@section('title', __('users.approve'))
@section('content')
<style>
    html, body {
        width: 100%;
        font-size: 15px !important;
        font-weight: normal;
        font-family: 'Montserrat', sans-serif;
    }

    .wrap {
        width: 80%;
    }

    .users-form, .users-update {
        width: 100%;
    }

    .btn1 {
        margin-left: 15px;
    }

    .container {
        width: 100%;
        margin: 0 auto;
    }

    input, select {
        height: 55px !important;
        border-radius: 5px !important;
    }

    .container-fluid {
        padding: 70px !important;
    }

    .users-create {
        padding: 20px;
        border-radius: 20px;
    }

    legend {
        color: rgb(82,200,250);
        font-weight: bold;
    }

    .categ {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        background-color: #fff;
    }

    /* Style pour les champs en lecture seule */
    input[readonly], select[readonly] {
        background-color: #e9ecef !important;
        cursor: not-allowed;
        opacity: 0.8;
    }
</style>

<div class="container-fluid">
    <div class="users-form">
        <form method="POST" action="{{ route('users.contractor-update', [$locale, $user->id]) }}" class="user-form" autocomplete="off">
            @csrf
            @method('PUT')

            <fieldset class="categ">
                <legend>{{ __('users.employee_information') }}</legend>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="fname">{{ __('users.first_name') }}</label>
                            <input type="text" class="form-control" id="fname" name="fname" value="{{ $user->fname }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="lname">{{ __('users.last_name') }}</label>
                            <input type="text" class="form-control" id="lname" name="lname" value="{{ $user->lname }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="lang">{{ __('users.language') }}</label>
                            <select class="form-control" id="lang" name="lang" >
                                <option value="">{{ __('app.select') }}</option>
                                <option value="en" {{ $user->lang == 'en' ? 'selected' : '' }}>English</option>
                                <option value="fr" {{ $user->lang == 'fr' ? 'selected' : '' }}>Français</option>
                                <option value="es" {{ $user->lang == 'es' ? 'selected' : '' }}>Español</option>
                                <option value="pt" {{ $user->lang == 'pt' ? 'selected' : '' }}>Portugais</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="email">{{ __('users.email') }}</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" >
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="email2">{{ __('users.email2') }}</label>
                            <input type="email" class="form-control" id="email2" name="email2" value="{{ $user->email2 }}" >
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="sex">{{ __('users.sex') }}</label>
                            <select class="form-control" id="sex" name="sex" >
                                <option value="">{{ __('app.select') }}</option>
                                <option value="-1" {{ $user->sex == -1 ? 'selected' : '' }}>{{ __('app.not_specified') }}</option>
                                <option value="0" {{ $user->sex == 0 ? 'selected' : '' }}>{{ __('users.male') }}</option>
                                <option value="1" {{ $user->sex == 1 ? 'selected' : '' }}>{{ __('users.female') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="dateofbirth">{{ __('users.dateofbirth') }}</label>
                            <input type="date" class="form-control" id="dateofbirth" name="dateofbirth" value="{{ $user->dateofbirth }}" >
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="adress">{{ __('users.address') }}</label>
                            <input type="text" class="form-control" id="adress" name="adress" value="{{ $user->adress }}" >
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="phoneNumber">{{ __('users.phone_number') }}</label>
                            <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber" value="{{ $user->phone_number }}" >
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="role">{{ __('users.role') }}</label>
                            
                            @php
                                $roleId = optional($user->role_user)->role_id;
                                $roleName = match($roleId) {
                                    1 => 'Supertrainer',
                                    2 => 'Supervisor',
                                    3 => 'Instructor',
                                    4 => 'Trainee',
                                    5 => 'Trainer',
                                    6 => 'Contractor Responsible',
                                    default => '-'
                                };
                            @endphp
                            
                            <input type="text" class="form-control" value="{{ $roleName }}" readonly>
                            <input type="hidden" name="role" value="{{ optional($user->role)->id }}">
                        </div>
                    </div>
                    <?php 
                        $company_id = auth()->user()->company_id;
                        $company = \App\Models\Company::find($company_id);                    
                    ?>
                    @if($company->temporary_profil == 1 && auth()->user()->role_user->role_id == 1)
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="authorizer">{{ __('users.approver') }}</label>
                                <select class="form-control" id="authorizer" name="authorizer" >
                                    <option value="">{{ __('app.select') }}</option>
                                    @foreach($approvers as $id => $name)
                                        <option value="{{ $id }}" {{ $user->authorizer == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif
                </div>
            </fieldset>

            <fieldset class="categ">
                <legend>{{ __('users.emergency_information') }}</legend>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="emergencyContact">{{ __('users.emergency_contact') }}</label>
                            <input type="text" class="form-control" id="emergencyContact" name="emergencyContact" value="{{ $user->emergency_contact }}" >
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="emergencyPhoneNumber">{{ __('users.emergency_phone') }}</label>
                            <input type="tel" class="form-control" id="emergencyPhoneNumber" name="emergencyPhoneNumber" value="{{ $user->emergency_phone_number }}" >
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset class="categ">
                <legend>{{ __('users.visit_information') }}</legend>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="datestart">{{ __('users.date_start') }}</label>
                            <input type="date" class="form-control" id="datestart" name="datestart" value="{{ $user->datestart }}" >
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="datestop">{{ __('users.date_stop') }}</label>
                            <input type="date" class="form-control" id="datestop" name="datestop" value="{{ $user->datestop }}" >
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="location">{{ __('users.location') }}</label>
                            <select class="form-control" id="location" name="location" >
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($locations as $id => $name)
                                    <option value="{{ $id }}" {{ $user->location_id == $id ? 'selected' : '' }}>{{ $name->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="sectionID">{{ __('users.section') }}</label>
                            <select class="form-control" id="sectionID" name="sectionID" >
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($sections as $id => $name)
                                    <option value="{{ $id }}" {{ $user->section_id == $id ? 'selected' : '' }}>{{ $name->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="position">{{ __('users.position') }}</label>
                            <select class="form-control" id="position" name="position" >
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($works as $id => $name)
                                    <option value="{{ $id }}" {{ $user->work_id == $id ? 'selected' : '' }}>{{ $name->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset class="categ">
                <legend>{{ __('users.employer_information') }}</legend>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="employer">{{ __('users.employer') }}</label>
                            <select class="form-control" id="employer" name="employer" readonly>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($employers as $id => $name)
                                    <option value="{{ $id }}" {{ $user->employer_id == $id ? 'selected' : '' }}>{{ $name->name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="employer" value="{{ $user->employer_id }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="companyID">{{ __('users.company') }}</label>
                            <select class="form-control" id="companyID" name="companyID" readonly>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($companies as $id => $name)
                                    <option value="{{ $id }}" {{ $user->company_id == $id ? 'selected' : '' }}>{{ $name->name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="companyID" value="{{ $user->company_id }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="creatorID">{{ __('users.contractor_responsible') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->creator)->lname .' ' . optional($user->creator)->fname }}" readonly>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.phone_number') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->creator)->phone_number }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.email') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->creator)->email }}" readonly>
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset class="categ">
                <legend>{{ __('users.other_information') }}</legend>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="supervisor">{{ __('users.supervisor') }}</label>
                            <input type="text" class="form-control" id="supervisor" name="supervisor" value="{{ $user->supervisor }}" >
                        </div>
                    </div>
        </div>
            </fieldset>

            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> {{ __('app.save') }}
                </button>
                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> {{ __('app.back') }}
                </a>
        </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function(){
        // Add any necessary JavaScript here
    });
</script>
@endpush
@endsection 
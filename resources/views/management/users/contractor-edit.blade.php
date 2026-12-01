@extends('layouts.app-bo')
@section('title', __('users.approve'))
@section('content')
<style>
    .page-users-contractor-edit {
        width: 100%;
        font-size: 15px;
        font-weight: normal;
        font-family: 'Montserrat', sans-serif;
    }

    .page-users-contractor-edit .wrap {
        width: 80%;
    }

    .page-users-contractor-edit .users-form,
    .page-users-contractor-edit .users-update {
        width: 100%;
    }

    .page-users-contractor-edit .btn1 {
        margin-left: 15px;
    }

    .page-users-contractor-edit .container {
        width: 100%;
        margin: 0 auto;
    }

    .page-users-contractor-edit input,
    .page-users-contractor-edit select {
        height: 55px !important;
        border-radius: 5px !important;
    }

    .page-users-contractor-edit.container-fluid {
        padding: 70px !important;
    }

    .page-users-contractor-edit .users-create {
        padding: 20px;
        border-radius: 20px;
    }

    .page-users-contractor-edit legend {
        color: rgb(82,200,250);
        font-weight: bold;
    }

    .page-users-contractor-edit .categ {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        background-color: #fff;
    }

    /* Style pour les champs en lecture seule */
    .page-users-contractor-edit input[readonly],
    .page-users-contractor-edit input:disabled,
    .page-users-contractor-edit select:disabled {
        background-color: #e9ecef !important;
        cursor: not-allowed;
        opacity: 0.8;
        pointer-events: none;
    }
</style>

<div class="page-users-contractor-edit container-fluid">
    <div class="users-form">
        <form method="POST" action="{{ route('users.contractor-update', [$locale, $user->id]) }}" class="user-form" autocomplete="off">
            @csrf
            @method('PUT')

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <fieldset class="categ">
                <legend>{{ __('users.employee_information') }}</legend>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="fname">{{ __('users.first_name') }}</label>
                            <input type="text" class="form-control" id="fname" value="{{ $user->fname }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="lname">{{ __('users.last_name') }}</label>
                            <input type="text" class="form-control" id="lname" value="{{ $user->lname }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="lang">{{ __('users.language') }}</label>
                            <select class="form-control" id="lang" name="lang" >
                                <option value="">{{ __('app.select') }}</option>
                                <option value="en" {{ $user->LangCode == 'en' ? 'selected' : '' }}>English</option>
                                <option value="fr" {{ $user->LangCode == 'fr' ? 'selected' : '' }}>Français</option>
                                <option value="es" {{ $user->LangCode == 'es' ? 'selected' : '' }}>Español</option>
                                <option value="pt" {{ $user->LangCode == 'pt' ? 'selected' : '' }}>Portugais</option>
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
                                <option value="0" {{ $user->sex == 0 ? 'selected' : '' }}>{{ __('users.male') }}</option>
                                <option value="1" {{ $user->sex == 1 ? 'selected' : '' }}>{{ __('users.female') }}</option>
                                <option value="-1" {{ $user->sex == -1 ? 'selected' : '' }}>{{ __('app.other') }}</option>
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
                            <label for="phone_number">{{ __('users.phone_number') }}</label>
                            <input type="tel" class="form-control" id="phone_number" name="phone_number" value="{{ $user->phone_number }}" >
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="role">{{ __('users.role') }}</label>
                            
                            @php
                                $roleId = optional($user->role_user)->role_id;
                                $roleName = match($roleId) {
                                    1 => __('users.super_Trainer'),
                                    2 => __('users.supervisor'),
                                    3 => __('users.instructor'),
                                    4 => __('users.trainee'),
                                    5 => __('users.trainer'),
                                    6 => __('users.contractor_responsible'),
                                    default => '-'
                                };
                            @endphp
                            
                            <input type="text" class="form-control" value="{{ $roleName }}" disabled>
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
                            <label for="emergency_contact">{{ __('users.emergency_contact') }}</label>
                            <input type="text" class="form-control" id="emergency_contact" name="emergency_contact" value="{{ $user->emergency_contact }}" >
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="emergency_phone_number">{{ __('users.emergency_phone') }}</label>
                            <input type="tel" class="form-control" id="emergency_phone_number" name="emergency_phone_number" value="{{ $user->emergency_phone_number }}" >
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
                            <label for="location_id">{{ __('users.location') }}</label>
                            <select class="form-control" id="location_id" name="location_id" >
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ $user->location_id == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="section_id">{{ __('users.section') }}</label>
                            <select class="form-control" id="section_id" name="section_id" >
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" {{ $user->section_id == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="work_id">{{ __('users.position') }}</label>
                            <select class="form-control" id="work_id" name="work_id" >
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($works as $work)
                                    <option value="{{ $work->id }}" {{ $user->work_id == $work->id ? 'selected' : '' }}>{{ $work->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset class="categ">
                <legend>{{ __('users.employer_information') }}</legend>
                @php
                    $contractor = $user->resolvedCreator();
                @endphp
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.employer') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->employer)->name }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.company') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->company)->name }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.contractor_responsible') }}</label>
                            <input type="text" class="form-control" value="{{ trim((optional($contractor)->lname ?? '') . ' ' . (optional($contractor)->fname ?? '')) }}" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.phone_number') }}</label>
                            <input type="text" class="form-control" value="{{ optional($contractor)->phone_number }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.email') }}</label>
                            <input type="text" class="form-control" value="{{ optional($contractor)->email ?: optional($contractor)->email2 }}" disabled>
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
                <a href="{{ route('users.index_temporary', $locale) }}" class="btn btn-secondary">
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
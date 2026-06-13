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
        background-color: rgb(255,255,255);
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
    }
</style>

<div class="container-fluid">
    <div class="users-form">
        <form method="POST" action="{{ route('users.approve', $user->id) }}" class="user-form" autocomplete="off">
            @csrf
            @method('PUT')

            <fieldset class="categ">
                <legend>{{ __('users.employee_information') }}</legend>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="fname">{{ __('users.first_name') }}</label>
                            <input type="text" class="form-control" id="fname" name="fname" value="{{ $user->fname }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="lname">{{ __('users.last_name') }}</label>
                            <input type="text" class="form-control" id="lname" name="lname" value="{{ $user->lname }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="lang">{{ __('users.language') }}</label>
                            <select class="form-control" id="lang" name="lang" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                <option value="en" {{ $user->LangCode == 'en' ? 'selected' : '' }}>English</option>
                                <option value="fr" {{ $user->LangCode == 'fr' ? 'selected' : '' }}>Français</option>
                                <option value="es" {{ $user->LangCode == 'es' ? 'selected' : '' }}>Español</option>
                                <option value="pt" {{ $user->LangCode == 'pt' ? 'selected' : '' }}>Portugais</option>
                            </select>
                        </div>
                    </div>
                </div>

                @if(auth()->user()->can('act_as_super_trainer'))
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="email">{{ __('users.corporate_e_mail') }}</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="email2">{{ __('users.personal_e_mail') }}</label>
                            <input type="email" class="form-control" id="email2" name="email2" value="{{ $user->email2 }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">$user->sex
                            <label for="sex">{{ __('users.sex') }}</label>
                            <select class="form-control" id="sex" name="sex" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                <option value="0" {{ $user->sex == 0 ? 'selected' : '' }}>{{ __('users.male') }}</option>
                                <option value="1" {{ $user->sex == 1 ? 'selected' : '' }}>{{ __('users.female') }}</option>
                                <option value="-1" {{ $user->sex == -1 ? 'selected' : '' }}>{{ __('app.other') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row">
                    @if(auth()->user()->can('act_as_super_trainer'))
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="dateofbirth">{{ __('users.dateofbirth') }}</label>
                            <input type="date" class="form-control" id="dateofbirth" name="dateofbirth" value="{{ $user->dateofbirth }}" disabled>
                        </div>
                    </div>
                    @endif
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="adress">{{ __('users.address') }}</label>
                            <input type="text" class="form-control" id="adress" name="adress" value="{{ $user->adress }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="phoneNumber">{{ __('users.phone_number') }}</label>
                            <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber" value="{{ $user->phoneNumber }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="role">{{ __('users.role') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->role)->name ?? '-' }}" disabled>
                            <input type="hidden" name="role" value="{{ optional($user->role)->id }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="approvalID">{{ __('users.approved') }}</label>
                            <select class="form-control" id="approvalID" name="approvalID" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($approvers as $id => $name)
                                    <option value="{{ $id }}" {{ $user->approvalID == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </fieldset>

            <fieldset class="categ">
                <legend>{{ __('users.emergency_information') }}</legend>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="emergencyContact">{{ __('users.emergency_contact') }}</label>
                            <input type="text" class="form-control" id="emergencyContact" name="emergencyContact" value="{{ $user->emergencyContact }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="emergencyPhoneNumber">{{ __('users.emergency_phone') }}</label>
                            <input type="tel" class="form-control" id="emergencyPhoneNumber" name="emergencyPhoneNumber" value="{{ $user->emergencyPhoneNumber }}" disabled>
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
                            <input type="date" class="form-control" id="datestart" name="datestart" value="{{ $user->datestart }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="datestop">{{ __('users.date_stop') }}</label>
                            <input type="date" class="form-control" id="datestop" name="datestop" value="{{ $user->datestop }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="location">{{ __('users.location_division') }}</label>
                            <select class="form-control" id="location" name="location" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($locations as $id => $name)
                                    <option value="{{ $id }}" {{ $user->location == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="sectionID">{{ __('users.section') }}</label>
                            <select class="form-control" id="sectionID" name="sectionID" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($sections as $id => $name)
                                    <option value="{{ $id }}" {{ $user->sectionID == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="position">{{ __('users.position') }}</label>
                            <input type="text" class="form-control" id="position" name="position" value="{{ $user->position }}" disabled>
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
                            <select class="form-control" id="employer" name="employer" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($employers as $id => $name)
                                    <option value="{{ $id }}" {{ $user->employer == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="employer" value="{{ $user->employer }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="companyID">{{ __('users.company') }}</label>
                            <select class="form-control" id="companyID" name="companyID" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($companies as $id => $name)
                                    <option value="{{ $id }}" {{ $user->companyID == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="companyID" value="{{ $user->companyID }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="creatorID">{{ __('users.contractor_responsible') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->creator)->username }}" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.phone_number') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->creator)->phoneNumber }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{ __('users.email') }}</label>
                            <input type="text" class="form-control" value="{{ optional($user->creator)->email }}" disabled>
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
                            <input type="text" class="form-control" id="supervisor" name="supervisor" value="{{ $user->supervisor }}" disabled>
                        </div>
                    </div>
                </div>
            </fieldset>

            <div class="row text-center mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-info">
                    <i class="fas fa-arrow-left"></i> {{ __('app.back') }}
                </a>
                <a href="{{ route('users.authorize', $user->id) }}" class="btn btn-primary" {{ $user->approvalID == auth()->id() ? '' : 'disabled' }}>
                    <i class="fas fa-check"></i> {{ __('users.authorize') }}
                </a>
                <a href="{{ route('users.approved', $user->id) }}" class="btn btn-success" {{ auth()->user()->can('act_as_super_trainer') ? '' : 'disabled' }}>
                    <i class="fas fa-check"></i> {{ __('users.approve') }}
                </a>
                @if(auth()->user()->can('act_as_super_trainer'))
                <a href="{{ route('users.contractorupdate', $user->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> {{ __('users.update') }}
                </a>
                @endif
                <a href="{{ route('users.refuse', $user->id) }}" class="btn btn-danger">
                    <i class="fas fa-times-circle"></i> {{ __('users.refuse_and_delete') }}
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
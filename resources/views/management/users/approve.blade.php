@extends('layouts.app-bo')
@section('title', __('users.approve'))
@section('content')
<style>
    /* Scoped to this page only - do not affect navbar/layout */
    .page-users-approve {
        width: 100%;
        font-size: 15px;
        font-weight: normal;
        font-family: 'Montserrat', sans-serif;
    }

    .page-users-approve .wrap {
        width: 80%;
    }

    .page-users-approve .users-form,
    .page-users-approve .users-update {
        width: 100%;
    }

    .page-users-approve .btn1 {
        margin-left: 15px;
    }

    .page-users-approve .container {
        width: 100%;
        margin: 0 auto;
    }

    .page-users-approve input,
    .page-users-approve select {
        height: 55px !important;
        border-radius: 5px !important;
    }

    .page-users-approve.container-fluid {
        padding: 70px !important;
    }

    .page-users-approve .users-create {
        padding: 20px;
        border-radius: 20px;
    }

    .page-users-approve legend {
        color: rgb(82,200,250);
        font-weight: bold;
    }

    .page-users-approve .categ {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        background-color: #fff;
    }
</style>

<?php
$is_super_trainer = auth()->user()->role_user['role_id'] == 1 ? true : false;
$approvalResponsibleIds = is_array($user->approval_responsible) ? $user->approval_responsible : [];
$canAuthorize = ((int) $user->authorizer === (int) auth()->id()) || in_array((int) auth()->id(), array_map('intval', $approvalResponsibleIds), true);
?>

<div class="page-users-approve container-fluid">
    <div class="users-form">
        <form method="POST" action="{{ route('users.approve', [$locale, $user->id]) }}" class="user-form" autocomplete="off">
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

                <div class="row">
                    @if(auth()->user()->role_user->role_id != 5)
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
                            <div class="form-group">
                                <label for="sex">{{ __('users.sex') }}</label>
                                <select class="form-control" id="sex" name="sex" disabled>
                                    <option value="">{{ __('app.select') }}</option>
                                    <option value="0" {{ $user->sex !== null && (string)$user->sex === '0' ? 'selected' : '' }}>{{ __('users.male') }}</option>
                                    <option value="1" {{ $user->sex !== null && (string)$user->sex === '1' ? 'selected' : '' }}>{{ __('users.female') }}</option>
                                    <option value="-1" {{ $user->sex !== null && (string)$user->sex === '-1' ? 'selected' : '' }}>{{ __('app.other') }}</option>
                                </select>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="row">
                    @if(auth()->user()->role_user->role_id != 5)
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
                            <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber" value="{{ $user->phone_number }}" disabled>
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
                            <input type="hidden" name="role" value="{{ optional($user->role)->id }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="authorizer">{{ __('users.approved') }}</label>
                            <select class="form-control" id="authorizer" name="authorizer" disabled>
                                <option value="">{{ __('app.select') }}</option>
                               
                                @foreach($approvers as $id => $name)
                                     <option value="{{ $id }}" {{ $user->authorizer == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="authorizer" value="{{ $user->authorizer }}">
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
                            <input type="text" class="form-control" id="emergencyContact" name="emergencyContact" value="{{ $user->emergency_contact }}" disabled>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="emergencyPhoneNumber">{{ __('users.emergency_phone') }}</label>
                            <input type="tel" class="form-control" id="emergencyPhoneNumber" name="emergencyPhoneNumber" value="{{ $user->emergency_phone_number }}" disabled>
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
                            <label for="sectionID">{{ __('users.section') }}</label>
                            <select class="form-control" id="sectionID" name="sectionID" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" {{ $user->section_id == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="position">{{ __('users.position') }}</label>
                            <select class="form-control" id="position" name="position" disabled>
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
                            <label for="employer">{{ __('users.employer') }}</label>
                            <select class="form-control" id="employer" name="employer" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($employers as $employer)
                                    <option value="{{ $employer->id }}" {{ $user->employer_id == $employer->id ? 'selected' : '' }}>{{ $employer->name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="employer" value="{{ $user->employer_id }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="companyID">{{ __('users.company') }}</label>
                            <select class="form-control" id="companyID" name="companyID" disabled>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($companies as $companyOption)
                                    <option value="{{ $companyOption->id }}" {{ $user->company_id == $companyOption->id ? 'selected' : '' }}>{{ $companyOption->name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="companyID" value="{{ $user->company_id }}">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="creatorID">{{ __('users.contractor_responsible') }}</label>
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
                            <label>{{ __('users.email_contractor') }}</label>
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
                            <input type="text" class="form-control" id="supervisor" name="supervisor" value="{{ $user->supervisor }}" disabled>
                        </div>
                    </div>
        </div>
            </fieldset>

            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> {{ __('app.back') }}
                </a>
                @if($canAuthorize)
                    <a href="{{ route('users.authorize', [$locale, $user->id]) }}" class="btn btn-primary">
                        <i class="fas fa-check"></i> {{ __('users.authorize') }}
                    </a>
                @else
                    <span class="btn btn-primary" style="opacity: 0.6; pointer-events: none;">
                        <i class="fas fa-check"></i> {{ __('users.authorize') }}
                    </span>
                @endif
                @if($is_super_trainer)
                    <a href="{{ route('users.approved', [$locale, $user->id]) }}" class="btn btn-success">
                        <i class="fas fa-check"></i> {{ __('users.approve') }}
                    </a>
                @else
                    <span class="btn btn-success" style="opacity: 0.6; pointer-events: none;">
                        <i class="fas fa-check"></i> {{ __('users.approve') }}
                    </span>
                @endif
                @if($is_super_trainer)
                    <a href="{{ route('users.contractor-edit', [$locale, $user->id]) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> {{ __('users.update') }}
                    </a>
                @endif
                <a href="{{ route('users.refuse', [$locale, $user->id]) }}" 
                   class="btn btn-danger"
                   onclick="return confirm('{{ __('app.are_you_sure_delete_user') }}');">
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
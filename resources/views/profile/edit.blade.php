@extends('layouts.app-bo')

@section('title', __('profile.title'))

@section('content')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <style>
        .avatar-selection img {
            width: 100px;
            height: 100px;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .avatar-selection input[type="radio"] {
            display: none;
        }

        .avatar-selection input[type="radio"]:checked+img {
            border: 2px solid blue;
        }

        .img-delete {
            position: relative;
            top: -30px;
            right: 30px;
        }

        .img-delete:hover {
            transform: scale(1.05);
            opacity: 1;
            border: none;
            border-radius: 40%;
            background: rgba(0,0,0,0.65);
            color: #fff;
        }
        .scroll-x {
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
        }

    </style>
</head>
<div class="main-content container-fluid">
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100 border position-relative overflow-hidden">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 text-start">
                            <h4 class="card-title">{{ __('profile.change_profile') }}</h4>
                            <p class="card-subtitle mb-4">{{ __('profile.change_your_profile_picture_from_here') }}</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <h5>{{ auth()->user()->fname }} {{ auth()->user()->lname }}</h5>
                            <p class="card-subtitle">{{ auth()->user()->company->name }}</p>
                        </div>
                    </div>
                    <div class="text-center" style="margin-top: -50px;">
                        <img src="{{ $user->avatar ? Storage::url($user->avatar) : url('assets/images/profile/user-1.jpg') }}" alt="Profile Image" class="img-fluid rounded-circle" width="120" height="120">
                        <hr>
                        <form method="post" action="{{ route('profile.update', $locale) }}" enctype="multipart/form-data" id="profile-update">
                            @csrf
                            @method('PATCH')
                            <div class="form-group mt-4 mb-4">
                                <div class="avatar-selection">
                                    <h4 class="text-primary">{{ __('profile.or_select_a_default_avatar') }}</h4>
                                    <div class="scroll-x">
                                        @foreach ($defaultAvatars as $avatar)
                                        <label>
                                            <input type="radio" name="avatar_default" value="{{ basename($avatar) }}">
                                            <img src="{{ $avatar }}" alt="Default Avatar">
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group mt-4 mb-4">
                                <div class="avatar-selection">
                                    <h4 class="text-primary">{{ __('profile.or_select_a_default_avatar_company') }}</h4>
                                    @if (in_array(auth()->user()->role_user->role_id, [1, 7]))
                                    <div>
                                        <input type="file" name="default_avatar_company" class="form-control-file" onchange="this.form.submit()">
                                        <i class="ms-4">{{ __('profile.allowed_jpg_gif_or_png_max_size_of_2mb') }}. {{ __('profile.image_dimensions') }}</i>
                                        @error('default_avatar_company')<div class="alert alert-danger m-2">{{ $message }}</div>@enderror
                                    </div>
                                    @endif
                                    <div class="scroll-x">
                                        @foreach ($defaultAvatarsCompany as $avatar)
                                        <label class="img-box">
                                            <input type="radio" name="avatar_default_company" value="{{ basename($avatar) }}">
                                            <img src="{{ $avatar }}" alt="Default Avatar Company">
                                            @if (in_array(auth()->user()->role_user->role_id, [1, 7]))
                                            <a href="javascript:void(0)" class="img-delete" title="{{ __('app.delete') }}" data-bs-toggle="tooltip" 
                                                onclick="appendDeleteAndSubmit('profile-update', 'avatar_default_company_delete', '{{ basename($avatar) }}')">
                                                <i class="ti ti-trash fs-5 text-danger"></i>
                                            </a>
                                            @endif
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="mt-4 mb-4">
                                <h4 class="text-primary">{{ __('profile.or_upload_new_avatar') }}</h4>
                                <input type="file" name="avatar" class="form-control-file">
                                <i class="ms-4">{{ __('profile.allowed_jpg_gif_or_png_max_size_of_2mb') }}. {{ __('profile.image_dimensions') }}</i>
                                @error('avatar')<div class="alert alert-danger m-2">{{ $message }}</div>@enderror
                            </div>
                            <hr>
                            <div class="form-actions">
                                <button type="submit" name="save" class="btn btn-primary">{{ __('profile.save') }}</button>
                            </div>
                        </form>
                        @if ($errors->has('avatar'))
                        <span class="text-danger">{{ $errors->first('avatar') }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <script>
                if (document.getElementById('submitBtn')) {
                    document.getElementById('submitBtn').addEventListener('click', function() {
                        document.getElementById('form1').submit();
                        document.getElementById('form2').submit();
                    });
                }

                function matriculeExists(checkbox) {
                    var idField = document.getElementById('id_field');
                    if (checkbox.checked) {
                        idField.removeAttribute('readonly');
                    } else {
                        idField.setAttribute('readonly', 'readonly');
                    }
                }

                function appendDeleteAndSubmit(formId, fieldName, fieldValue) {
                    let form = document.getElementById(formId);

                    let hiddenInput = document.createElement("input");
                    hiddenInput.type = "hidden";
                    hiddenInput.name = fieldName;
                    hiddenInput.value = fieldValue;

                    form.appendChild(hiddenInput);

                    form.submit();
                }
            </script>
        </div>
    </div>
    @endsection
@extends('layouts.app-guest')
@section('title', __('auth.rester_password'))
@section('content')
<div class="card-body">
    <div class="text-center mb-5">
        <img src="{{url('assets/images/favicon.svg')}}" height="100" class='mb-4'>
        <h3>{{ __('auth.contact_form') }}</h3>
    </div>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('contact.store', app()->getLocale()) }}">
        @csrf

        <!-- Subject -->
        <div class="form-group position-relative">
            <label class="control-label" for="subject">{{ __('auth.reason_for_contact') }}<span style="color:red"><b> *</b></span></label>
            <select id="subject" class="form-control" name="subject" required>
                <option value="">{{ __('Select...') }}</option>
                <option value="{{ __('auth.login_issue') }}">{{ __('auth.login_issue') }}</option>
                <option value="{{ __('auth.other_issue') }}">{{ __('auth.other_issue') }}</option>
            </select>
            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
        </div>

        <!-- Company -->
        <div class="form-group position-relative">
            <label class="control-label" for="company">{{ __('auth.company') }}<span style="color:red"><b> *</b></span></label>
            <select id="company" class="form-control" name="company" required>
                <option value="">{{ __('Select...') }}</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('company')" class="mt-2" />
        </div>

        <!-- Last Name -->
        <div class="form-group position-relative">
            <label class="control-label" for="lname">{{ __('auth.last_name') }}<span style="color:red"><b> *</b></span></label>
            <input type="text" id="lname" class="form-control" name="lname" required autofocus>
            <x-input-error :messages="$errors->get('lname')" class="mt-2" />
        </div>

        <!-- First Name -->
        <div class="form-group position-relative">
            <label class="control-label" for="fname">{{ __('auth.first_name') }}<span style="color:red"><b> *</b></span></label>
            <input type="text" id="fname" class="form-control" name="fname" required>
            <x-input-error :messages="$errors->get('fname')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="form-group position-relative">
            <label class="control-label" for="email">{{ __('auth.email') }}<span style="color:red"><b> *</b></span></label>
            <input type="email" id="email" class="form-control" name="email" required>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Username -->
        <div class="form-group position-relative">
            <label class="control-label" for="username">{{ __('auth.username') }}</label>
            <input type="text" id="username" class="form-control" name="username" required>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Message -->
        <div class="form-group position-relative">
            <label class="control-label" for="message">{{ __('auth.message') }}<span style="color:red"><b> *</b></span></label>
            <textarea id="message" class="form-control" name="message" rows="6" required></textarea>
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end mt-4">
            <a href="{{ route('login', app()->getLocale()) }}" class="btn btn-secondary">
                {{ __('app.back') }}
            </a>
            <x-primary-button class="btn btn-success">
                <i class="fas fa-sign-in-alt"></i>&nbsp;{{ __('auth.submit') }}
            </x-primary-button>
        </div>
    </form>
</div>
@endsection
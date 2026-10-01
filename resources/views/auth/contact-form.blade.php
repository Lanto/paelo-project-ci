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
                <option value="{{ __('auth.account_is_blocked') }}" {{ old('subject') == __('auth.account_is_blocked') ? 'selected' : ''}}>{{ __('auth.account_is_blocked') }}</option>
                <option value="{{ __('auth.no_password') }}" {{ old('subject') == __('auth.no_password') ? 'selected' : ''}}>{{ __('auth.no_password') }}</option>
                <option value="{{ __('auth.other_issue') }}" {{ old('subject') == __('auth.other_issue') ? 'selected' : ''}}>{{ __('auth.other_issue') }}</option>
            </select>
            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
        </div>

        <!-- Login code -->
        <div class="form-group">
            <label class="control-label" for="login_code">{{ __('auth.login_code') }}<span style="color:red"><b> *</b></span></label>
            <x-text-input id="login_code" class="form-control" type="text" name="login_code" :value="old('login_code')" required autocomplete="off" />
            <x-input-error :messages="$errors->get('login_code')" class="mt-2" />
        </div>

        <!-- Last Name -->
        <div class="form-group position-relative">
            <label class="control-label" for="lname">{{ __('auth.last_name') }}<span style="color:red"><b> *</b></span></label>
            <input type="text" id="lname" class="form-control" name="lname" value="{{ old('lname') }}" required autofocus>
            <x-input-error :messages="$errors->get('lname')" class="mt-2" />
        </div>

        <!-- First Name -->
        <div class="form-group position-relative">
            <label class="control-label" for="fname">{{ __('auth.first_name') }}<span style="color:red"><b> *</b></span></label>
            <input type="text" id="fname" class="form-control" name="fname" value="{{ old('fname') }}" required>
            <x-input-error :messages="$errors->get('fname')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="form-group position-relative">
            <label class="control-label" for="email">{{ __('auth.email') }}<span style="color:red"><b> *</b></span></label>
            <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}" required>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Username -->
        <div class="form-group position-relative">
            <label class="control-label" for="username">{{ __('auth.username') }}<span style="color:red"><b> *</b></span></label>
            <input type="text" id="username" class="form-control" name="username" value="{{ old('username') }}" required>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Message -->
        <div class="form-group position-relative">
            <label class="control-label" for="message">{{ __('auth.message') }}<span style="color:red"><b> *</b></span></label>
            <textarea id="message" class="form-control" name="message" rows="6" required>{{ old('message') }}</textarea>
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
        </div>

        <!-- CAPTCHA -->
        <div class="form-group position-relative">
            <label class="control-label" for="captcha">{{ __('auth.verify_code') }}<span style="color:red"><b> *</b></span></label>
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <img id="captcha-img" src="{{ route('captcha', ['locale' => app()->getLocale()]) }}" alt="CAPTCHA" style="cursor: pointer;" onclick="refreshCaptcha()" title="Cliquez pour rafraîchir">
                </div>
                <div class="flex-grow-1">
                    <input type="text" id="captcha" class="form-control" name="captcha" value="{{ old('captcha') }}" required autocomplete="off" placeholder="{{ __('auth.enter_captcha') }}">
                    <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
                </div>
            </div>
            <small class="text-muted">{{ __('auth.click_to_refresh') }}</small>
        </div>

        <!-- Invalid credentials -->
        @if(count($errors))
        <div class="border border-danger p-2 text-center text-danger mt-3 mb-3 fw-bold font-weight-bold text-blink">
            {{ __('auth.invalid_credentials') }}
        </div>
        @endif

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

<script>
function refreshCaptcha() {
    var captchaImg = document.getElementById('captcha-img');
    var timestamp = new Date().getTime();
    captchaImg.src = '{{ route("captcha", ["locale" => app()->getLocale()]) }}?t=' + timestamp;
}
</script>
@endsection
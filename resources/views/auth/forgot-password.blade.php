@extends('layouts.app-guest')
@section('title', __('auth.forgot_password'))
@section('content')
<div class="card-body">
    <div class="text-center mb-5">
        <img src="{{url('assets/images/favicon.svg')}}" height="100" class='mb-4'>
        <h3>{{ __('auth.forgot_password') }}</h3>
    </div>
    
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    @if(session('popup_warning'))
    <script>
        alert(@json(session('popup_warning')));
    </script>
    @endif
    
    
    <form method="POST" action="{{ route('password.email', ['locale' => app()->getLocale()]) }}" onsubmit="return validateForm()">
        @csrf
        
        <!-- Login code -->
        <div class="form-group">
            <x-input-label for="login_code" :value="__('auth.login_code')" />
            <x-text-input id="login_code" class="form-control" type="text" name="login_code" :value="old('login_code')" required autocomplete="off" />
            <!-- <x-input-error :messages="$errors->get('login_code')" class="mt-2" /> -->
        </div>

        <!-- Username -->
        <div class="form-group">
            <x-input-label for="username" :value="__('app.username')" />
            <x-text-input id="username" class="form-control" type="text" name="username" :value="old('username')" required />
            <!-- <x-input-error :messages="$errors->get('username')" class="mt-2" /> -->
        </div>

        <!-- Invalid credentials -->
        @if($errors->has('company') || $errors->has('username'))
        <div class="border border-danger p-2 text-center text-danger mt-3 mb-3 fw-bold font-weight-bold text-blink">
            {{ __('auth.invalid_credentials') }}
        </div>
        @endif

        <!-- Status error -->
        @if($errors->has('status'))
        <div class="border border-danger p-2 text-center text-danger mt-3 mb-3 fw-bold font-weight-bold text-blink">
            {{ $errors->first('status') }}
        </div>
        @endif

        <div class="clearfix">
            <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="btn btn-info float-left">
                {{ __('app.back') }}
            </a>
            <x-primary-button class="btn btn-success float-right">
                {{ __('app.send') }}
            </x-primary-button>
        </div>
    </form>

    <script>
    function validateForm() {
        var login_code = document.getElementById("login_code").value;
        var username = document.getElementById("username").value;
        
        if (!login_code) {
            alert("{{ __('auth.select_company_required') }}");
            return false;
        }
        
        if (!username) {
            alert("{{ __('auth.username_required') }}");
            return false;
        }
        
        return true;
    }
    </script>
</div>
@endsection
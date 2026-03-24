@extends('layouts.app-guest')
@section('title', __('auth.unblock_account'))
@section('content')
<style>
    #login-langue {
        margin-top: -30px;
        text-align: end;
    }
</style>
<div class="card-body">
    <div id="login-langue" class="dropdown nav-icon-hover-bg dark">
        <button class="dropdown-toggle btn btn-info" type="button" data-bs-toggle="dropdown" style="padding: 3px 10px;">
            <img src="{{ url('assets/images/flag/icon-flag-'.$locale.'.svg') }}" alt="monster-img" width="20px" height="20px" class="rounded-circle object-fit-cover round-20" />
            {{ __(strtoupper($locale)) }}
        </button>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
            <div class="message-body">
                @foreach ($langs as $lang)
                <a href="{{ url('/'.$lang->code.$uri) }}" class="d-flex align-items-center gap-2 px-4 dropdown-item">
                    <div class="position-relative">
                        <img src="{{ url('assets/images/flag/icon-flag-'.$lang->code.'.svg') }}" alt="monster-img" width="20px" height="20px" class="rounded-circle object-fit-cover round-20" />
                    </div>
                    <p class="mb-0 fs-3">&nbsp;{{ __($lang->name) }}</p>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="text-center mb-3">
        <img src="{{url('assets/images/favicon.svg')}}" height="100" class='mb-3'>
        <h3>{{ __('auth.unblock_account') }}</h3>
        <p>{{ __('auth.unblock_account_instructions') }}</p>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success text-center mb-4">
        {{ session('success') }}
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger text-center mb-4">
        {{ session('error') }}
    </div>
    @endif

    @if(session('popup_warning'))
    <script>
        alert(@json(session('popup_warning')));
    </script>
    @endif
    
    @if($errors->any() && !$errors->has('company_id'))
    <div class="alert alert-danger text-center mb-4">
        <ul class="list-unstyled mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(request()->has('code'))
    <form method="POST" action="{{ route('users.unblockAccount', ['locale' => app()->getLocale(), 'user_id' => $user_id]) }}">
        @csrf
        
        <div class="form-group position-relative has-icon-left mb-4">
            <div class="position-relative">
                <div class="form-control-icon">
                    <i data-feather="key"></i>
                </div>
                <x-input-label for="code" :value="__('auth.unblock_code')" />
                <x-text-input id="code" class="block mt-1 w-full form-control" type="text" name="code" :value="old('code')" required autofocus />
            </div>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-block shadow-lg mt-3">
                {{ __('auth.verify_code') }}
            </button>
        </div>
    </form>
    @else
    <form method="POST" action="{{ route('users.unblockAccount.request', ['locale' => app()->getLocale()]) }}">
        @csrf

        <!-- Company code -->
        <div class="form-group position-relative has-icon-left">
            <div class="position-relative">
                <div class="form-control-icon">
                    <i data-feather="key"></i>
                </div>
                <x-input-label for="login_code" :value="__('auth.login_code')" />
                <x-text-input id="login_code" class="block mt-1 w-full form-control" type="text" name="login_code" :value="old('login_code')" required autofocus autocomplete="off" />
                <x-input-error :messages="$errors->get('login_code')" class="mt-2 form-control" />
            </div>
            <!-- <x-input-error :messages="$errors->get('company_id')" class="mt-2 form-control text-danger" /> -->
        </div>

        <!-- Username -->
        <div class="form-group position-relative has-icon-left mb-4">
            <div class="position-relative">
                <div class="form-control-icon">
                    <i data-feather="user"></i>
                </div>
                <x-input-label for="username" :value="__('auth.username')" />
                <x-text-input id="username" class="block mt-1 w-full form-control" type="text" name="username" :value="old('username')" required autofocus />
            </div>
        </div>

        <!-- Invalid credentials -->
        @if(count($errors))
        <div class="border border-danger p-2 text-center text-danger mt-3 mb-3 fw-bold font-weight-bold text-blink">
            {{ __('auth.invalid_credentials') }}
        </div>
        @endif

        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-block shadow-lg mt-3">
                {{ __('auth.send_unblock_code') }}
            </button>
        </div>
    </form>
    @endif

    <div class="text-center mt-4">
        <p>
            <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="font-bold">
                <i data-feather="arrow-left"></i> {{ __('auth.back_to_login') }}
            </a>
        </p>
    </div>
</div>
@endsection 
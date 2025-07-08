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
    
    
    <form method="POST" action="{{ route('password.email', ['locale' => app()->getLocale()]) }}" onsubmit="return validateForm()">
        @csrf
        
        <!-- Company -->
        <div class="form-group">
            <x-input-label for="company" :value="__('app.company')" />
            <select id="company" name="company" class="form-control" onchange="setCompany()">
                <option value="">{{ __('Select...') }}</option>
                
        
                @foreach($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('company')" class="mt-2" />
        </div>

        <!-- Username -->
        <div class="form-group">
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" class="form-control" type="text" name="username" :value="old('username')" disabled required />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <div class="clearfix">
            <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="btn btn-info float-left">
                {{ __('Back') }}
            </a>
            <x-primary-button class="btn btn-success float-right">
                {{ __('Send') }}
            </x-primary-button>
        </div>
    </form>

    <script>
    function setCompany() {
        var c = document.getElementById("company");
        var u = document.getElementById("username");
        
        if(c.value > 0){
            u.disabled = false;
            u.required = true;
        } else {
            u.disabled = true;
            u.required = false;
            u.value = '';
        }
    }
    
    function validateForm() {
        var company = document.getElementById("company").value;
        var username = document.getElementById("username").value;
        
        if (!company) {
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
@extends('layouts.app-guest')
@section('title', __('strainer.change_code_title'))
@section('content')
<div class="card-body">
    <div class="text-center mb-4">
        <h4 class="card-title">
            <i class="fas fa-key text-primary"></i>
            {{ __('strainer.change_code_title') }}
        </h4>
        <p class="text-muted small mb-0">{{ __('strainer.change_code_subtitle') }}</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('strainer.change-code.store', ['locale' => $locale]) }}">
        @csrf

        <div class="mb-3">
            <label for="code" class="form-label">{{ __('strainer.new_code') }}</label>
            <input type="password" class="form-control" id="code" name="code" minlength="8" required autocomplete="new-password">
            <div class="form-text">{{ __('strainer.new_code_hint') }}</div>
        </div>

        <div class="mb-3">
            <label for="code_confirmation" class="form-label">{{ __('strainer.confirm_code') }}</label>
            <input type="password" class="form-control" id="code_confirmation" name="code_confirmation" minlength="8" required autocomplete="new-password">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">{{ __('strainer.save_and_continue') }}</button>
        </div>
    </form>
</div>
@endsection

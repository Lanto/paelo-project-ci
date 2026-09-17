@extends('layouts.app-bo')
@section('title', __('strainer.new_operator'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <iconify-icon icon="solar:user-plus-linear"></iconify-icon>
                    {{ __('strainer.new_operator') }}
                </h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> {{ __('strainer.create_info') }}
                </div>

                <form method="POST" action="{{ route('admin.strainer-operators.store', ['locale' => $locale]) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('strainer.name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('strainer.email') }} <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="code_expires_at" class="form-label">{{ __('strainer.code_expires_at') }}</label>
                        <input type="datetime-local" class="form-control" id="code_expires_at" name="code_expires_at" value="{{ old('code_expires_at') }}">
                        <div class="form-text">{{ __('strainer.code_expires_at_hint') }}</div>
                    </div>

                    <div class="form-check mb-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">{{ __('strainer.is_active_label') }}</label>
                    </div>

                    @if (($canManageAdmins ?? true))
                    <div class="form-check mb-4">
                        <input type="hidden" name="is_admin" value="0">
                        <input type="checkbox" class="form-check-input" id="is_admin" name="is_admin" value="1" {{ old('is_admin') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_admin">{{ __('strainer.is_admin_label') }}</label>
                    </div>
                    @endif

                    <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
                    <a href="{{ route('admin.strainer-operators.index', ['locale' => $locale]) }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

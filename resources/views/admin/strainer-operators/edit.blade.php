@extends('layouts.app-bo')
@section('title', __('strainer.edit_operator'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">
                    <iconify-icon icon="solar:user-id-linear"></iconify-icon>
                    {{ __('strainer.edit_operator') }}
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

                <form method="POST" action="{{ route('admin.strainer-operators.update', ['locale' => $locale, 'strainer_operator' => $operator->id]) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('strainer.name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $operator->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('strainer.email') }} <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $operator->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="code_expires_at" class="form-label">{{ __('strainer.code_expires_at') }}</label>
                        <input type="datetime-local" class="form-control" id="code_expires_at" name="code_expires_at"
                               value="{{ old('code_expires_at', optional($operator->code_expires_at)->format('Y-m-d\TH:i')) }}">
                        <div class="form-text">
                            {{ __('strainer.code_expires_at_hint') }}
                            @if ($operator->codeIsExpired())
                                <span class="badge bg-dark ms-1">{{ __('strainer.code_expired_badge') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-check mb-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $operator->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">{{ __('strainer.is_active_label') }}</label>
                    </div>

                    @if (($canManageAdmins ?? true))
                    <div class="form-check mb-4">
                        <input type="hidden" name="is_admin" value="0">
                        <input type="checkbox" class="form-check-input" id="is_admin" name="is_admin" value="1" {{ old('is_admin', $operator->is_admin) ? 'checked' : '' }}>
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

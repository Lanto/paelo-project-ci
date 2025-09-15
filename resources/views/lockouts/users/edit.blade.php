@extends('layouts.app-bo')
@section('title', __('lockouts.edit_user'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols-light:edit-outline"></iconify-icon>
                            {{ __('lockouts.edit_user') }}
                        </h4>
                        <div class="card-subtitle">{{ $user->fname }} {{ $user->lname }} ({{ $user->uid }})</div>
                    </div>
                    <div>
                        <a href="{{ route('lockouts.users', [app()->getLocale()]) }}" class="btn btn-outline-secondary d-flex align-items-center gap-1">
                            <iconify-icon icon="material-symbols-light:arrow-back"></iconify-icon>
                            {{ __('app.back') }}
                        </a>
                    </div>
                </div>

                <form action="{{ route('lockouts.users.update', [app()->getLocale(), $user->id]) }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <iconify-icon icon="material-symbols-light:person-outline"></iconify-icon>
                                        {{ __('lockouts.user_information') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="uid" class="form-label">{{ __('lockouts.table.matricule') }}</label>
                                                <input type="text" class="form-control" id="uid" value="{{ $user->uid }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label for="name" class="form-label">{{ __('lockouts.table.name') }}</label>
                                                <input type="text" class="form-control" id="name" value="{{ $user->fname }} {{ $user->lname }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <iconify-icon icon="material-symbols-light:security-outline"></iconify-icon>
                                        {{ __('lockouts.lockout_permissions') }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-group mb-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_lockout_resp" name="is_lockout_resp" value="1" {{ $user->is_lockout_resp ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_lockout_resp">
                                                <strong>{{ __('lockouts.table.is_lockout_resp') }}</strong>
                                            </label>
                                        </div>
                                        <div class="form-text">{{ __('lockouts.is_lockout_resp_description') }}</div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="lockout_role" class="form-label">{{ __('lockouts.table.lockout_role') }}</label>
                                        <select class="form-select" id="lockout_role" name="lockout_role">
                                            <option value="">{{ __('lockouts.no_role') }}</option>
                                            <option value="{{ \App\Models\User::LOCKOUT_ROLE_CHECKER }}" {{ $user->lockout_role === \App\Models\User::LOCKOUT_ROLE_CHECKER ? 'selected' : '' }}>
                                                {{ __('lockouts.role.checker') }}
                                            </option>
                                            <option value="{{ \App\Models\User::LOCKOUT_ROLE_APPROVER }}" {{ $user->lockout_role === \App\Models\User::LOCKOUT_ROLE_APPROVER ? 'selected' : '' }}>
                                                {{ __('lockouts.role.approver') }}
                                            </option>
                                        </select>
                                        <div class="form-text">{{ __('lockouts.lockout_role_description') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('lockouts.users', [app()->getLocale()]) }}" class="btn btn-outline-secondary">
                                    {{ __('app.cancel') }}
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <iconify-icon icon="material-symbols-light:save-outline"></iconify-icon>
                                    {{ __('app.save') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

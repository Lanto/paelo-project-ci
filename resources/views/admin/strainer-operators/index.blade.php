@extends('layouts.app-bo')
@section('title', __('strainer.operators_management'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="d-md-flex align-items-center justify-content-between p-4">
                <div class="mb-3 mb-md-0">
                    <h4 class="card-title mb-0">
                        <iconify-icon icon="solar:users-group-rounded-linear"></iconify-icon>
                        {{ __('strainer.operators_management') }}
                    </h4>
                    <span class="text-muted small">{{ __('strainer.operators_management_subtitle') }}</span>
                </div>
                <a href="{{ route('admin.strainer-operators.create', ['locale' => $locale]) }}" class="btn btn-primary">
                    <iconify-icon icon="solar:add-circle-linear"></iconify-icon> {{ __('strainer.new_operator') }}
                </a>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('warning'))
                    <div class="alert alert-warning">{{ session('warning') }}</div>
                @endif

                {{-- Recherche --}}
                <form method="GET" action="{{ route('admin.strainer-operators.index', ['locale' => $locale]) }}" class="row g-2 mb-4">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" value="{{ $search }}"
                               placeholder="{{ __('strainer.search_placeholder') }}">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <iconify-icon icon="solar:magnifer-linear"></iconify-icon> {{ __('app.filter') }}
                        </button>
                        <a href="{{ route('admin.strainer-operators.index', ['locale' => $locale]) }}" class="btn btn-secondary">
                            <iconify-icon icon="solar:close-circle-linear"></iconify-icon> {{ __('app.reset') }}
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle text-nowrap">
                        <thead>
                            <tr>
                                <th>{{ __('strainer.name') }}</th>
                                <th>{{ __('strainer.email') }}</th>
                                <th>{{ __('strainer.status') }}</th>
                                <th>{{ __('strainer.last_authentication') }}</th>
                                <th class="text-end">{{ __('app.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($operators as $operator)
                                <tr>
                                    <td>
                                        {{ $operator->name }}
                                        @if ($operator->is_admin)
                                            <span class="badge bg-info ms-1">{{ __('strainer.admin_badge') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $operator->email }}</td>
                                    <td>
                                        @if ($operator->is_active)
                                            <span class="badge bg-success">{{ __('strainer.active') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('strainer.inactive') }}</span>
                                        @endif

                                        @if ($operator->isLocked())
                                            <span class="badge bg-danger">{{ __('strainer.locked') }}</span>
                                        @endif

                                        @if ($operator->must_change_code)
                                            <span class="badge bg-warning text-dark">{{ __('strainer.must_change_code') }}</span>
                                        @endif

                                        @if ($operator->codeIsExpired())
                                            <span class="badge bg-dark">{{ __('strainer.code_expired_badge') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $operator->last_authenticated_at ? $operator->last_authenticated_at->format('Y-m-d H:i') : '—' }}
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.strainer-operators.edit', ['locale' => $locale, 'strainer_operator' => $operator->id]) }}"
                                           class="btn btn-sm btn-outline-primary" title="{{ __('app.edit') }}">
                                            <iconify-icon icon="solar:pen-linear"></iconify-icon>
                                        </a>

                                        {{-- Envoyer un code de réinitialisation --}}
                                        <button type="button" class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal" data-bs-target="#resetModal-{{ $operator->id }}"
                                                title="{{ __('strainer.send_reset_code') }}">
                                            <iconify-icon icon="solar:plain-linear"></iconify-icon>
                                        </button>

                                        {{-- Activer / désactiver --}}
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="modal" data-bs-target="#toggleModal-{{ $operator->id }}"
                                                title="{{ $operator->is_active ? __('strainer.deactivate') : __('strainer.activate') }}">
                                            <iconify-icon icon="{{ $operator->is_active ? 'solar:user-block-linear' : 'solar:user-check-linear' }}"></iconify-icon>
                                        </button>
                                    </td>
                                </tr>

                                {{-- Modale confirmation reset --}}
                                <div class="modal fade" id="resetModal-{{ $operator->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">{{ __('strainer.send_reset_code') }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                {{ __('strainer.confirm_send_reset_code', ['name' => $operator->name]) }}
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                                                <form method="POST" action="{{ route('admin.strainer-operators.send-reset-code', ['locale' => $locale, 'strainer_operator' => $operator->id]) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-warning">{{ __('strainer.send') }}</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Modale confirmation activation/désactivation --}}
                                <div class="modal fade" id="toggleModal-{{ $operator->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    {{ $operator->is_active ? __('strainer.deactivate') : __('strainer.activate') }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                {{ $operator->is_active
                                                    ? __('strainer.confirm_deactivate', ['name' => $operator->name])
                                                    : __('strainer.confirm_activate', ['name' => $operator->name]) }}
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                                                <form method="POST" action="{{ route('admin.strainer-operators.toggle-active', ['locale' => $locale, 'strainer_operator' => $operator->id]) }}">
                                                    @csrf
                                                    <button type="submit" class="btn {{ $operator->is_active ? 'btn-danger' : 'btn-success' }}">
                                                        {{ $operator->is_active ? __('strainer.deactivate') : __('strainer.activate') }}
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">{{ __('strainer.no_operators') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $operators->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

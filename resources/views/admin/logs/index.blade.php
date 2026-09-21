@extends('layouts.app-bo')
@section('title', 'Historique des activités')
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="d-md-flex align-items-center justify-content-between">
                <div class="mb-4 mb-md-0">
                    <h4 class="card-title">
                        <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                        {{ __("app.logs_management") }}
                    </h4>
                    {{-- <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($logs) }}</b> {{ __('app.items') }}
                </div> --}}
            </div>
            <div class="d-flex align-items-center justify-content-between gap-6 mb-2">

            </div>
        </div>

        <div class="card-body">
            <!-- Filtres -->
            <form id="filterForm" method="GET" action="{{ route('admin.logs.index', $locale) }}">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label for="user_filter" class="form-label">{{ __('app.user') }}</label>
                        <select class="form-select select2 ajax-users-select2" id="user_filter" name="user_id" style="width: 100%;">
                            <option value="">{{ __('users.all_users') }}</option>
                            @if($selectedUser)
                            <option value="{{ $selectedUser->id }}" selected>{{ $selectedUser->fullnames }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="col">
                        <label for="activity_filter" class="form-label">{{ __('users.activity') }}</label>
                        <select class="form-select" id="activity_filter" name="activity_type">
                            <option value="">{{ __('users.all_activity') }}</option>
                            @foreach(App\Models\Logs::getActivityTypes() as $key => $value)
                            <option value="{{ $key }}" {{ request('activity_type') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label for="start_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="search_comment" class="form-label">{{ __('app.comments') }}</label>
                        <input type="text"
                               class="form-control column-search"
                               id="search_comment"
                               name="search_comment"
                               value="{{ request('search_comment') }}"
                               placeholder="{{ __('app.comments') }}">
                    </div>
                    <div class="col-md">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> {{ __('app.filter') }}
                            </button>
                            <a href="{{ route('admin.logs.index', $locale) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> {{ __('app.reset') }}
                            </a>
                        </div>
                    </div>
                </div>

            <!-- Tableau des logs -->
            <div class="table-responsive">
                <table id="logs_table" class="table table-striped table-bordered display text-nowrap">
                    <thead>
                        <tr>
                            {{-- <th>ID</th> --}}
                            <th>Date/Heure</th>
                            <th>{{ __('users.user') }}</th>
                            <th>{{ __('users.activity') }}</th>
                            <th>{{ __('app.comments') }}</th>
                        </tr>
                        {{-- <tr class="table-search-row">
                            <th><input type="text" class="form-control form-control-sm column-search" name="search_id" placeholder="ID" value="{{ request('search_id') }}"></th>
                            <th><input type="text" class="form-control column-search" name="search_date" placeholder="Date/Heure" value="{{ request('search_date') }}"></th>
                            <th><input type="text" class="form-control column-search" name="search_user" placeholder="{{ __('users.user') }}" value="{{ request('search_user') }}"></th>
                            <th><input type="text" class="form-control column-search" name="search_activity" placeholder="{{ __('users.activity') }}" value="{{ request('search_activity') }}"></th>
                            <th><input type="text" class="form-control column-search" name="search_comment" placeholder="{{ __('app.comments') }}" value="{{ request('search_comment') }}"></th>
                        </tr> --}}
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        @php
                            // Uniquement pour les actions liées au compte partagé strainer1,
                            // afficher l'opérateur réel (nom + email) dans la colonne Utilisateur.
                            $strainerActions = [
                                \App\Models\Logs::ACTION_STRAINER_OPERATOR_IDENTIFIED,
                                \App\Models\Logs::ACTION_STRAINER_OPERATOR_ADMIN,
                            ];
                            $strainerOperator = null;
                            if (in_array($log->activity_type, $strainerActions, true) && $log->object_id) {
                                $strainerOperator = \App\Models\StrainerOperator::find($log->object_id);
                            }
                        @endphp
                        <tr>
                            {{-- <td>{{ $log->id }}</td> --}}
                            <td>{{ $log->time->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if ($strainerOperator)
                                    {{ $log->user ? $log->user->full_name : 'N/A' }}
                                    ({{ $strainerOperator->email }}) {{ __('strainer.log_user_by') }} ({{ $strainerOperator->name }})
                                @else
                                    {{ $log->user ? $log->user->full_name : 'N/A' }} {{ $log->user ? ('(' . $log->user->uid . ')') : '' }}
                                @endif
                            </td>
                            <td>{{ $log->getActivityTypeTextAttributed() }}</td>
                            <td>{{ $log->comment ?? 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucun log trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </form>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->appends(request()->query())->links() }}
            </div>

        </div>
</div>
</section>
</div>

@endsection

@push('styles')
<style>

    #user_filter + .select2-container .select2-selection__rendered {
        line-height: none;
    }

    #user_filter + .select2-container .select2-selection__arrow {
        height: 100%;
        top: 0;
        right: 0;
    }

    #user_filter + .select2-container .select2-selection__arrow b {
        top: 50%;
        margin-top: 10px;
        margin-left: -20px;
    }

    #user_filter + .select2-container .select2-selection__clear {
        padding-top: 0;
        height: 100%;
        display: flex;
        align-items: center;
        margin-right: 25px;
    }
</style>
@endpush
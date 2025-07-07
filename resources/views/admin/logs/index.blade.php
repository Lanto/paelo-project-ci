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
                   {{-- <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($logs) }}</b> {{ __('app.items') }}</div> --}}
                </div>
                <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                   
                </div>
            </div>

            <div class="card-body">
                <!-- Filtres -->
                <form id="filterForm" method="GET" action="{{ route('admin.logs.index', $locale) }}">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label for="user_filter" class="form-label">Utilisateur</label>
                            <select class="form-select" id="user_filter" name="user_id">
                                <option value="">Tous les utilisateurs</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="activity_filter" class="form-label">Type d'activité</label>
                            <select class="form-select" id="activity_filter" name="activity_type">
                                <option value="">Toutes les activités</option>
                                @foreach(App\Models\Logs::ACTIVITY_TYPES as $key => $value)
                                    <option value="{{ $key }}" {{ request('activity_type') == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="start_date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filtrer
                                </button>
                                <a href="{{ route('admin.logs.index', $locale) }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Réinitialiser
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Tableau des logs -->
                <div class="table-responsive">
                    <table id="logs_table" class="table table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date/Heure</th>
                                <th>Utilisateur</th>
                                <th>Type d'activité</th>
                                <th>Commentaire</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td>{{ $log->id }}</td>
                                    <td>{{ $log->time->format('d/m/Y H:i:s') }}</td>
                                    <td>{{ $log->user ? $log->user->full_name : 'N/A' }}</td>
                                    <td>{{ $log->activity_type_text }}</td>
                                    <td>{{ $log->comment ?? 'N/A' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-info" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Aucun log trouvé</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $logs->appends(request()->query())->links() }}
                </div>
                
            </div>
        </div>
    </section>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Filtrage automatique lors du changement des filtres
    $('#user_filter, #activity_filter, #start_date').on('change', function() {
        $('#filterForm').submit();
    });
});
</script>
@endsection
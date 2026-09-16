@extends('layouts.app-bo')
@section('title', 'Historique des cadenassages')

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="lockout-history">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols:history"></iconify-icon>
                            Historique des cadenassages
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $lockoutHistories->total() }}</b> entrées d'historique</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6 mb-2 flex-wrap">
                        <!-- Filtres -->
                        <form method="GET" action="{{ route('lockout_histories.index', app()->getLocale()) }}" class="d-flex gap-2">
                            <div class="form-group">
                                <select name="action" class="form-select" onchange="this.form.submit()">
                                    <option value="">Toutes les actions</option>
                                    @foreach(\App\Models\LockoutHistory::ACTION_CHOICES as $key => $value)
                                        <option value="{{ $key }}" {{ request('action') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="object" class="form-select" onchange="this.form.submit()">
                                    <option value="">Tous les objets</option>
                                    @foreach(\App\Models\LockoutHistory::OBJECT_CHOICES as $key => $value)
                                        <option value="{{ $key }}" {{ request('object') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @if(request()->anyFilled(['action', 'object']))
                                <a href="{{ route('lockout_histories.index', app()->getLocale()) }}" class="btn btn-outline-secondary">
                                    <i class="ti ti-x"></i> Réinitialiser
                                </a>
                            @endif
                        </form>
                        <a href="{{ route('lockouts.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.back') }}
                        </a>
                    </div>
                </div>
                
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="table-reference" style="display: none;">#</th>
                                <th>{{ __("app.date") }}</th>
                                <th>{{ __("users.users") }}</th>
                                <th>{{ __("app.actions") }}</th>
                                <th>{{ __("app.object") }}</th>
                                <th>{{ __("app.comment") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($lockoutHistories as $key => $history)
                                <tr style="vertical-align: middle">
                                    <td style="display: none;">{{ $key+1 }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold">{{ $history->date->format('d/m/Y') }}</span>
                                            <small class="text-muted">{{ $history->date->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $history->user->fname ?? 'Utilisateur' }} {{ $history->user->lname ?? 'Inconnu' }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($history->action) {
                                                'CREATE' => 'bg-success',
                                                'UPDATE' => 'bg-primary',
                                                'DELETE' => 'bg-danger',
                                                'DUPLICATION' => 'bg-info',
                                                'PRINT' => 'bg-secondary',
                                                default => 'bg-dark'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ __('lockouts.history.action.'.$history->action_label) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $objectBadgeClass = match($history->object) {
                                                'LOCKOUT' => 'bg-warning text-dark',
                                                'TRADE' => 'bg-info',
                                                'NOTE' => 'bg-secondary',
                                                'DEVICE' => 'bg-primary',
                                                'MECHANISM' => 'bg-success',
                                                default => 'bg-light text-dark'
                                            };
                                        @endphp
                                        @if($history->object_label)
                                            <span class="badge {{ $objectBadgeClass }}">{{ __('lockouts.history.object.'.$history->object_label) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($history->comment)
                                            <div class="comment-cell" style="max-width: 300px;">
                                                <span class="text-truncate d-inline-block" style="max-width: 250px;" title="{{ $history->comment }}">
                                                    {{ $history->comment }}
                                                </span>
                                                @if(strlen($history->comment) > 50)
                                                    <button class="btn btn-sm btn-link p-0 ms-1" data-bs-toggle="modal" data-bs-target="#commentModal{{ $history->id }}">
                                                        <i class="ti ti-eye fs-6"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Modal pour commentaire long -->
                                @if($history->comment && strlen($history->comment) > 50)
                                <div class="modal fade" id="commentModal{{ $history->id }}" tabindex="-1" aria-labelledby="commentModalLabel{{ $history->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="commentModalLabel{{ $history->id }}">
                                                    Commentaire - {{ __('lockouts.history.action.'.$history->action_label) }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <strong>Date:</strong> {{ $history->date->format('d/m/Y H:i:s') }}<br>
                                                    <strong>Utilisateur:</strong> {{ $history->user->fname ?? 'Utilisateur' }} {{ $history->user->lname ?? 'Inconnu' }}<br>
                                                    <strong>Action:</strong> {{ __('lockouts.history.action.'.$history->action_label) }}<br>
                                                    <strong>Objet:</strong> {{ __('lockouts.history.object.'.$history->object_label) }}
                                                </div>
                                                <div class="alert alert-light">
                                                    {{ $history->comment }}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <iconify-icon icon="material-symbols:history" class="fs-1 text-muted mb-2"></iconify-icon>
                                            <h6 class="text-muted">Aucune entrée d'historique trouvée</h6>
                                            <p class="text-muted mb-0">L'historique des actions apparaîtra ici au fur et à mesure des modifications.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="row">
                    <div class="col-12 mt-3">
                        {{ $lockoutHistories->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.comment-cell {
    position: relative;
}

.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

.avatar-initial {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 600;
}

.table-actions .btn-link {
    border: none;
    background: none;
}

.text-truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

@media (max-width: 768px) {
    .comment-cell {
        max-width: 150px !important;
    }
    
    .text-truncate {
        max-width: 120px !important;
    }
}
</style>
@endsection

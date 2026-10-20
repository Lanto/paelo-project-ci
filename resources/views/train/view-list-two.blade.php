{{-- Lecture de procédure (catégorie 2) — rendu façon maquette PAELO-procedure-*.
     - La DERNIÈRE tâche = version actuelle/récente du PDF (carte principale).
     - Les tâches précédentes = historique des versions (repliable).
     - Toutes consultables via track-record.read (bouton Consulter / Lire).
     Logique conservée : statut trainee, date de lecture (last_stop_date). --}}
@php
    // Toutes les versions de la procédure (fournies par le contrôleur), triées par id croissant.
    // Fallback sur les track_records du user_training si la variable n'est pas disponible.
    $tv_records = collect($procedure_versions ?? $user_training->track_records)->values();
    $tv_count = $tv_records->count();
    // Version actuelle = dernière (PDF récent) ; historique = les précédentes
    $tv_current = $tv_count ? $tv_records->last() : null;
    $tv_history = $tv_count > 1 ? $tv_records->take($tv_count - 1) : collect();
    $tv_current_read = $tv_current ? (bool) $tv_current->trainee : false;
@endphp

<div class="tv-proc-card">
    <header class="tv-proc-head">
        <h2>{{ $tv_current_read ? __('app.procedure_read') : __('app.procedure_to_read') }}</h2>
    </header>

    @if ($tv_current)
        {{-- Version actuelle (dernière tâche = PDF récent) --}}
        <article class="tv-proc-row {{ $tv_current_read ? 'read' : '' }}">
            <div class="tv-proc-icon">{{ $tv_current_read ? '✓' : '!' }}</div>
            <div class="tv-proc-copy">
                <h3>{{ $tv_current->task->title }}</h3>
                <div class="tv-proc-details">
                    <span class="tv-proc-status {{ $tv_current_read ? 'read' : '' }}">{{ $tv_current_read ? __('app.read_status') : __('app.to_read') }}</span>
                    <span class="tv-proc-version">{{ __('app.current_version') }}</span>
                    @if ($tv_current_read && ($tv_current->read_date ?? $tv_current->last_stop_date ?? null))
                        <span class="tv-proc-read-date">{{ __('app.read_on_the') }} {{ $tv_current->read_date ?? $tv_current->last_stop_date }}</span>
                    @endif
                </div>
            </div>
            <a href="{{ route('track-record.read', [$locale, $tv_current->id]) }}" class="tv-proc-action {{ $tv_current_read ? 'read' : '' }}">
                {{ $tv_current_read ? __('app.consult') : __('app.read_action') }}
            </a>
        </article>

        {{-- Historique des versions (tâches précédentes) --}}
        @if ($tv_history->count())
            <button type="button" class="tv-proc-history-toggle" id="tv-proc-history-toggle" aria-expanded="false">
                <span>{{ __('app.history') }} <small>({{ $tv_history->count() }})</small></span>
                <span class="tv-proc-history-chevron">⌄</span>
            </button>
            <div class="tv-proc-history" id="tv-proc-history" style="display:none;">
                @foreach ($tv_history as $track_record)
                    {{-- Toute version de l'historique est, par définition, déjà lue (remplacée par une version plus récente) --}}
                    <article class="tv-proc-row read">
                        <div class="tv-proc-icon">✓</div>
                        <div class="tv-proc-copy">
                            <h3>{{ $track_record->task->title }}</h3>
                            <div class="tv-proc-details">
                                <span class="tv-proc-status read">{{ __('app.read_status') }}</span>
                                <span class="tv-proc-version">{{ __('app.previous_version') }}</span>
                                @if ($track_record->read_date ?? $track_record->last_stop_date ?? null)
                                    <span class="tv-proc-read-date">{{ __('app.read_on_the') }} {{ $track_record->read_date ?? $track_record->last_stop_date }}</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('track-record.read', [$locale, $track_record->id]) }}" class="tv-proc-action read">
                            {{ __('app.consult') }}
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    @else
        <article class="tv-proc-row"><div class="tv-proc-copy"><h3>{{ __('app.no_results_found') }}</h3></div></article>
    @endif
</div>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.getElementById('tv-proc-history-toggle');
        var content = document.getElementById('tv-proc-history');
        if (toggle && content) {
            toggle.addEventListener('click', function () {
                var open = content.style.display === 'none';
                content.style.display = open ? 'block' : 'none';
                toggle.setAttribute('aria-expanded', String(open));
                var chev = toggle.querySelector('.tv-proc-history-chevron');
                if (chev) chev.textContent = open ? '⌃' : '⌄';
            });
        }
    });
</script>

@extends('layouts.app-bo')
@section('title', __('app.presentiel_to_schedule'))
@section('content')

@php
$locale = app()->getLocale();
@endphp

<style>
    #presentiel-to-schedule .ps-avatar { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 50%; background: var(--bs-primary-bg-subtle, #e7f1ff); color: var(--bs-primary, #0d6efd); font-size: .75rem; font-weight: 600; }
    #presentiel-to-schedule .ps-pill { display: inline-block; padding: 2px 8px; margin: 0 4px 4px 0; border-radius: 12px; background: var(--bs-secondary-bg, #f1f3f5); font-size: .75rem; }
    #presentiel-to-schedule .ps-status { display: inline-block; padding: 2px 8px; border-radius: 12px; background: var(--bs-warning-bg-subtle, #fff3cd); color: var(--bs-warning-text-emphasis, #664d03); font-size: .75rem; font-weight: 600; }
</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="presentiel-to-schedule">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <i class="ti ti-calendar-time"></i>
                            {{ __('app.presentiel_to_schedule') }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $rows->total() }}</b> {{ __('app.items') }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-6">
                        <a href="{{ $back_url ?? route('presentiel.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __('app.back') }}
                        </a>
                        <button type="button" id="ps-schedule-btn" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9" disabled>
                            <i class="ti ti-calendar-plus fs-4"></i>
                            {{ __('app.ps_schedule_training') }}
                        </button>
                    </div>
                </div>

                <form action="{{ route('presentiel.to-schedule', [$locale]) }}" method="GET" id="form-to-schedule" class="row g-2 mt-2">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="q" id="q" value="{{ $q }}" placeholder="{{ __('app.search') }}" />
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="training_id" id="training_id" aria-label="{{ __('app.training') }}">
                            <option value="">{{ __('app.all_training') }}</option>
                            @foreach ($trainings as $training)
                            <option value="{{ $training->id }}" @selected($training_id == $training->id)>
                                {{ $training->prefix ? $training->prefix . ' · ' : '' }}{{ $training->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <select class="form-select" name="per_page" id="per_page" style="width: auto;">
                            @foreach ($per_page_options as $option)
                            <option value="{{ $option }}" @selected($per_page == $option)>{{ $option }}</option>
                            @endforeach
                            <option value="all" @selected($per_page === 'all')>{{ __('app.show_all') }}</option>
                        </select>
                    </div>
                    <input type="hidden" name="sort" id="ps-sort" value="{{ $sort }}" />
                    <input type="hidden" name="dir" id="ps-dir" value="{{ $dir }}" />
                    <div class="col-auto d-flex gap-2">
                        <a class="btn bg-danger-subtle text-danger" href="{{ route('presentiel.to-schedule', [$locale]) }}" title="{{ __('app.reset_filter') }}">
                            <i class="ti ti-filter-off fs-4"></i>
                        </a>
                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}">
                            <i class="ti ti-search fs-4"></i>
                        </button>
                    </div>
                </form>

                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3">
                    <div id="ps-selection-info" class="text-muted small">{{ __('app.ps_select_same_training') }}</div>
                </div>
                <div id="ps-selection-alert" class="alert alert-warning py-2 mt-2 d-none" role="alert"></div>

                <div id="to-schedule-results" class="mt-2">
                    @include('training.presentiel.partials.to-schedule-results')
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('form-to-schedule');
    const results = document.getElementById('to-schedule-results');
    const submitBtn = form.querySelector('button[type="submit"]');
    const submitIcon = submitBtn.innerHTML;
    let timer = null;
    let controller = null;   // requête en cours (annulée si une nouvelle recherche part)

    function setLoading(on) {
        results.style.opacity = on ? '0.5' : '';
        results.style.pointerEvents = on ? 'none' : '';
        submitBtn.disabled = on;
        submitBtn.innerHTML = on
            ? '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>'
            : submitIcon;
    }

    function load(url) {
        // Annule la requête précédente pour éviter qu'une réponse lente écrase la plus récente
        if (controller) controller.abort();
        controller = new AbortController();
        const current = controller;
        setLoading(true);

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: current.signal })
            .then(function (r) {
                // Session expirée : redirection vers la connexion
                if (r.redirected && r.url.indexOf('/login') !== -1) { window.location.href = r.url; return null; }
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.text();
            })
            .then(function (html) {
                if (html === null) return;
                results.innerHTML = html;
                // Garde les filtres dans l'URL (rechargement / retour arrière)
                const u = new URL(url, window.location.href);
                window.history.replaceState(null, '', window.location.pathname + u.search);
            })
            .catch(function (err) {
                if (err.name === 'AbortError') return;
                console.error('Erreur lors de la recherche :', err);
                showAlert(@json(__('app.error_occurred')));
            })
            .finally(function () {
                // Ne retire le loading que si c'est la dernière requête lancée
                if (controller === current) { controller = null; setLoading(false); }
            });
    }

    // Toute nouvelle recherche repart de la page 1 (le paramètre page n'est pas transmis)
    function search() {
        clearTimeout(timer);
        const params = new URLSearchParams(new FormData(form));
        load(form.action + '?' + params.toString());
    }

    // Utiliser onsubmit (et non addEventListener) : le script global lib/confirm-modal-dialog
    // n'affiche pas son modal « Traitement en cours… » quand form.onsubmit est défini.
    // Sinon ce modal reste bloqué, car la recherche AJAX ne recharge pas la page.
    form.onsubmit = function (e) { e.preventDefault(); search(); return false; };
    document.getElementById('q').addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(search, 300);
    });
    ['training_id', 'per_page'].forEach(function (id) {
        document.getElementById(id).addEventListener('change', search);
    });

    // Tri alphabétique par en-tête : 1er clic A→Z, 2e clic Z→A
    results.addEventListener('click', function (e) {
        const head = e.target.closest('[data-ps-sort]');
        if (!head) return;
        e.preventDefault();
        document.getElementById('ps-sort').value = head.dataset.psSort;
        document.getElementById('ps-dir').value = head.dataset.psDir === 'asc' ? 'desc' : 'asc';
        search();
    });

    // Pagination en AJAX
    results.addEventListener('click', function (e) {
        const link = e.target.closest('.pagination a');
        if (!link) return;
        e.preventDefault();
        if (link.getAttribute('href') === '#') return;
        load(link.href);
    });

    // ---- Sélection multiple (conservée d'une page / recherche à l'autre) ----
    const createUrl = @json(route('presentiel.create', [$locale]));
    const msgs = {
        count: @json(__('app.ps_learners_to_schedule')),
        sameTraining: @json(__('app.ps_select_same_training')),
        maxAttendancy: @json(__('app.ps_max_attendancy', ['max' => ':max'])),
    };
    const btn = document.getElementById('ps-schedule-btn');
    const info = document.getElementById('ps-selection-info');
    const alertBox = document.getElementById('ps-selection-alert');
    // Une ligne = un apprenant pour une formation : clé "formation:utilisateur"
    // (un même apprenant peut attendre plusieurs formations).
    const selected = new Set();   // clés sélectionnées, dans l'ordre de sélection

    function keyOf(cb) { return cb.dataset.training + ':' + cb.dataset.user; }
    function trainingOfKey(k) { return k.split(':')[0]; }
    // Formation « active » : celle de la première ligne sélectionnée (comme la maquette)
    function activeTraining() {
        const first = selected.values().next().value;
        return first === undefined ? null : trainingOfKey(first);
    }
    function countFor(training) {
        let n = 0;
        selected.forEach(function (k) { if (trainingOfKey(k) === String(training)) n++; });
        return n;
    }

    function showAlert(text) {
        alertBox.textContent = text;
        alertBox.classList.remove('d-none');
        clearTimeout(showAlert.t);
        showAlert.t = setTimeout(function () { alertBox.classList.add('d-none'); }, 4000);
    }

    function boxes() { return Array.from(results.querySelectorAll('.ps-check')); }

    function refresh() {
        const active = activeTraining();
        const rows = boxes();
        rows.forEach(function (cb) {
            cb.checked = selected.has(keyOf(cb));
            cb.disabled = active !== null && cb.dataset.training !== active;
        });
        // En-tête : coché = toutes les lignes ; indéterminé = une partie ; non coché = aucune
        const all = document.getElementById('ps-check-all');
        if (all) {
            const nb = rows.filter(function (cb) { return cb.checked; }).length;
            all.checked = rows.length > 0 && nb === rows.length;
            all.indeterminate = nb > 0 && !all.checked;
        }
        const n = active === null ? 0 : countFor(active);
        const max = n && rows.length ? (parseInt((rows.find(function (cb) { return cb.dataset.training === active; }) || {dataset: {}}).dataset.max, 10) || 0) : 0;
        btn.disabled = n === 0;
        info.textContent = n
            ? n + ' ' + msgs.count + (max > 0 ? ' / ' + max : '')
            : msgs.sameTraining;
    }

    // Retourne false si l'ajout est refusé (max atteint pour cette formation)
    function add(cb) {
        const k = keyOf(cb);
        if (selected.has(k)) return true;
        const max = parseInt(cb.dataset.max, 10) || 0;
        if (max > 0 && countFor(cb.dataset.training) >= max) {
            showAlert(msgs.maxAttendancy.replace(':max', max));
            return false;
        }
        selected.add(k);
        return true;
    }

    function remove(cb) { selected.delete(keyOf(cb)); }

    results.addEventListener('change', function (e) {
        const t = e.target;
        if (t.id === 'ps-check-all') {
            // Cycle (comme la maquette) : lignes visibles de la formation active (ou toutes si rien
            // n'est sélectionné). Si elles sont toutes cochées, on les décoche ; sinon on les coche.
            // Clic 1 : tout coché ; clics suivants : on retire une formation à la fois ; dernier : vide.
            const active = activeTraining();
            const target = boxes().filter(function (cb) { return active === null || cb.dataset.training === active; });
            // Formation active « pleine » si toutes ses lignes sont cochées ou si son max est atteint
            const activeMax = active !== null && target.length ? (parseInt(target[0].dataset.max, 10) || 0) : 0;
            const allSelected = target.length > 0 && (
                target.every(function (cb) { return selected.has(keyOf(cb)); })
                || (activeMax > 0 && countFor(active) >= activeMax)
            );
            if (allSelected) { target.forEach(remove); } else { target.forEach(add); }
        } else if (t.classList.contains('ps-check')) {
            if (t.checked) { add(t); } else { remove(t); }
        } else {
            return;
        }
        refresh();
    });

    // Réapplique la sélection après chaque rechargement AJAX
    new MutationObserver(refresh).observe(results, { childList: true });

    btn.addEventListener('click', function () {
        const active = activeTraining();
        if (active === null) return;
        const params = new URLSearchParams();
        params.set('training_id', active);
        // Seuls les apprenants de la formation active sont planifiés
        selected.forEach(function (k) { if (trainingOfKey(k) === active) params.append('trainees[]', k.split(':')[1]); });
        window.location.href = createUrl + '?' + params.toString();
    });

    refresh();
})();
</script>
@endpush
